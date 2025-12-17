<?php

namespace App\Models;

use App\Traits\ImageUploadTrait;
use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    use ImageUploadTrait;

    protected $fillable = [
        'name',
        'image',
        'status'
    ];
}
