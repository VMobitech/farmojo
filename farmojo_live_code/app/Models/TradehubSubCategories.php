<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradehubSubCategories extends Model
{

    use HasFactory;

    protected $fillable = [
        'name',
        'tradehub_cat_id',
        'status'
    ];

    public function Tradecat()
    {
        return $this->belongsTo(TradehubCategories::class,'tradehub_cat_id');
    }

    public function Tradeinner()
    {
        return $this->hasMany(TradehubInnerCategories::class,'tradehub_subcat_id');
    }
}
