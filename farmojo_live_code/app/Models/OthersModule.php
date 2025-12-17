<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OthersModule extends Model
{
    use HasFactory;

    protected $table = 'others_module';

    protected $fillable = [
        'user_id',
        'status',
        'title',
        'description',
        'image',
        'links'
    ];


    public function users_data()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }

   
}
