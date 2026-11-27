<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Requests\PageRequest;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->auth_id = (auth('web')->check() ? auth('web')->user()->id : null);
        $this->data['title_placeholder'] = "This text is placeholder, Please fill the corresponding page field";
        $this->data['placeholder'] = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Sit eos sint eum illo tenetur 
                laborum praesentium sequi atque numquam placeat dolores, perspiciatis rem facere dolore 
                sed assumenda molestiae illum aliquam.";
    }

    public function __invoke(PageRequest $request, $id = null)
    {
        $this->data['page_title'] = "Lorem Ipsum | Article Page";

        if (!$this->auth_id) {
            $this->data['record'] = Article::with('user')->find($id);
            $this->data['trending'] = Article::with('user')->whereNot('id', $this->data['record']->id)
                ->orderByDesc('view')
                ->limit(3)
                ->get();
            $this->data['featured'] = Article::with('user')->whereNot('id', $this->data['record']->id)
                ->inRandomOrder()
                ->limit(3)
                ->get();
            return view('web.article', $this->data);
        }

        $this->data['record'] = Article::with('user')->find($id);
        $this->data['trending'] = Article::with('user')->whereNot('id', $this->data['record']->id)
            ->where('user_id', $this->auth_id)
            ->orderByDesc('view')
            ->limit(3)
            ->get();
        $this->data['featured'] = Article::with('user')->whereNot('id', $this->data['record']->id)
            ->where('user_id', $this->auth_id)
            ->inRandomOrder()
            ->limit(3)
            ->get();


        return view('web.article', $this->data);
    }
}
