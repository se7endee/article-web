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

    public function __invoke(PageRequest $request, $domain = null)
    {
        $this->data['page_title'] = "About Us Page";

        if ($domain) {
            $user = User::where('domain', $domain)->firstOrFail();
            $this->data['about_us'] = Page::where('page_type', 'about_us')
                ->where('user_id', $user->id)
                ->first();
            $this->data['records']['about'] = Page::where('page_type', 'about_us')
                ->where('user_id', $user->id)
                ->when($this->data['about_us'], fn($query) => $query->whereNot('id', $this->data['about_us']->id))
                ->get();
            $this->data['records']['faq'] = Page::where('page_type', 'faq')
                ->where('user_id', $user->id)
                ->get();

            return view('web.about', $this->data);
        }
        return view('web.about', $this->data);
    }
}
