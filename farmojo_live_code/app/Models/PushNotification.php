<?php

namespace App\Models;

use App\Traits\ImageUploadTrait;
use Illuminate\Database\Eloquent\Model;

class PushNotification extends Model
{
    use ImageUploadTrait;

    protected $fillable = [
        'user_id', // Multiple comma-separated user IDs
        'title', // Notification title
        'description', // Notification description
        'image', // Notification image
        'status'
    ];

    public function getUsersAttribute()
    {
        if (empty($this->user_id)) {
            return collect();
        }
        
        $userIds = array_map('trim', explode(',', $this->user_id));
        return AppUser::whereIn('id', $userIds)->get();
    }

    
    public function scopeForUser($query, $userId)
    {
        return $query->whereRaw("FIND_IN_SET(?, user_id)", [$userId]);
    }

 
    public function setUserIdsAttribute($userIds)
    {
        if (is_array($userIds)) {
            $this->attributes['user_id'] = implode(',', $userIds);
        } else {
            $this->attributes['user_id'] = $userIds;
        }
    }

    public function getUserIdsAttribute()
    {
        if (empty($this->user_id)) {
            return [];
        }
        return array_map('trim', explode(',', $this->user_id));
    }
}
