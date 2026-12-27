<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionCard extends Model
{
    protected $fillable = [
        'name',
        'value',
        'effect',
        'stars',
        'image',
    ];

    protected $casts = [
        'stars' => 'integer',
    ];
}