<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\Admin;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Backoffice\AdminAccountUpdateRequest;

class ProfileAccountManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Profile Account Management';
    }

    public function show(PageRequest $request)
    {
        $this->data['record'] = Admin::find(auth('admin')->user()->id);
        return view('backoffice.profile.show', $this->data);
    }

    public function edit(PageRequest $request)
    {
        $this->data['record'] = Admin::find(auth('admin')->user()->id);
        return view('backoffice.profile.edit', $this->data);
    }

    public function update(AdminAccountUpdateRequest $request)
    {
        DB::beginTransaction();

        try {
            $admin = Admin::find(auth('admin')->user()->id);
            $admin->username = strtoupper($request->input('username'));
            $admin->email = strtolower($request->input('email'));
            if ($request->filled('password')) {
                $admin->password = bcrypt($request->input('password'));
            }
            $admin->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Account details successfully updated!');
            return redirect()->route('backoffice.profile_management.show');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
