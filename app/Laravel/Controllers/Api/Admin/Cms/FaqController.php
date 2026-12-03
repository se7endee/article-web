<?php

namespace App\Laravel\Controllers\Api\Admin\Cms;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\Page;
use App\Laravel\Requests\Api\Admin\CmsPageRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\{PageTransformer, TransformerManager};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FaqController extends Controller
{
    use ResponseGenerator;

    protected $data, $guard, $response, $response_code, $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = 'admin_api';
    }

    public function index(PageRequest $request)
    {
        $per_page = $request->input('per_page', 10);

        $query = Page::query();

        if ($request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $faq = $query->where('page_type', 'faq')->orderBy('position')->paginate($per_page);

        $this->response['status'] = true;
        $this->response['status_code'] = ($request->boolean('trashed') ? 'DELETED_FAQ_SECTION_LIST' : 'FAQ_SECTION_LIST');
        $this->response['msg'] = ($request->boolean('trashed') ? 'Deleted FAQ section list.' : 'FAQ section list.');
        $this->response = array_merge($this->response, $this->response_pagination($faq));
        $this->response['data'] = $this->transformer->transform($faq, new PageTransformer, 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $faq = Page::withTrashed()->where('page_type', 'faq')->find($id);

        if (! $faq) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'FAQ_SECTION_NOT_FOUND';
            $this->response['msg'] = 'FAQ section not found.';
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = true;
        $this->response['status_code'] = 'FAQ_SECTION_DETAIL';
        $this->response['msg'] = 'FAQ section details.';
        $this->response['data'] = $this->transformer->transform($faq, new PageTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(CmsPageRequest $request)
    {
        DB::beginTransaction();

        try {
            $faq = new Page();
            $faq->title = $request->input('title');
            $faq->content = $request->input('content');
            $faq->page_type = "faq";
            $faq->position = (Page::where('page_type', 'faq')->max('position') ?? 0) + 1;
            $faq->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'FAQ_SECTION_CREATED';
            $this->response['msg'] = 'FAQ section was successfully created.';
            $this->response['data'] = $this->transformer->transform($faq, new PageTransformer, 'item');
            $this->response_code = 201;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function update(CmsPageRequest $request, $id = null)
    {
        $faq = Page::where('page_type', 'faq')->findOrFail($id);

        DB::beginTransaction();

        try {
            $faq->title = $request->input('title');
            $faq->content = $request->input('content');
            $faq->save();
            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'FAQ_SECTION_UPDATED';
            $this->response['msg'] = 'FAQ section was successfully updated.';
            $this->response['data'] = $this->transformer->transform($faq, new PageTransformer, 'item');
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function destroy(PageRequest $request, $id = null)
    {
        $faq = Page::where('page_type', 'faq')->findOrFail($id);

        DB::beginTransaction();

        try {
            $faq->delete();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'FAQ_SECTION_ARCHIVED';
            $this->response['msg'] = 'FAQ section was successfully archived.';
            $this->response['data'] = $this->transformer->transform($faq, new PageTransformer, 'item');
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function restore(PageRequest $request, $id = null)
    {
        $faq = Page::onlyTrashed()->where('page_type', 'faq')->findOrFail($id);

        DB::beginTransaction();

        try {
            $faq->restore();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'FAQ_SECTION_RESTORED';
            $this->response['msg'] = 'FAQ section was successfully restored.';
            $this->response['data'] = $this->transformer->transform($faq, new PageTransformer, 'item');
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}
