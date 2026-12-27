<?php

namespace App\Http\Controllers;

use App\Models\CharacterCard;

class CharacterController extends Controller
{
    public function show(CharacterCard $card)
    {
        return view('characters.show', compact('card'));
    }
}