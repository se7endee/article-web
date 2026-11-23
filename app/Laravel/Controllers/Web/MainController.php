<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Requests\PageRequest;

class MainController extends Controller
{
    public function __construct()
    {
        $this->data['title'] = "Lorem ipsum dolor sit amet consectetur adipisicing elit sit eos sint eum illo tenetur.";
        $this->data['content'] = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Sit eos sint eum illo tenetur 
                laborum praesentium sequi atque numquam placeat dolores, perspiciatis rem facere dolore 
                sed assumenda molestiae illum aliquam.";
    }

    public function index(PageRequest $request)
    {
        $this->data['page_title'] = "Home Page";
        return view('web.home', $this->data);
    }

    public function about(PageRequest $request)
    {
        $this->data['page_title'] = "About Us Page";
        return view('web.about', $this->data);
    }

    public function contact(PageRequest $request)
    {
        $this->data['page_title'] = "Contact Us Page";
        return view('web.contact', $this->data);
    }

    public function articles(PageRequest $request)
    {
        $this->data['page_title'] = "List of Articles Page";
        return view('web.articles', $this->data);
    }

    public function article(PageRequest $request)
    {
        $this->data['page_title'] = "Lorem Ipsum | Article Page";
        return view('web.article', $this->data);
    }

    public function featured(PageRequest $request)
    {
        $this->data['page_title'] = "Featured Articles";
        return view('web.featured', $this->data);
    }

    public function trending(PageRequest $request)
    {
        $this->data['page_title'] = "Trending Articles";
        return view('web.trending', $this->data);
    }
}
