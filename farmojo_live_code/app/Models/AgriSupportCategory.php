<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgriSupportCategory extends Model
{
    protected $fillable = [
        'title',
        'image',
        'status',
        'priority_order'
    ];
}
