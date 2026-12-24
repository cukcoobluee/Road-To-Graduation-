<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Guide;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCard = Card::count();

        $totalAction = Card::where('category', 'Action Card')->count();

        $totalItem = Card::where('category', 'Item Card')->count();

        $totalMission = Card::where('category', 'Mission Card')->count();

        $totalCharacter = Card::where('category', 'Character Card')->count();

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