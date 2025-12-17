<?php

namespace App\Models;

use App\Traits\ImageUploadTrait;
use Illuminate\Database\Eloquent\Model;

class CropEssential extends Model
{
    use ImageUploadTrait;

    protected $fillable = [
        'brand_name',
        'image',
        'brand_link',
        'status',
        'user_id'
    ];

    public function users_data()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }
}
