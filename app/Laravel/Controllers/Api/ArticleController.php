<?php

namespace App\Laravel\Controllers\Api;

/*
 * Request Validator
 */

use App\Laravel\Models\Article;
use App\Laravel\Requests\Api\ArticleRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Services\ImageUploader;
use App\Laravel\Traits\ResponseGenerator;

use App\Laravel\Transformers\{ArticleTransformer, TransformerManager};
use Illuminate\Support\Facades\DB;

/* App Classes
 */

class ArticleController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = "api";
    }

    public function index(PageRequest  $request)
    {
        $per_page = $request->input('per_page', 10);

        $articles = Article::orderBy('updated_at', "DESC")
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ARTICLE_LIST";
        $this->response['msg'] = "Article list.";
        $this->response = array_merge($this->response, $this->response_pagination($articles));
        $this->response['data'] = $this->transformer->transform($articles, new ArticleTransformer(), 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function deleted(PageRequest  $request)
    {
        $per_page = $request->input('per_page', 10);

        $articles = Article::orderBy('updated_at', "DESC")
            ->onlyTrashed()
            ->paginate($per_page);

        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ARTICLE_LIST";
        $this->response['msg'] = "Soft Deleted Article list.";
        $this->response = array_merge($this->response, $this->response_pagination($articles));
        $this->response['data'] = $this->transformer->transform($articles, new ArticleTransformer(), 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $article = Article::find($id);

        if (!$article) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ARTICLE_NOT_FOUND";
            $this->response['msg'] = "Article not found.";
            $this->response_code = 404;

            goto callback;
        }


        $this->response['status'] = TRUE;
        $this->response['status_code'] = "ARTICLE_DETAIL";
        $this->response['msg'] = "Article detail.";
        $this->response['data'] = $this->transformer->transform($article, new ArticleTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(PageRequest $request)
    {
        DB::beginTransaction();
        try {

            $article = new Article;
            $article->title = $request->input('title');
            $article->content = $request->input('content');

            $article->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ARTICLE_CREATED";
            $this->response['msg'] = "Article was successfully created.";
            $this->response['data'] = $this->transformer->transform($article, new ArticleTransformer, 'item');
            $this->response_code = 201;
        } catch (\Exception $e) {
            DB::rollback();

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function update(PageRequest $request, $id = null)
    {
        $article = Article::find($id);

        if (!$article) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ARTICLE_NOT_FOUND";
            $this->response['msg'] = "Article not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();
        try {
            $article->title = $request->input('title');
            $article->content = $request->input('content');

            $article->save();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ARTICLE_UPDATED";
            $this->response['msg'] = "Article was successfully updated.";
            $this->response['data'] = $this->transformer->transform($article, new ArticleTransformer, 'item');
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function destroy(PageRequest $request, $id = null)
    {
        $article = Article::find($id);

        if (!$article) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ARTICLE_NOT_FOUND";
            $this->response['msg'] = "Article not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();
        try {
            $article->delete();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ARTICLE_DELETED";
            $this->response['msg'] = "Article was successfully deleted.";
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function restore(PageRequest $request, $id = null)
    {
        $article = Article::onlyTrashed()->find($id);

        if (!$article) {
            $this->response['status'] = FALSE;
            $this->response['status_code'] = "ARTICLE_NOT_FOUND";
            $this->response['msg'] = "Article not found.";
            $this->response_code = 404;

            goto callback;
        }

        DB::beginTransaction();
        try {
            $article->restore();

            DB::commit();

            $this->response['status'] = TRUE;
            $this->response['status_code'] = "ARTICLE_RESTORED";
            $this->response['msg'] = "Article was successfully restored.";
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            $this->response['status'] = FALSE;
            $this->response['status_code'] = "SERVER_ERROR";
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}
