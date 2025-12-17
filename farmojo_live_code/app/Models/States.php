<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class States extends Model
{

    use HasFactory;

    protected $fillable = [
        'name',
        'country_id',
        'status'
    ];

    public function Countries()
    {
        return $this->belongsTo(Countries::class,'country_id');
    }
}
