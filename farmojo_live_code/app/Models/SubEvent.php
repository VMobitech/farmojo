<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubEvent extends Model
{
    use HasFactory;

    protected $fillable = [

        'user_id',
        'events_id',
        'title',
        'description',
        'images',
        'location_url',
        'location_text',
        'from_date',
        'to_date',
        'timings',
        'status'
    ];

    protected $casts = [
        'images' => 'array',
        'from_date' => 'date',  
        'to_date' => 'date'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'events_id');
    }

    public function users_data()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }
}
