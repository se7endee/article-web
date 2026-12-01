<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;

class ArticleController extends Controller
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
        $this->data['page_title'] = "Lorem Ipsum | Article Page";
        $domain = $request->route('domain');
        $id     = $request->route('id');

        if ($domain) {
            $user = User::where('domain', $domain)->firstOrFail();
            $this->data['record'] = Article::with('user')
                ->where('user_id',  $user->id)
                ->findOrFail($id);

            $this->data['trending'] = Article::with('user')
                ->whereNot('id', $this->data['record']->id)
                ->where('user_id',  $user->id)
                ->orderByDesc('view')
                ->limit(3)
                ->get();

            $this->data['featured'] = Article::with('user')
                ->whereNot('id', $this->data['record']->id)
                ->where('user_id',  $user->id)
                ->inRandomOrder()
                ->limit(3)
                ->get();

            return view('web.article', $this->data);
        }

        $this->data['record'] = Article::with('user')
            ->find($id);
        $this->data['trending'] = Article::with('user')
            ->whereNot('id', $this->data['record']->id)
            ->orderByDesc('view')
            ->limit(3)
            ->get();
        $this->data['featured'] = Article::with('user')
            ->whereNot('id', $this->data['record']->id)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('web.article', $this->data);
    }
}
