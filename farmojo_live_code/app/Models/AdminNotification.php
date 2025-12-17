<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminNotification extends Model
{

    protected $fillable = [
        'user_id', 'title', 'description', 'type', 'status', 'link'
    ];

    public function users_data()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }
}
