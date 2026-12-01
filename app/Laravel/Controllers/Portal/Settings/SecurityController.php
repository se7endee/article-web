<?php

namespace App\Laravel\Controllers\Portal\Settings;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\Settings\SecurityRequest;
use Illuminate\Support\Facades\DB;

class SecurityController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Security settings';
    }

    public function edit(PageRequest $request)
    {
        $this->data['record'] = User::find(auth('web')->user()->id);
        return view('portal.settings.security', $this->data);
    }

    public function update(SecurityRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = User::find(auth('web')->user()->id);
            $user->password = bcrypt($request->input('password'));
            $user->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Security details successfully updated!');
            return redirect()->route('portal.settings.security');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
