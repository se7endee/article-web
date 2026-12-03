<?php

namespace App\Laravel\Transformers;

use App\Laravel\Models\User;
use League\Fractal\TransformerAbstract;

use App\Laravel\Traits\ResponseGenerator;

class UserTransformer extends TransformerAbstract
{
    use ResponseGenerator;

    public function transform(User $user)
    {
        return [
            'user_id' => $user->id ?: 0,
            'name' => $user->first_name . ' ' . $user->last_name ?: "",
            'email' => $user->email ?: "",
            'date_registered' => $this->date_response($user->created_at),
            'is_restricted' => $user->restrcted_at ? true : false,
            'is_archived' => $user->trashed(),
            'archived_at' => $this->date_response($user->deleted_at),
        ];
    }
}
