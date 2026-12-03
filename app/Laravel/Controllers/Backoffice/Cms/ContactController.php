<?php

namespace App\Laravel\Controllers\Backoffice\Cms;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\Backoffice\Cms\ContactRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Contact Us CMS';
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = Page::withTrashed()
            ->where('page_type', 'contact')
            ->orderBy('position')
            ->get()
            ->keyBy('position');

        return view('backoffice.cms.contact.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        return view('backoffice.cms.contact.create', $this->data);
    }

    public function store(ContactRequest $request)
    {
        DB::beginTransaction();

        try {
            $contact = new Page();
            $contact->title =  $request->input('title');
            $contact->content = $request->input('content');
            $contact->page_type = "contact";
            $contact->position = (Page::where('page_type', 'contact')->max('position') ?? 0) + 1;
            $contact->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Contact Section Successfully added.');
            return redirect()->route('backoffice.cms.contact.index');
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
            ->where('page_type', 'contact')
            ->firstOrFail();

        return view('backoffice.cms.contact.edit', $this->data);
    }


    public function update(ContactRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $contact = Page::withTrashed()->find($id);
            $contact->title =  $request->input('title');
            $contact->content = $request->input('content');
            $contact->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Contact Section details successfully updated!');
            return redirect()->route('backoffice.cms.contact.index');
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
            $contact = Page::withTrashed()->findOrFail($id);
            $contact->forceDelete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Section details successfully deleted!');
            return redirect()->route('backoffice.cms.contact.index');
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

        $contact = Page::withTrashed()->findOrFail($id);

        abort_if($contact->position == 0, 404);

        try {

            if ($contact->trashed()) {
                $contact->restore();
            } else {
                $contact->delete();
            }

            DB::commit();

            return redirect()->route('backoffice.cms.contact.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
    public function up($id = null)
    {
        $page = Page::withTrashed()->where('page_type', 'contact')->findOrFail($id);

        abort_if($page->position == 0, 404);

        $neighbour = Page::withTrashed()
            ->where('page_type', 'contact')
            ->where('position', '<', $page->position)
            ->where('position', '>', 0)
            ->orderByDesc('position')
            ->first();

        $this->swap($page, $neighbour);

        return back();
    }
    public function down($id = null)
    {
        $page = Page::withTrashed()->where('page_type', 'contact')->findOrFail($id);

        abort_if($page->position == 0, 404);

        $neighbour = Page::withTrashed()
            ->where('page_type', 'contact')
            ->where('position', '>', $page->position)
            ->orderBy('position')
            ->first();

        $this->swap($page, $neighbour);

        return back();
    }

    public function reset()
    {

        $defaults = [
            ['title' => 'Contact Us', 'content' => 'Have a tip, a correction or a question? Write to us and we\'ll get back to you.',   'position' => 1],
            ['title' => 'Email Address', 'content' => 'lorem@ipsum.com', 'position' => 2],
            ['title' => 'Address', 'content' => '123 Lorem Street Ipsum City', 'position' => 3],
        ];
        DB::beginTransaction();

        try {
            Page::where('page_type', 'contact')->withTrashed()->forceDelete();
            foreach ($defaults as $data) {
                $contact = new Page();
                $contact->title = $data['title'];
                $contact->content = $data['content'];
                $contact->page_type = 'contact';
                $contact->position = $data['position'];
                $contact->save();
            }

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Contact Us sections have been reset to default.');
            return redirect()->route('backoffice.cms.contact.index');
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
