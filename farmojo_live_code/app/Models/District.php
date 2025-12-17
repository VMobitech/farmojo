<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;

     protected $table ="districts";
    protected $fillable = ['name', 'states_id', 'country_id'];

    public function state()
    {
        return $this->belongsTo(States::class, 'states_id');
    }

    public function country()
    {
        return $this->belongsTo(Countries::class);
    }

    public function mandals()
    {
        return $this->hasMany(Mandal::class);
    }
} 