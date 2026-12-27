<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MissionCard extends Model
{
    protected $fillable = [
        'name',
        'reward_type',
        'reward_amount',
        'task',
        'stars',
        'image',
    ];

    protected $casts = [
        'reward_amount' => 'integer',
        'stars' => 'integer',
    ];
}