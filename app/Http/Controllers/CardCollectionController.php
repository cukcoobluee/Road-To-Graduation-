<?php

namespace App\Http\Controllers;

use App\Models\ActionCard;
use App\Models\CharacterCard;
use App\Models\ItemCard;
use App\Models\MissionCard;

class CardCollectionController extends Controller
{
    public function index()
    {
        $categories = [
            [
                'name' => 'Action Card',
                'model' => ActionCard::class,
                'description' => 'Kartu aksi untuk memberikan efek khusus selama permainan.',
                'icon' => 'bolt',
                'color' => 'amber',
            ],
            [
                'name' => 'Item Card',
                'model' => ItemCard::class,
                'description' => 'Kartu perlengkapan yang dapat dibeli menggunakan Koin.',
                'icon' => 'inventory_2',
                'color' => 'emerald',
            ],
            [
                'name' => 'Mission Card',
                'model' => MissionCard::class,
                'description' => 'Kartu tugas dengan hadiah PP atau Koin.',
                'icon' => 'assignment',
                'color' => 'blue',
            ],
            [
                'name' => 'Character Card',
                'model' => CharacterCard::class,
                'description' => 'Kartu karakter dengan kemampuan khusus dari setiap fakultas.',
                'icon' => 'person',
                'color' => 'violet',
            ],
        ];

        $cards = collect();

        foreach ($categories as $key => $category) {
            $items = $category['model']::all()->each(
                fn ($card) => $card->setAttribute('category', $category['name'])
            );

            $categories[$key]['count'] = $items->count();
            $cards = $cards->concat($items);
        }

        $cards = $cards->sortByDesc('created_at')->values();
        $totalCards = $cards->count();

        return view('card-collection', compact(
            'cards',
            'categories',
            'totalCards'
        ));
    }
}