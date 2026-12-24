<?php

namespace App\Http\Controllers;

use App\Models\Card;

class CharacterController extends Controller
{
    public function show(Card $card)
    {
        abort_unless($card->category === 'Character Card', 404);

        return view('characters.show', compact('card'));
    }
}
