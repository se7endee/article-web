<?php

namespace App\Laravel\Controllers\Portal\Settings;

use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\Settings\DomainRequest;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Portal\UserAccountUpdateRequest;

class DomainController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = 'Domain settings';
    }

    public function edit(PageRequest $request)
    {
        $this->data['record'] = User::find(auth('web')->user()->id);
        return view('portal.settings.domain', $this->data);
    }

    public function update(DomainRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = User::find(auth('web')->user()->id);
            $user->domain = $request->input('domain');
            $user->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Domain successfully updated!');
            return redirect()->route('portal.settings.domain');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', 'danger');
            session()->flash('notification-msg', 'Server error. Please try again later.');
            return redirect()->back();
        }
    }
}
