<?php

namespace App\Laravel\Controllers\Portal\Settings;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\Settings\ProfileRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Portal\UserAccountUpdateRequest;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Profile settings';
    }

    public function edit(PageRequest $request)
    {
        $this->data['record'] = User::find(auth('web')->user()->id);
        return view('portal.settings.profile', $this->data);
    }

    public function update(ProfileRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = User::find(auth('web')->user()->id);
            $user->first_name = strtoupper($request->input('first_name'));
            $user->last_name = strtoupper($request->input('last_name'));
            $user->email = strtolower($request->input('email'));
            $user->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Profile details successfully updated!');
            return redirect()->route('portal.settings.profile');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
