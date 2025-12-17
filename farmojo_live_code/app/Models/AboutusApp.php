<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutusApp extends Model
{
    use HasFactory;

    protected $table = 'aboutus_app';
    protected $fillable = ['title','description'];
} 