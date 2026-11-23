<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;

class DashboardController extends Controller
{
    public function __construct() {}

    public function __invoke(PageRequest $request)
    {
        $this->data['page_title'] = "Dashboard Page";
        $this->data['user_count'] = User::count();
        $this->data['user_this_month'] = User::whereMonth('created_at', now()->month)->count();

        return view('backoffice.dashboard', $this->data);
    }
}
