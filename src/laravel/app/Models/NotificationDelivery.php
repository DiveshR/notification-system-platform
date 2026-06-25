<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'notification_id',
    'user_id',
    'device_token_id',
    'status',
    'attempt_count',
    'last_error',
    'sent_at',
    'delivered_at',
])]
class NotificationDelivery extends Model
{
    //
}
