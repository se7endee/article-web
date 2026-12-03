<?php

namespace App\Laravel\Controllers\Backoffice\Cms;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\Backoffice\Cms\FaqRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;

class FaqController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Frequently Asked Question CMS';
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = Page::withTrashed()
            ->where('page_type', 'faq')
            ->orderBy('position')
            ->get()
            ->keyBy('position');

        return view('backoffice.cms.faq.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        return view('backoffice.cms.faq.create', $this->data);
    }

    public function store(FaqRequest $request)
    {
        DB::beginTransaction();

        try {
            $faq = new Page();
            $faq->title =  $request->input('title');
            $faq->content = $request->input('content');
            $faq->page_type = "faq";
            $faq->position = (Page::where('page_type', 'faq')->max('position') ?? 0) + 1;
            $faq->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'FAQ Section Successfully added.');
            return redirect()->route('backoffice.cms.faq.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function edit(PageRequest $request, $id = null)
    {
        $this->data['record'] = Page::withTrashed()->where('id', $id)
            ->where('page_type', 'faq')
            ->firstOrFail();

        return view('backoffice.cms.faq.edit', $this->data);
    }

    public function update(FaqRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $faq = Page::withTrashed()->find($id);
            $faq->title =  $request->input('title');
            $faq->content = $request->input('content');
            $faq->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'FAQ Section details successfully updated!');
            return redirect()->route('backoffice.cms.faq.index');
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
            $faq = Page::withTrashed()->findOrFail($id);
            $faq->forceDelete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Section details successfully deleted!');
            return redirect()->route('backoffice.cms.faq.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function hide(PageRequest $request, $id = null)
    {
        DB::beginTransaction();

        $faq = Page::withTrashed()->findOrFail($id);

        abort_if($faq->position == 0, 404);

        try {

            if ($faq->trashed()) {
                $faq->restore();
            } else {
                $faq->delete();
            }

            DB::commit();

            return redirect()->route('backoffice.cms.faq.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
    public function up($id = null)
    {
        $page = Page::withTrashed()->where('page_type', 'faq')->findOrFail($id);

        abort_if($page->position == 0, 404);

        $neighbour = Page::withTrashed()
            ->where('page_type', 'faq')
            ->where('position', '<', $page->position)
            ->where('position', '>', 0)
            ->orderByDesc('position')
            ->first();

        $this->swap($page, $neighbour);

        return back();
    }
    public function down($id = null)
    {
        $page = Page::withTrashed()->where('page_type', 'faq')->findOrFail($id);

        abort_if($page->position == 0, 404);

        $neighbour = Page::withTrashed()
            ->where('page_type', 'faq')
            ->where('position', '>', $page->position)
            ->orderBy('position')
            ->first();

        $this->swap($page, $neighbour);

        return back();
    }

    public function reset()
    {

        $title = 'Lorem ipsum dolor sit, amet consectetur adipisicing elit?';
        $content = 'Modi animi et harum modi qui omnis aut sit. Neque delectus quod placeat doloribus ipsa temporibus delectus sunt. Assumenda ex omnis fuga dolorem.';

        DB::beginTransaction();

        try {
            Page::where('page_type', 'faq')->withTrashed()->forceDelete();
            for ($i = 1; $i <= 3; $i++) {
                $faq = new Page();
                $faq->title    = $i . ' ' . $title;
                $faq->content  = $content;
                $faq->page_type = 'faq';
                $faq->position = $i;
                $faq->save();
            }

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'FAQ sections have been reset to default.');
            return redirect()->route('backoffice.cms.faq.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
    private function swap(Page $page, ?Page $neighbour): void
    {
        if (! $neighbour) {
            return;
        }

        DB::transaction(function () use ($page, $neighbour) {
            [$page->position, $neighbour->position] = [$neighbour->position, $page->position];

            $page->save();
            $neighbour->save();
        });
    }
}
