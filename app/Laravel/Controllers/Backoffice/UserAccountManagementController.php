<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;

use App\Laravel\Requests\Portal\UserAccountUpdateRequest;

class UserAccountManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'User Account Management';
    }

    public function index()
    {
        $this->data['records'] = User::paginate(5);
        return view('backoffice.user-account-management.index', $this->data);
    }

    public function show(PageRequest $request, $id = null)
    {
        $this->data['record'] = User::find($id);
        return view('backoffice.user-account-management.show', $this->data);
    }

    public function edit(PageRequest $request, $id = null)
    {
        $this->data['record'] = User::find($id);
        return view('backoffice.user-account-management.edit', $this->data);
    }

    public function update(UserAccountUpdateRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $user = User::find($id);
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
            return redirect()->route('backoffice.user_account_management.show', $user);
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function restrict(PageRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {

            $user = User::findOrFail($id);

            if ($user->restricted_at) {
                $user->restricted_at = null;
                $msg = "unrestricted";
            } else {
                $user->restricted_at = now();
                $msg = "restricted";
            }

            $user->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Account ' . $msg . ' successfully!');
            return redirect()->route('backoffice.user_account_management.show', $user);
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }

    public function delete(PageRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {

            $user = User::withTrashed()->findOrFail($id);

            if ($user->trashed()) {
                $user->restore();
                $msg = "restored";
            } else {
                $user->delete();
                $msg = "deleted";
            }

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Account ' . $msg . ' successfully!');
            return redirect()->route('backoffice.user_account_management.show', $user);
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
