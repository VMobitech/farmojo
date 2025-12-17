<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mandal extends Model
{
    use HasFactory;

   
    protected $table = 'mandal';
    protected $fillable = ['name', 'district_id', 'states_id', 'country_id'];

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function state()
    {
        return $this->belongsTo(States::class, 'states_id');
    }

    public function country()
    {
        return $this->belongsTo(Countries::class);
    }
} 