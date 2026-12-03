<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->data['title_placeholder'] = "This text is placeholder, Please fill the corresponding page field";
        $this->data['placeholder'] = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Sit eos sint eum illo tenetur 
                laborum praesentium sequi atque numquam placeat dolores, perspiciatis rem facere dolore 
                sed assumenda molestiae illum aliquam.";
    }

    public function __invoke(PageRequest $request)
    {
        $this->data['page_title'] = "Home Page";

        $this->data['sections'] = Page::where('page_type', 'home')
            ->where('position', '>', 0)
            ->orderBy('position')
            ->get();

        $this->data['trending'] = Article::with('user')
            ->orderByDesc('view')
            ->first();

        $this->data['featured'] = Article::with('user')
            ->whereDate('featured_until', '>=', now())
            ->limit(6)
            ->get();

        $this->data['trendings'] = Article::with('user')
            ->orderByDesc('view')
            ->when($this->data['trending'], fn($query) => $query->whereNot('id', $this->data['trending']->id))
            ->limit(6)
            ->get();

        $this->data['latest'] = Article::with('user')
            ->when($this->data['trending'], fn($query) => $query->whereNot('id', $this->data['trending']->id))
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        return view('web.home', $this->data);
    }
}
