<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = [
        'category',
        'name',
        'faculty',
        'nickname',
        'buff',
        'value',
        'stars',
        'effect',
        'task',
        'price',
        'reward_type',
        'reward_amount',
        'description',
        'image',
    ];

    protected $casts = [
        'stars' => 'integer',
        'price' => 'integer',
        'reward_amount' => 'integer',
    ];
}