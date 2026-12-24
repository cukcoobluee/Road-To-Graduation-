<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Guide;

class HomeController extends Controller
{
    public function index()
    {
        $characters = Card::where('category', 'Character Card')
            ->latest()
            ->take(3)
            ->get();

        $stats = [
            'cards'      => Card::count(),
            'characters' => Card::where('category', 'Character Card')->count(),
            'guides'     => Guide::count(),
            'faculties'  => Card::where('category', 'Character Card')
                ->whereNotNull('faculty')
                ->distinct()
                ->count('faculty'),
        ];

        return view('home', compact('characters', 'stats'));
    }
}