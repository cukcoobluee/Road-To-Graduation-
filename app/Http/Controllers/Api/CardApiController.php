<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Card;
use Illuminate\Http\JsonResponse;

/**
 * Endpoint BACA SAJA untuk app Unity: GET /api/cards
 * Dilindungi middleware "card.key" (header X-API-KEY), lihat routes/api.php.
 *
 * Perubahan data (tambah/ubah/hapus) tetap hanya lewat halaman admin website.
 */
class CardApiController extends Controller
{
    public function index(): JsonResponse
    {
        $cards = Card::orderBy('id')->get()->map(function (Card $card) {
            return [
                'id'            => $card->id,
                'category'      => $card->category,       // Action Card | Item Card | Mission Card | Character Card
                'name'          => $card->name,
                'faculty'       => $card->faculty,
                'buff'          => $card->buff,           // "Special Buff", contoh: "Negosiasi | Juru Debat"
                'effect'        => $card->effect,         // Kemampuan karakter / efek kartu
                'task'          => $card->task,           // Syarat (Mission Card)
                'price'         => $card->price,          // Harga (Item Card)
                'reward_type'   => $card->reward_type,    // PP | Koin
                'reward_amount' => $card->reward_amount,
                'description'   => $card->description,    // Deskripsi tambahan (opsional)
                'image_url'     => $card->image ? asset('storage/' . $card->image) : null,
                'updated_at'    => optional($card->updated_at)->toIso8601String(),
            ];
        });

        return response()->json([
            'count' => $cards->count(),
            'data'  => $cards,
        ]);
    }
}
