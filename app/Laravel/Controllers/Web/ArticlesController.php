<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Requests\PageRequest;

class ArticlesController extends Controller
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
        $this->data['page_title'] = "List of Articles Page";

        if (!$this->auth_id) {
            $this->data['records'] = Article::with('user')->inRandomOrder()
                ->get();
            return view('web.articles', $this->data);
        }

        $this->data['records'] = Article::with('user')
            ->where('user_id', $this->auth_id)
            ->latest('created_at')
            ->get();

        return view('web.articles', $this->data);
    }
}
