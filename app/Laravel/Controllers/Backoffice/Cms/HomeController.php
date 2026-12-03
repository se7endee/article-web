<?php

namespace App\Laravel\Controllers\Backoffice\Cms;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\Backoffice\Cms\HomeRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Home CMS';
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = Page::withTrashed()
            ->where('page_type', 'home')
            ->orderBy('position')
            ->get()
            ->keyBy('position');

        return view('backoffice.cms.home.index', $this->data);
    }

    public function update(HomeRequest $request)
    {
        DB::beginTransaction();

        try {
            $titles = $request->input('titles', []);

            $pages = Page::withTrashed()
                ->where('page_type', 'home')
                ->whereIn('id', array_keys($titles))
                ->get();

            foreach ($pages as $page) {
                $page->title = $titles[$page->id];
                $page->save();
            }

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Home sections successfully updated!');
            return redirect()->route('backoffice.cms.home.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back()->withInput();
        }
    }

    public function hide(PageRequest $request, $id = null)
    {
        DB::beginTransaction();

        $home = Page::withTrashed()->findOrFail($id);

        abort_if($home->position == 0, 404);

        try {

            if ($home->trashed()) {
                $home->restore();
            } else {
                $home->delete();
            }

            DB::commit();

            return redirect()->route('backoffice.cms.home.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function up($id = null)
    {
        $page = Page::withTrashed()->where('page_type', 'home')->findOrFail($id);

        abort_if($page->position == 0, 404);

        $neighbour = Page::withTrashed()
            ->where('page_type', 'home')
            ->where('position', '<', $page->position)
            ->where('position', '>', 0)
            ->orderByDesc('position')
            ->first();

        $this->swap($page, $neighbour);

        return back();
    }

    public function down($id = null)
    {
        $page = Page::withTrashed()->where('page_type', 'home')->findOrFail($id);

        abort_if($page->position == 0, 404);

        $neighbour = Page::withTrashed()
            ->where('page_type', 'home')
            ->where('position', '>', $page->position)
            ->orderBy('position')
            ->first();

        $this->swap($page, $neighbour);

        return back();
    }

    public function reset()
    {
        $defaults = [
            1 => ['title' => 'Lorem Ipsum', 'position' => 0],
            2 => ['title' => 'Top Stories', 'position' => 1],
            3 => ['title' => 'Statistics', 'position' => 2],
            4 => ['title' => 'Latest', 'position' => 3],
            5 => ['title' => 'Newsletter', 'position' => 4],
        ];

        DB::beginTransaction();

        try {
            foreach ($defaults as $id => $data) {
                $home = Page::withTrashed()
                    ->where('page_type', 'home')
                    ->findOrFail($id);

                $home->title      = $data['title'];
                $home->position   = $data['position'];
                $home->deleted_at = null;
                $home->save();
            }

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Home sections have been reset to default.');
            return redirect()->route('backoffice.cms.home.index');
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
