<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\Admin;
use App\Laravel\Models\User;
use App\Laravel\Requests\Backoffice\AdminAccountStoreRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Backoffice\AdminAccountUpdateRequest;
use App\Laravel\Requests\Backoffice\PasswordRequest;

class AdminAccountManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Admin Account Management';
    }

    public function index()
    {
        $this->data['records'] = Admin::whereNotIn('id', [auth('admin')->user()->id])->paginate(5);
        return view('backoffice.admin-account-management.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        return view('backoffice.admin-account-management.create', $this->data);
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
            session()->flash('notification-msg', 'Account successfully created.');
            return redirect()->route('backoffice.admin_account_management.show', $admin->id);
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }


    public function show(PageRequest $request, $id = null)
    {
        $this->data['record'] = Admin::find($id);

        return view('backoffice.admin-account-management.show', $this->data);
    }


    public function edit(PageRequest $request, $id = null)
    {
        $this->data['record'] = Admin::find($id);

        return view('backoffice.admin-account-management.edit', $this->data);
    }

    public function update(AdminAccountUpdateRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $admin = Admin::find($id);
            $admin->username = strtoupper($request->input('username'));
            $admin->email = strtolower($request->input('email'));
            if ($request->filled('password')) {
                $admin->password = bcrypt($request->input('password'));
            }
            $admin->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Account details successfully updated!');
            return redirect()->route('backoffice.admin_account_management.show', $admin);
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function edit_password(PageRequest $request, $id = null)
    {
        $this->data['record'] = Admin::find($id);
        return view('backoffice.admin-account-management.password', $this->data);
    }

    public function update_password(PasswordRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $admin = Admin::find($id);
            $admin->password = bcrypt($request->input('password'));
            $admin->password_changed_at = now();
            $admin->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Admin password successfully updated!');
            return redirect()->route('backoffice.admin_account_management.show', $admin);
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
