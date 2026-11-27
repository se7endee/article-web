<?php

namespace App\Laravel\Controllers\Portal\Cms;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Portal\UserAccountUpdateRequest;

class AboutController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'About Us CMS';
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = Page::where('user_id', auth('web')->user()->id)
            ->where('page_type', 'about_us')
            ->get();

        return view('portal.cms.about.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        return view('portal.cms.about.create', $this->data);
    }

    public function store(PageRequest $request)
    {
        DB::beginTransaction();

        try {
            $about_us = new Page();
            $about_us->user_id =  auth('web')->user()->id;
            $about_us->title =  $request->input('title');
            $about_us->content = $request->input('content');
            $about_us->page_type = "about_us";
            $about_us->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'About Section Successfully added.');
            return redirect()->route('portal.cms.about');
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
            ->where('page_type', 'about_us')
            ->firstOrFail();

        return view('portal.cms.about.edit', $this->data);
    }

    public function update(PageRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $about_us = Page::find($id);
            $about_us->title =  $request->input('title');
            $about_us->content = $request->input('content');
            $about_us->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'About Section details successfully updated!');
            return redirect()->route('portal.cms.about');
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
            $about_us = Page::find($id);
            $about_us->delete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Section details successfully deleted!');
            return redirect()->route('portal.cms.about');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
