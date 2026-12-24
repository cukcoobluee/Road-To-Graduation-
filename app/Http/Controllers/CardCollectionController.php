<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class CardCollectionController extends Controller
{
    public function index()
    {
        $cards = Card::latest()->get();

        $categories = [
            [
                'name' => 'Action Card',
                'description' => 'Kartu aksi untuk memberikan efek khusus selama permainan.',
                'icon' => 'bolt',
                'color' => 'amber',
                'count' => $cards->where('category', 'Action Card')->count(),
            ],
            [
                'name' => 'Item Card',
                'description' => 'Kartu perlengkapan yang dapat dibeli menggunakan Koin.',
                'icon' => 'inventory_2',
                'color' => 'emerald',
                'count' => $cards->where('category', 'Item Card')->count(),
            ],
            [
                'name' => 'Mission Card',
                'description' => 'Kartu tugas dengan hadiah PP atau Koin.',
                'icon' => 'assignment',
                'color' => 'blue',
                'count' => $cards->where('category', 'Mission Card')->count(),
            ],
            [
                'name' => 'Character Card',
                'description' => 'Kartu karakter dengan kemampuan khusus dari setiap fakultas.',
                'icon' => 'person',
                'color' => 'violet',
                'count' => $cards->where('category', 'Character Card')->count(),
            ],
        ];

        $totalCards = $cards->count();

        return view('card-collection', compact(
            'cards',
            'categories',
            'totalCards'
        ));
    }
}
