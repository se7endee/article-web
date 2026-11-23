<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;

class DashboardController extends Controller
{
    public function __construct() {}

    public function __invoke(PageRequest $request)
    {
        $this->data['page_title'] = "Dashboard Page";
        return view('portal.dashboard', $this->data);
    }
}
