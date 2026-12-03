<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;

class AboutController extends Controller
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
        $this->data['page_title'] = "About Us Page";


        $this->data['records'] = Page::where('page_type', 'about')
            ->orderBy('position')
            ->get();

        $this->data['faq'] = Page::where('page_type', 'faq')
            ->orderBy('position')
            ->get();

        return view('web.about', $this->data);
    }
}
