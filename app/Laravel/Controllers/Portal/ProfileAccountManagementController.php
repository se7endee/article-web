<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Portal\UserAccountUpdateRequest;

class ProfileAccountManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Profile Account Management';
    }

    public function show(PageRequest $request)
    {
        $this->data['record'] = User::find(auth()->user()->id);

        return view('portal.profile.show', $this->data);
    }

    public function edit(PageRequest $request)
    {
        $this->data['record'] = User::find(auth()->user()->id);

        return view('portal.profile.edit', $this->data);
    }

    public function update(UserAccountUpdateRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = User::find(auth('web')->user()->id);
            $user->first_name = strtoupper($request->input('first_name'));
            $user->last_name = strtoupper($request->input('last_name'));
            $user->email = strtolower($request->input('email'));
            if ($request->filled('password')) {
                $user->password = bcrypt($request->input('password'));
            }
            $user->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Account details successfully updated!');
            return redirect()->route('portal.profile_management.show');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
