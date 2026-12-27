<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CardApiController extends Controller
{
    private function getCards(string $category): JsonResponse
    {
        $cards = Card::where('category', $category)
            ->orderBy('id')
            ->get()
            ->map(function (Card $card) {
                return [
                    'id'            => $card->id,
                    'category'      => $card->category,
                    'name'          => $card->name,
                    'faculty'       => $card->faculty,
                    'nickname'      => $card->nickname,
                    'buff'          => $card->buff,
                    'value'         => $card->value,
                    'stars'         => $card->stars,
                    'effect'        => $card->effect,
                    'task'          => $card->task,
                    'price'         => $card->price,
                    'reward_type'   => $card->reward_type,
                    'reward_amount' => $card->reward_amount,
                    'description'   => $card->description,

                    'image_url' => $card->image
                        ? asset('storage/' . $card->image)
                        : null,

                    'updated_at' => $card->updated_at
                        ?->toIso8601String(),
                ];
            });

        return response()->json([
            'count' => $cards->count(),
            'data'  => $cards,
        ]);
    }

    // Semua kartu
    public function index(): JsonResponse
    {
        $cards = Card::orderBy('id')->get();

        return response()->json([
            'count' => $cards->count(),
            'data'  => $cards,
        ]);
    }

    // Character Card
    public function characters(): JsonResponse
    {
        return $this->getCards('Character Card');
    }

    // Action Card
    public function actionCards(): JsonResponse
    {
        return $this->getCards('Action Card');
    }

    // Mission Card
    public function missionCards(): JsonResponse
    {
        return $this->getCards('Mission Card');
    }

    // Item Card
    public function itemCards(): JsonResponse
    {
        return $this->getCards('Item Card');
    }

    // GET - Detail satu kartu
public function show($id): JsonResponse
{
    $card = Card::find($id);

    if (!$card) {
        return response()->json([
            'message' => 'Kartu tidak ditemukan'
        ], 404);
    }

    return response()->json([
        'data' => $card
    ]);
}

// PUT - Update kartu
public function update(Request $request, $id): JsonResponse
{
    $card = Card::find($id);

    if (!$card) {
        return response()->json([
            'message' => 'Kartu tidak ditemukan'
        ], 404);
    }

    $validated = $request->validate([
        'category' => 'sometimes|required|string|max:255',
        'name' => 'sometimes|required|string|max:255',
        'faculty' => 'nullable|string|max:255',
        'nickname' => 'nullable|string|max:255',
        'buff' => 'nullable|string',
        'value' => 'nullable|string|max:255',
        'stars' => 'nullable|integer|min:1|max:5',
        'effect' => 'nullable|string',
        'task' => 'nullable|string',
        'price' => 'nullable|integer|min:0',
        'reward_type' => 'nullable|string|max:255',
        'reward_amount' => 'nullable|integer|min:0',
        'description' => 'nullable|string',
    ]);

    $card->update($validated);

    return response()->json([
        'message' => 'Kartu berhasil diupdate',
        'data' => $card->fresh()
    ], 200);
}

// DELETE - Hapus kartu
public function destroy($id): JsonResponse
{
    $card = Card::find($id);

    if (!$card) {
        return response()->json([
            'message' => 'Kartu tidak ditemukan'
        ], 404);
    }

    $card->delete();

    return response()->json([
        'message' => 'Kartu berhasil dihapus'
    ], 200);
}
}