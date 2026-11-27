<?php

namespace App\Laravel\Controllers\Portal\Cms;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Portal\UserAccountUpdateRequest;

class ContactController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Contact Us CMS';
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = Page::where('user_id', auth('web')->user()->id)
            ->where('page_type', 'contact_us')
            ->get();

        return view('portal.cms.contact.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        return view('portal.cms.contact.create', $this->data);
    }

    public function store(PageRequest $request)
    {
        DB::beginTransaction();

        try {
            $contact_us = new Page();
            $contact_us->user_id =  auth('web')->user()->id;
            $contact_us->title =  $request->input('title');
            $contact_us->content = $request->input('content');
            $contact_us->page_type = "contact_us";
            $contact_us->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Contact Section Successfully added.');
            return redirect()->route('portal.cms.contact');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function edit(PageRequest $request, $id = null)
    {
        $this->data['record'] = Page::where('id', $id)
            ->where('user_id', auth('web')->user()->id)
            ->where('page_type', 'contact_us')
            ->firstOrFail();

        return view('portal.cms.contact.edit', $this->data);
    }

    public function update(PageRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $contact_us = Page::find($id);
            $contact_us->title =  $request->input('title');
            $contact_us->content = $request->input('content');
            $contact_us->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Contact Section details successfully updated!');
            return redirect()->route('portal.cms.contact');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function destroy(PageRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $contact_us = Page::find($id);
            $contact_us->delete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Section details successfully deleted!');
            return redirect()->route('portal.cms.contact');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
