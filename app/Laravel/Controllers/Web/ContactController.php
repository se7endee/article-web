<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Mail\MessageMail;
use App\Laravel\Models\Message;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Web\MessageRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function __construct()
    {
        $this->data['title_placeholder'] = "This text is placeholder, Please fill the corresponding page field";
        $this->data['placeholder'] = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Sit eos sint eum illo tenetur 
                laborum praesentium sequi atque numquam placeat dolores, perspiciatis rem facere dolore 
                sed assumenda molestiae illum aliquam.";
    }

    public function index(PageRequest $request, $domain = null)
    {
        $this->data['page_title'] = "Contact Us Page";

        if ($domain) {
            $user = User::where('domain', $domain)->firstOrFail();
            $this->data['user'] = $user->email;
            $this->data['contact_us'] = Page::where('page_type', 'contact_us')
                ->where('user_id', $user->id)
                ->first();
            $this->data['records']['contact'] = Page::where('page_type', 'contact_us')
                ->where('user_id',  $user->id)
                ->when($this->data['contact_us'], fn($query) => $query->whereNot('id', $this->data['contact_us']->id))
                ->get();

            return view('web.contact', $this->data);
        }

        return view('web.contact', $this->data);
    }

    public function store(MessageRequest $request, $domain = null)
    {
        $user = ($domain ?  User::where('domain', $domain)->firstOrFail() : null);
        DB::beginTransaction();

        try {
            $message = new Message();
            $message->user_id = $user->id ?? null;
            $message->name = $request->input('name');
            $message->email = $request->input('email');
            $message->topic = $request->input('topic');
            $message->message = $request->input('message');
            $message->save();

            DB::commit();

            Mail::to($user->email ?? config('mail.from.address'))->send(new MessageMail($message));

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Message successfully delivered.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
