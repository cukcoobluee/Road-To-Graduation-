<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CharacterCard extends Model
{
    protected $fillable = [
        'name',
        'faculty',
        'nickname',
        'buff',
        'skill',
        'stars',
        'image',
    ];

    protected $casts = [
        'stars' => 'integer',
    ];
}