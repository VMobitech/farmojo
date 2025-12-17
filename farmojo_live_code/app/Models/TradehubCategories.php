<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradehubCategories extends Model
{

    use HasFactory;

    protected $fillable = [
        'name',
        'status'
    ];

    public function Tradesub()
    {
        return $this->hasMany(TradehubSubCategories::class ,'tradehub_cat_id');
    }
}

