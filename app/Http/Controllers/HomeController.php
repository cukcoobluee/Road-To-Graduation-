<?php

namespace App\Http\Controllers;

use App\Models\ActionCard;
use App\Models\CharacterCard;
use App\Models\Guide;
use App\Models\ItemCard;
use App\Models\MissionCard;

class HomeController extends Controller
{
    public function index()
    {
        $characters = CharacterCard::latest()
            ->take(3)
            ->get();

        $characterCount = CharacterCard::count();

        $stats = [
            'cards'      => $characterCount
                + ActionCard::count()
                + MissionCard::count()
                + ItemCard::count(),
            'characters' => $characterCount,
            'guides'     => Guide::count(),
            'faculties'  => CharacterCard::distinct()->count('faculty'),
        ];

        return view('home', compact('characters', 'stats'));
    }

    public function show(CharacterCard $card)
    {
        $card->setAttribute('category', 'Character Card');

        return view('characters.show', compact('card'));
    }
}