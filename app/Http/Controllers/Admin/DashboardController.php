<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionCard;
use App\Models\CharacterCard;
use App\Models\Guide;
use App\Models\ItemCard;
use App\Models\MissionCard;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAction = ActionCard::count();

        $totalItem = ItemCard::count();

        $totalMission = MissionCard::count();

        $totalCharacter = CharacterCard::count();

        $totalCard = $totalAction + $totalItem + $totalMission + $totalCharacter;

        $totalGuides = Guide::count();

        // Hanya tampilkan 5 Guides
        $guides = Guide::orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCard',
            'totalAction',
            'totalItem',
            'totalMission',
            'totalCharacter',
            'totalGuides',
            'guides'
        ));
    }
}