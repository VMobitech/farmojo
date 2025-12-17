<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{

    protected $fillable = [
        'message',
        'status',
        'user_id'
    ];

    public function users_data()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }
}
