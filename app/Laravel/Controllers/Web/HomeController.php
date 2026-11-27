<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Requests\PageRequest;

class HomeController extends Controller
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
        $this->data['page_title'] = "Home Page";

        if (!$this->auth_id) {
            $this->data['trending'] = Article::with('user')
                ->orderByDesc('view')
                ->first();
            $this->data['trendings'] = Article::with('user')
                ->orderByDesc('view')
                ->when($this->data['trending'], fn($query) => $query->whereNot('id', $this->data['trending']->id))
                ->limit(6)
                ->get();
            $this->data['latest'] = Article::with('user')
                ->orderByDesc('created_at')
                ->limit(6)
                ->get();
            $this->data['more'] = Article::with('user')
                ->inRandomOrder()
                ->limit(6)
                ->get();

            return view('web.home', $this->data);
        }

        $this->data['trending'] = Article::with('user')
            ->where('user_id', $this->auth_id)
            ->orderByDesc('view')
            ->first();
        $this->data['trendings'] = Article::with('user')
            ->where('user_id', $this->auth_id)
            ->orderByDesc('view')
            ->when($this->data['trending'], fn($query) => $query->whereNot('id', $this->data['trending']->id))
            ->limit(6)
            ->get();
        $this->data['latest'] = Article::with('user')
            ->where('user_id', $this->auth_id)
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();
        $this->data['more'] = Article::with('user')
            ->where('user_id', $this->auth_id)
            ->inRandomOrder()
            ->limit(6)
            ->get();

        // dd($this->data);

        return view('web.home', $this->data);
    }
}
