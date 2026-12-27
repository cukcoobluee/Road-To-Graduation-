<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemCard extends Model
{
    protected $fillable = [
    'name',
    'effect',
    'price',
    'stars',
    'image',
    ];

    protected $casts = [
        'price' => 'integer',
        'stars' => 'integer',
        ];
}