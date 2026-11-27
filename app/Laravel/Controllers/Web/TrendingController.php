<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Requests\PageRequest;

class TrendingController extends Controller
{
    public function __construct()
    {
        $this->auth_id = (auth('web')->check() ? auth('web')->user()->id : null);
        $this->data['title_placeholder'] = "This text is placeholder, Please fill the corresponding page field";
        $this->data['placeholder'] = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Sit eos sint eum illo tenetur 
                laborum praesentium sequi atque numquam placeat dolores, perspiciatis rem facere dolore 
                sed assumenda molestiae illum aliquam.";
    }

    public function __invoke(PageRequest $request)
    {
        $this->data['page_title'] = "Trending Articles";

        if (!$this->auth_id) {
            $this->data['records'] = Article::with('user')->orderByDesc('view')
                ->limit(12)
                ->get();
            return view('web.trending', $this->data);
        }

        $this->data['records'] = Article::with('user')
            ->where('user_id', $this->auth_id)
            ->orderByDesc('view')
            ->get();

        return view('web.trending', $this->data);
    }
}
