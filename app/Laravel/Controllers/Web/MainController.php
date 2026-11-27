<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Requests\PageRequest;

class MainController extends Controller
{
    public function __construct() {}

    // public function home(PageRequest $request)
    // {
    //     $this->data['page_title'] = "Home Page";

    //     if (!$this->auth_id) {
    //         $this->data['trending'] = Article::with('user')->orderByDesc('view')->first();
    //         $this->data['records'] = Article::with('user')
    //             ->orderByDesc('view')
    //             ->when($this->data['trending'], fn($query) => $query->whereNot('id', $this->data['trending']->id))
    //             ->limit(6)
    //             ->get();

    //         return view('web.home', $this->data);
    //     }

    //     $this->data['trending'] = Article::with('user')
    //         ->where('user_id', $this->auth_id)
    //         ->orderByDesc('view')
    //         ->first();
    //     $this->data['records'] = Article::with('user')
    //         ->where('user_id', $this->auth_id)
    //         ->when($this->data['trending'], fn($query) => $query->whereNot('id', $this->data['trending']->id))
    //         ->limit(6)
    //         ->get();

    //     return view('web.home', $this->data);
    // }

    // public function about(PageRequest $request)
    // {
    //     $this->data['page_title'] = "About Us Page";

    //     if (!$this->auth_id) {
    //         return view('web.about', $this->data);
    //     }

    //     $this->data['about_us'] = Page::where('page_type', 'about_us')
    //         ->where('user_id', $this->auth_id)
    //         ->first();
    //     $this->data['records']['about'] = Page::where('page_type', 'about_us')
    //         ->where('user_id', $this->auth_id)
    //         ->when($this->data['about_us'], fn($query) => $query->whereNot('id', $this->data['about_us']->id))
    //         ->get();
    //     $this->data['records']['faq'] = Page::where('page_type', 'faq')
    //         ->where('user_id', $this->auth_id)
    //         ->get();

    //     return view('web.about', $this->data);
    // }

    // public function contact(PageRequest $request)
    // {
    //     $this->data['page_title'] = "Contact Us Page";

    //     if (!$this->auth_id) {
    //         return view('web.contact', $this->data);
    //     }

    //     $this->data['contact_us'] = Page::where('page_type', 'contact_us')
    //         ->where('user_id', $this->auth_id)
    //         ->first();
    //     $this->data['records']['contact'] = Page::where('page_type', 'contact_us')
    //         ->where('user_id', $this->auth_id)
    //         ->when($this->data['contact_us'], fn($query) => $query->whereNot('id', $this->data['contact_us']->id))
    //         ->get();

    //     return view('web.contact', $this->data);
    // }

    // public function articles(PageRequest $request)
    // {
    //     $this->data['page_title'] = "List of Articles Page";

    //     if (!$this->auth_id) {
    //         $this->data['records'] = Article::with('user')->inRandomOrder()
    //             ->get();
    //         return view('web.articles', $this->data);
    //     }

    //     $this->data['records'] = Article::with('user')
    //         ->where('user_id', $this->auth_id)
    //         ->latest('created_at')
    //         ->get();

    //     return view('web.articles', $this->data);
    // }

    // public function article(PageRequest $request, $id = null)
    // {
    //     $this->data['page_title'] = "Lorem Ipsum | Article Page";

    //     if (!$this->auth_id) {
    //         $this->data['record'] = Article::with('user')->find($id);
    //         $this->data['records'] = Article::with('user')->whereNot('id', $this->data['record']->id)
    //             ->inRandomOrder()
    //             ->limit(3)
    //             ->get();
    //         return view('web.article', $this->data);
    //     }

    //     $this->data['record'] = Article::with('user')->find($id);
    //     $this->data['records'] = Article::with('user')->whereNot('id', $this->data['record']->id)
    //         ->where('user_id', $this->auth_id)
    //         ->limit(3)
    //         ->get();

    //     return view('web.article', $this->data);
    // }

    // public function featured(PageRequest $request)
    // {
    //     $this->data['page_title'] = "Featured Articles";

    //     if (!$this->auth_id) {
    //         $this->data['records'] = Article::with('user')->inRandomOrder()
    //             ->limit(12)
    //             ->get();
    //         return view('web.featured', $this->data);
    //     }

    //     $this->data['records'] = Article::with('user')
    //         ->where('user_id', $this->auth_id)
    //         ->latest('created_at')
    //         ->get();

    //     return view('web.featured', $this->data);
    // }

    // public function trending(PageRequest $request)
    // {
    //     $this->data['page_title'] = "Trending Articles";

    //     if (!$this->auth_id) {
    //         $this->data['records'] = Article::with('user')->orderByDesc('view')
    //             ->limit(12)
    //             ->get();
    //         return view('web.trending', $this->data);
    //     }

    //     $this->data['records'] = Article::with('user')
    //         ->where('user_id', $this->auth_id)
    //         ->orderByDesc('view')
    //         ->get();

    //     return view('web.trending', $this->data);
    // }
}
