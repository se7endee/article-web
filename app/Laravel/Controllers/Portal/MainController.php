<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;

class MainController extends Controller
{
    public function __construct()
    {
        $this->data["page_title"] = "Content Management";
    }

    public function home(PageRequest $request)
    {
        return view('portal.cms.home', $this->data);
    }

    public function about(PageRequest $request)
    {
        return view('portal.cms.about', $this->data);
    }

    public function contact(PageRequest $request)
    {
        return view('portal.cms.contact', $this->data);
    }

    public function faq(PageRequest $request)
    {
        return view('portal.cms.faq', $this->data);
    }

    public function index(PageRequest $request)
    {
        echo 1;
    }
}
