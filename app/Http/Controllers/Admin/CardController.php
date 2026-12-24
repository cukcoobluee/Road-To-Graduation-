<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CardController extends Controller
{
    public function index()
    {
        $cards = Card::latest()->get();

        return view('admin.karakter.index', compact('cards'));
    }

    private function validateCard(Request $request): array
    {
        $validated = $request->validate([
            'category' => [
                'required',
                Rule::in([
                    'Action Card',
                    'Item Card',
                    'Mission Card',
                    'Character Card',
                ]),
            ],
            'name' => 'required|string|max:255',
            'faculty' => 'nullable|required_if:category,Character Card|string|max:50',
            'buff' => 'nullable|required_if:category,Character Card|string|max:255',
            'effect' => 'nullable|string',
            'task' => 'nullable|required_if:category,Mission Card|string',
            'price' => 'nullable|required_if:category,Item Card|integer|min:0',
            'reward_type' => 'nullable|required_if:category,Mission Card|in:PP,Koin',
            'reward_amount' => 'nullable|required_if:category,Mission Card|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->category !== 'Character Card') {
            $validated['faculty'] = null;
            $validated['buff'] = null;
        }

        if ($request->category !== 'Item Card') {
            $validated['price'] = null;
        }

        if ($request->category !== 'Mission Card') {
            $validated['task'] = null;
            $validated['reward_type'] = null;
            $validated['reward_amount'] = null;
        }

        return $validated;
    }

    public function store(Request $request)
    {
        $validated = $this->validateCard($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('cards', 'public');
        }

        Card::create($validated);

        return redirect()->route('admin.karakter.index')
            ->with('success', 'Kartu berhasil ditambahkan!');
    }

    public function update(Request $request, Card $karakter)
    {
        $validated = $this->validateCard($request);

        if ($request->hasFile('image')) {
            if ($karakter->image) {
                Storage::disk('public')->delete($karakter->image);
            }

            $validated['image'] = $request->file('image')
                ->store('cards', 'public');
        }

        $karakter->update($validated);

        return redirect()->route('admin.karakter.index')
            ->with('success', 'Kartu berhasil diperbarui!');
    }

    public function destroy(Card $karakter)
    {
        if ($karakter->image) {
            Storage::disk('public')->delete($karakter->image);
        }

        $karakter->delete();

        return redirect()->route('admin.karakter.index')
            ->with('success', 'Kartu berhasil dihapus!');
    }
}
