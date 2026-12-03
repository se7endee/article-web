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

    public function index(PageRequest $request)
    {
        $this->data['page_title'] = "Contact Us Page";

        $this->data['records'] = Page::where('page_type', 'contact')
            ->orderBy('position')
            ->get();

        return view('web.contact', $this->data);
    }

    public function store(MessageRequest $request)
    {
        DB::beginTransaction();

        try {
            $message = new Message();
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
