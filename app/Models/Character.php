<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    use HasFactory;

    protected $guarded = [];

    // INI KUNCI PERBAIKANNYA 👇
    protected $casts = [
        'base_stats' => 'array',
        'skills' => 'array',
        'build_info' => 'array', 
        'tier_data' => 'array', 
    ];
}