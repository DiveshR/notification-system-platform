<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'token',
    'platform',
    'is_active',
    'last_used_at',
])]

class DeviceToken extends Model
{
    //
}
