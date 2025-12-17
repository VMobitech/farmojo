<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseSubCategories extends Model
{
    use HasFactory;

    protected $fillable = [

        'user_id',
        'category_id',
        'title',
        'description',
        'images',
        'location_url',
        'capacity',
        'quantity_weight',
        'storage_type',
        'commidity',
        'availability',
        'status'
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function warehousecategory()
    {
        return $this->belongsTo(WarehouseCategories::class, 'category_id');
    }

    public function users_data()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }
}
