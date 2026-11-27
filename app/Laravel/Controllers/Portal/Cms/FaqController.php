<?php

namespace App\Laravel\Controllers\Portal\Cms;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Portal\UserAccountUpdateRequest;

class FaqController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Frequently Asked Question CMS';
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = Page::where('user_id', auth('web')->user()->id)
            ->where('page_type', 'faq')
            ->get();

        return view('portal.cms.faq.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        return view('portal.cms.faq.create', $this->data);
    }

    public function store(PageRequest $request)
    {
        DB::beginTransaction();

        try {
            $faq = new Page();
            $faq->user_id =  auth('web')->user()->id;
            $faq->title =  $request->input('title');
            $faq->content = $request->input('content');
            $faq->page_type = "faq";
            $faq->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'FAQ Section Successfully added.');
            return redirect()->route('portal.cms.faq');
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
            ->where('page_type', 'faq')
            ->firstOrFail();

        return view('portal.cms.faq.edit', $this->data);
    }

    public function update(PageRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $faq = Page::find($id);
            $faq->title =  $request->input('title');
            $faq->content = $request->input('content');
            $faq->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'FAQ Section details successfully updated!');
            return redirect()->route('portal.cms.faq');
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
            $faq = Page::find($id);
            $faq->delete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Section details successfully deleted!');
            return redirect()->route('portal.cms.faq');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
