<?php

namespace App\Laravel\Controllers\Portal\Cms;

use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Portal\UserAccountUpdateRequest;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Article CMS';
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = Article::where('user_id', auth('web')->user()->id)
            ->get();

        return view('portal.cms.article.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        return view('portal.cms.article.create', $this->data);
    }

    public function store(PageRequest $request)
    {
        DB::beginTransaction();

        try {
            $article = new Article();
            $article->user_id =  auth('web')->user()->id;
            $article->title =  $request->input('title');
            $article->content = $request->input('content');
            $article->view = rand(100,1000);
            $article->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article Successfully added.');
            return redirect()->route('portal.cms.article');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function edit(PageRequest $request, $id = null)
    {
        $this->data['record'] = Article::where('id', $id)
            ->where('user_id', auth('web')->user()->id)
            ->firstOrFail();

        return view('portal.cms.article.edit', $this->data);
    }

    public function update(PageRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $article = Article::find($id);
            $article->title =  $request->input('title');
            $article->content = $request->input('content');
            $article->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article details successfully updated!');
            return redirect()->route('portal.cms.article');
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
            $article = Article::find($id);
            $article->delete();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article successfully deleted!');
            return redirect()->route('portal.cms.article');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
