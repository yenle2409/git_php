<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UsersAddress extends Model
{
    protected $table = 'users_address';

    protected $fillable = [
        'user_id',
        'receiver_name',
        'phone',
        'address',
        'ward',
        'district',
        'city',
        'is_default'
    ];
}
