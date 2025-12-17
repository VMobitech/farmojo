<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradehubInnerCategories extends Model
{
    use HasFactory;

    protected $table ="tradehub_inner_categories";
    protected $fillable = ['name', 'tradehub_subcat_id', 'tradehub_cat_id','image','status'];

    public function Tradecat()
    {
        return $this->belongsTo(TradehubCategories::class, 'tradehub_cat_id');
    }
    public function Tradesub()
    {
        return $this->belongsTo(TradehubSubCategories::class, 'tradehub_subcat_id');
    }

    public function Tradeinnersub()
    {
        return $this->hasMany(TradehubInnerSubCategories::class, 'tradehub_inner_cat_id');
    }
} 