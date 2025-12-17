<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'message',
        'file_path',
        'file_type',
        'file_name',
        'delivered_at',
        'seen_at',
        'product_id',
        'category_name',
    ];

    protected $casts = [
        'delivered_at' => 'datetime',
    ];
    
    
    public function sender()
    {
        return $this->belongsTo(AppUser::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(AppUser::class, 'receiver_id');
    }
}
