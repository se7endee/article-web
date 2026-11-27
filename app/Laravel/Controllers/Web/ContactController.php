<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Requests\PageRequest;

class ContactController extends Controller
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
        $this->data['page_title'] = "Contact Us Page";

        if (!$this->auth_id) {
            return view('web.contact', $this->data);
        }

        $this->data['contact_us'] = Page::where('page_type', 'contact_us')
            ->where('user_id', $this->auth_id)
            ->first();
        $this->data['records']['contact'] = Page::where('page_type', 'contact_us')
            ->where('user_id', $this->auth_id)
            ->when($this->data['contact_us'], fn($query) => $query->whereNot('id', $this->data['contact_us']->id))
            ->get();

        return view('web.contact', $this->data);
    }
}
