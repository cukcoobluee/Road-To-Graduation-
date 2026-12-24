<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = [
        'category',
        'name',
        'faculty',
        'buff',
        'effect',
        'task',
        'price',
        'reward_type',
        'reward_amount',
        'description',
        'image',
    ];
}
