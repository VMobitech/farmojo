<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class AppUser extends Authenticatable
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'country_code',
        'number',
        'otp',
        'otp_expires_at',
        'is_verified',
        'name',
        'form_name',
        'farm_quantity',
        'size_unit',
        'profile_image',
        'current_location',
        'district_id',
        'state_id',
        'country_id',
        'crop_id',
        'profession_id',
        'mandal_id',
        'remember_token',
        'device_id',
        'device_token',
        'device_type',
        'status'
    ];


    protected $hidden = [
        'otp',
        // 'remember_token',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'otp_expires_at' => 'datetime',
    ];

     public function district()
    {
        return $this->belongsTo(District::class);
    }
      public function mandal()
    {
        return $this->belongsTo(Mandal::class);
    }

    public function state()
    {
        return $this->belongsTo(States::class);
    }

    public function country()
    {
        return $this->belongsTo(Countries::class);
    }

     public function crop()
    {
        return $this->belongsTo(Crop::class);
    }
     public function profession()
    {
        return $this->belongsTo(Profession::class);
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

}
