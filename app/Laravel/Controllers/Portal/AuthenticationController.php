<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\AuthenticateRequest;
use App\Laravel\Requests\Portal\UserAccountStoreRequest;
use Illuminate\Support\Facades\DB;

class AuthenticationController extends Controller
{
    public function __construct() {}

    public function login(PageRequest $request)
    {
        $this->data['page_title'] = "Login Page | Lorem Ipsum";
        return view('portal.auth.login', $this->data);
    }

    public function authenticate(AuthenticateRequest $request)
    {
        $credentials = $request->only('email', 'password');


        // dd($credentials);

        if (!auth('web')->attempt($credentials)) {
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Invalid credentials. Please try again.');
            return redirect()->back();
        } else {
            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Successfully logged in. Welcome back!');
            return redirect()->route('portal.dashboard');
        }
    }

    public function register(PageRequest $request)
    {
        $this->data['page_title'] = "Register Page | Lorem Ipsum";
        return view('portal.auth.register', $this->data);
    }

    public function store(UserAccountStoreRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = new User();
            $user->first_name = strtoupper($request->input('first_name'));
            $user->last_name = strtoupper($request->input('last_name'));
            $user->email = strtolower($request->input('email'));
            $user->password = bcrypt($request->input('password'));
            $user->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Successfully registered. Please login to continue.');
            return redirect()->route('portal.auth.login');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function logout(PageRequest $request)
    {
        auth('web')->logout();
        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Log out successfully. Session closed.');
        return redirect()->route('portal.auth.login');
    }
}
