<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradehubInnerSubCategories extends Model
{
    use HasFactory;

    protected $table ="tradehub_inner_sub_categories";
    protected $fillable = [
        'user_id',
        'name',
        'tradehub_cat_id',
        'tradehub_subcat_id',
        'tradehub_inner_cat_id',
        'status',
        'images',
        'description',
        'price',
        'currency',
        'quantity_available',
        'quantity_weight',
        'location_url',
        'location_text',   
    ];

    protected $casts = [   
        'images' => 'array'
    ];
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
        return $this->belongsTo(TradehubInnerCategories::class, 'tradehub_inner_cat_id');
    }
    public function users_data()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }
} 