<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\Admin;
use App\Laravel\Models\User;
use App\Laravel\Requests\Backoffice\AdminAccountStoreRequest;
use App\Laravel\Requests\Backoffice\AuthenticateRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;

class AuthenticationController extends Controller
{
    public function __construct() {}

    public function login(PageRequest $request)
    {
        $this->data['page_title'] = "Login Page | Lorem Ipsum";
        return view('backoffice.auth.login', $this->data);
    }

    public function authenticate(AuthenticateRequest $request)
    {
        $credentials = $request->only('username', 'password');

        if (!auth('admin')->attempt($credentials)) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Invalid credentials. Please try again.');
            return redirect()->back();
        } else {
            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Successfully logged in. Welcome back!');
            return redirect()->route('backoffice.dashboard');
        }
    }

    public function register(PageRequest $request)
    {
        $this->data['page_title'] = "Register Page | Lorem Ipsum";
        return view('backoffice.auth.register', $this->data);
    }

    public function store(AdminAccountStoreRequest $request)
    {
        DB::beginTransaction();

        try {
            $admin = new Admin();
            $admin->username = strtoupper($request->input('username'));
            $admin->email = strtolower($request->input('email'));
            $admin->password = bcrypt($request->input('password'));
            $admin->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Successfully registered. Please login to continue.');
            return redirect()->route('backoffice.auth.login');
        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function logout(PageRequest $request)
    {
        auth('admin')->logout();
        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Log out successfully. Session closed.');
        return redirect()->route('backoffice.auth.login');
    }
}
