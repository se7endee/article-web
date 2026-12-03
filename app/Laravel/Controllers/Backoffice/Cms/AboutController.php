<?php

namespace App\Laravel\Controllers\Backoffice\Cms;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\Backoffice\Cms\AboutRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;

class AboutController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'About Us CMS';
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = Page::withTrashed()
            ->where('page_type', 'about')
            ->orderBy('position')
            ->get()
            ->keyBy('position');

        return view('backoffice.cms.about.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        return view('backoffice.cms.about.create', $this->data);
    }

    public function store(AboutRequest $request)
    {
        DB::beginTransaction();

        try {
            $about = new Page();
            $about->title =  $request->input('title');
            $about->content = $request->input('content');
            $about->page_type = "about";
            $about->position = (Page::where('page_type', 'about')->max('position') ?? 0) + 1;
            $about->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'About Section Successfully added.');
            return redirect()->route('backoffice.cms.about.index');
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
            ->where('page_type', 'about')
            ->firstOrFail();

        return view('backoffice.cms.about.edit', $this->data);
    }

    public function update(AboutRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $about = Page::withTrashed()->find($id);
            $about->title =  $request->input('title');
            $about->content = $request->input('content');
            $about->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'About Section details successfully updated!');
            return redirect()->route('backoffice.cms.about.index');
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
            $about = Page::withTrashed()->findOrFail($id);
            $about->forceDelete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Section details successfully deleted!');
            return redirect()->route('backoffice.cms.about.index');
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

        $about = Page::withTrashed()->findOrFail($id);

        abort_if($about->position == 0, 404);

        try {

            if ($about->trashed()) {
                $about->restore();
            } else {
                $about->delete();
            }

            DB::commit();

            return redirect()->route('backoffice.cms.about.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
    public function up($id = null)
    {
        $page = Page::withTrashed()->where('page_type', 'about')->findOrFail($id);

        abort_if($page->position == 0, 404);

        $neighbour = Page::withTrashed()
            ->where('page_type', 'about')
            ->where('position', '<', $page->position)
            ->where('position', '>', 0)
            ->orderByDesc('position')
            ->first();

        $this->swap($page, $neighbour);

        return back();
    }
    public function down($id = null)
    {
        $page = Page::withTrashed()->where('page_type', 'about')->findOrFail($id);

        abort_if($page->position == 0, 404);

        $neighbour = Page::withTrashed()
            ->where('page_type', 'about')
            ->where('position', '>', $page->position)
            ->orderBy('position')
            ->first();

        $this->swap($page, $neighbour);

        return back();
    }
    public function reset()
    {
        $defaults = [
            ['title' => 'About Us',    'position' => 1],
            ['title' => 'Our Mission', 'position' => 2],
            ['title' => 'Our Vision',  'position' => 3],
        ];
        $content = 'Modi animi et harum modi qui omnis aut sit. Neque delectus quod placeat doloribus ipsa temporibus delectus sunt. Assumenda ex omnis fuga dolorem.';

        DB::beginTransaction();

        try {

            Page::where('page_type', 'about')->withTrashed()->forceDelete();

            foreach ($defaults as $data) {
                $about = new Page();
                $about->title     = $data['title'];
                $about->content   = $content;
                $about->page_type = 'about';
                $about->position  = $data['position'];
                $about->save();
            }

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'About sections have been reset to default.');
            return redirect()->route('backoffice.cms.about.index');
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
