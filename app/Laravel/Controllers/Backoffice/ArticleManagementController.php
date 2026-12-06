<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\Admin;
use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Backoffice\AdminAccountUpdateRequest;
use Illuminate\Http\Request;

class ArticleManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Article Management';
    }

    public function index(Request $request)
    {
        $filter = $request->query('filter', 'latest');

        $query = Article::with('user');

        match ($filter) {
            'oldest'   => $query->oldest(),
            'views'    => $query->orderByDesc('view'),
            'inactive' => $query->onlyTrashed()->latest(),
            default    => $query->latest(),
        };

        $this->data['records'] = $query->paginate(5)->withQueryString();
        $this->data['filter']  = $filter;

        return view('backoffice.article-management.index', $this->data);
    }

    public function show(PageRequest $request, $id = null)
    {
        $this->data['record'] = Article::withTrashed()->find($id);

        return view('backoffice.article-management.show', $this->data);
    }

    public function feature(PageRequest $request, $id = null)
    {
        // date and integer, 1
        // create a custom return error depends on case

        $article = Article::findOrFail($id);
        DB::beginTransaction();

        try {

            if ($article->is_featured) {
                $article->is_featured = false;
            } else {
                $article->is_featured = true;
            }

            $article->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article status successfully updated!');
            return redirect()->route('backoffice.article_management.show', $article);
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function destroy(PageRequest $request, $id = null)
    {

        $article = Article::withTrashed()->findOrFail($id);

        DB::beginTransaction();

        try {

            if ($article->trashed()) {
                $article->restore();
            } else {
                $article->delete();
            }

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article status successfully updated!');
            return redirect()->route('backoffice.article_management.show', $article);
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
