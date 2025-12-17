<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgriGuidePdf extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'pdf_file',
        'status'
    ];

    public function category()
    {
        return $this->belongsTo(AgriGuideCategory::class, 'category_id');
    }

    public function users_data()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }
}
