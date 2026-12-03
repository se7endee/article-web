<?php

namespace App\Laravel\Transformers;

use App\Laravel\Models\Admin;
use App\Laravel\Traits\ResponseGenerator;
use League\Fractal\TransformerAbstract;

class AdminTransformer extends TransformerAbstract
{
    use ResponseGenerator;

    public function transform(Admin $admin)
    {
        return [
            'admin_id' => $admin->id ?: 0,
            'name' => $admin->username ?: "",
            'email' => $admin->email ?: "",
            'date_registered' => $this->date_response($admin->created_at),
            'is_archived' => $admin->trashed(),
            'archived_at' => $this->date_response($admin->deleted_at),
        ];
    }
}
