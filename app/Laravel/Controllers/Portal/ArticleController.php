<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\ArticleRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Portal\UserAccountUpdateRequest;
use App\Laravel\Services\ImageUploader;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Articles';
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = Article::where('user_id', auth('web')->user()->id)
            ->get();

        return view('portal.articles.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        return view('portal.articles.create', $this->data);
    }

    public function store(ArticleRequest $request)
    {
        DB::beginTransaction();

        try {
            $article = new Article();
            $article->user_id =  auth('web')->user()->id;
            $article->title =  $request->input('title');
            $article->content = $request->input('content');

            if ($request->hasFile('image')) {
                $image = ImageUploader::uploadAutoResize($request->file('image'), "assets/images/articles");
                $article->path = $image['path'];
                $article->directory = $image['directory'];
                $article->filename = $image['filename'];
                $article->source = $image['source'];
            }
            $article->view = rand(100, 1000);
            $article->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article Successfully added.');
            return redirect()->route('portal.article.index');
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

        return view('portal.articles.edit', $this->data);
    }

    public function update(ArticleRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $article = Article::where('user_id', auth('web')->user()->id)->find($id);
            $article->title =  $request->input('title');
            $article->content = $request->input('content');

            if ($request->hasFile('image')) {
                $image = ImageUploader::uploadAutoResize($request->file('image'), "assets/images/articles");
                $article->path = $image['path'];
                $article->directory = $image['directory'];
                $article->filename = $image['filename'];
                $article->source = $image['source'];
            }
            $article->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Article details successfully updated!');
            return redirect()->route('portal.article.index');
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
            return redirect()->route('portal.article.index');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
