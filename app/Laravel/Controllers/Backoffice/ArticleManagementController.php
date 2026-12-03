<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\Admin;
use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Backoffice\AdminAccountUpdateRequest;

class ArticleManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Admin Account Management';
    }

    public function index()
    {
        $this->data['records'] = Article::paginate(5);
        return view('backoffice.article-management.index', $this->data);
    }

    public function show(PageRequest $request, $id = null)
    {
        $this->data['record'] = Article::find($id);

        return view('backoffice.article-management.show', $this->data);
    }

    public function feature(PageRequest $request, $id = null)
    {
        $article = Article::findOrFail($id);
        DB::beginTransaction();

        try {

            if ($article->featured_until) {
                $article->featured_until = null;
                $msg = "unrestricted";
            } else {
                $article->featured_until = $request->input('date');
                $msg = "restricted";
            }

            $article->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article ' . $msg . ' successfully!');
            return redirect()->route('backoffice.article-management.show', $article);
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
