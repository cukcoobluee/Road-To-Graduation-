<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CardController extends Controller
{
    // ================= READ =================
    public function index()
    {
        $cards = Card::latest()->get();

        return view('admin.karakter.index', compact('cards'));
    }

    // ================= VALIDASI =================
    private function validateCard(Request $request): array
    {
        $validated = $request->validate([

            // UMUM
            'category' => [
                'required',
                Rule::in([
                    'Character Card',
                    'Mission Card',
                    'Action Card',
                    'Item Card',
                ]),
            ],

            'name' => 'required|string|max:255',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            // CHARACTER CARD
            'faculty' => [
                'nullable',
                'required_if:category,Character Card',
                Rule::in([
                    'FIF',
                    'FIT',
                    'FIK',
                    'FKS',
                    'FRI',
                    'FTE',
                    'FK',
                    'FEB',
                ]),
            ],

            'nickname' => [
                'nullable',
                'required_if:category,Character Card',
                'string',
                'max:255',
            ],

            'buff' => [
                'nullable',
                'required_if:category,Character Card',
                'string',
                'max:255',
            ],

            // MISSION CARD
            'reward_type' => [
                'nullable',
                'required_if:category,Mission Card',
                Rule::in(['PP', 'Koin']),
            ],

            'reward_amount' => [
                'nullable',
                'required_if:category,Mission Card',
                'integer',
                'min:1',
            ],

            'task' => [
                'nullable',
                'required_if:category,Mission Card',
                'string',
            ],

            // ACTION CARD
            'value' => [
                'nullable',
                'required_if:category,Action Card',
                'string',
                'max:255',
            ],

            // ACTION CARD DAN ITEM CARD
            'effect' => [
                'nullable',
                'required_if:category,Action Card,Item Card',
                'string',
            ],

            // ITEM CARD
            'price' => [
                'nullable',
                'required_if:category,Item Card',
                'integer',
                'min:0',
            ],

            // BINTANG CHARACTER, MISSION, ACTION
            'stars' => [
                'nullable',
                'required_unless:category,Item Card',
                'integer',
                'min:1',
                'max:5',
            ],

            // DESKRIPSI OPSIONAL
            'description' => 'nullable|string',

        ], [

            'category.required' => 'Kategori kartu wajib dipilih.',
            'category.in' => 'Kategori kartu tidak valid.',

            'name.required' => 'Nama kartu wajib diisi.',

            'faculty.required_if' => 'Fakultas wajib dipilih.',
            'nickname.required_if' => 'Julukan karakter wajib diisi.',
            'buff.required_if' => 'Skill karakter wajib diisi.',

            'reward_type.required_if' => 'Jenis hadiah wajib dipilih.',
            'reward_amount.required_if' => 'Jumlah hadiah wajib diisi.',
            'reward_amount.min' => 'Jumlah hadiah minimal 1.',
            'task.required_if' => 'Syarat misi wajib diisi.',

            'value.required_if' => 'Nilai aksi wajib diisi.',
            'effect.required_if' => 'Efek kartu wajib diisi.',

            'price.required_if' => 'Harga item wajib diisi.',
            'price.min' => 'Harga item tidak boleh negatif.',

            'stars.required_unless' => 'Bintang kartu wajib dipilih.',
            'stars.min' => 'Bintang minimal 1.',
            'stars.max' => 'Bintang maksimal 5.',

            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',

        ]);

        // ================= RESET FIELD =================
        // Bersihkan field kategori lain agar tidak tercampur

        $category = $validated['category'];

        // CHARACTER CARD
        if ($category !== 'Character Card') {

            $validated['faculty'] = null;
            $validated['nickname'] = null;
            $validated['buff'] = null;

        }

        // MISSION CARD
        if ($category !== 'Mission Card') {

            $validated['reward_type'] = null;
            $validated['reward_amount'] = null;
            $validated['task'] = null;

        }

        // ACTION CARD
        if ($category !== 'Action Card') {

            $validated['value'] = null;

        }

        // ACTION DAN ITEM CARD
        if (!in_array($category, [
            'Action Card',
            'Item Card',
        ])) {

            $validated['effect'] = null;

        }

        // ITEM CARD
        if ($category !== 'Item Card') {

            $validated['price'] = null;

        }

        // ITEM CARD TIDAK MEMILIKI BINTANG
        if ($category === 'Item Card') {

            $validated['stars'] = null;

        }

        return $validated;
    }

    // ================= CREATE =================
    public function store(Request $request)
    {
        $validated = $this->validateCard($request);

        // UPLOAD GAMBAR
        if ($request->hasFile('image')) {

            $validated['image'] = $request->file('image')
                ->store('cards', 'public');

        }

        Card::create($validated);

        return redirect()
            ->route('admin.karakter.index')
            ->with('success', 'Kartu berhasil ditambahkan!');
    }

    // ================= UPDATE =================
    public function update(Request $request, Card $karakter)
    {
        $validated = $this->validateCard($request);

        // SIMPAN PATH GAMBAR LAMA
        $oldImage = $karakter->image;

        // JIKA ADA GAMBAR BARU
        if ($request->hasFile('image')) {

            $validated['image'] = $request->file('image')
                ->store('cards', 'public');

        } else {

            // Pertahankan gambar lama
            $validated['image'] = $oldImage;

        }

        // UPDATE DATA
        $karakter->update($validated);

        // HAPUS GAMBAR LAMA SETELAH UPDATE BERHASIL
        if (
            $request->hasFile('image') &&
            $oldImage &&
            $oldImage !== $karakter->image
        ) {

            Storage::disk('public')->delete($oldImage);

        }

        return redirect()
            ->route('admin.karakter.index')
            ->with('success', 'Kartu berhasil diperbarui!');
    }

    // ================= DELETE =================
    public function destroy(Card $karakter)
    {
        $image = $karakter->image;

        // HAPUS DATA KARTU
        $karakter->delete();

        // HAPUS GAMBAR
        if ($image) {

            Storage::disk('public')->delete($image);

        }

        return redirect()
            ->route('admin.karakter.index')
            ->with('success', 'Kartu berhasil dihapus!');
    }
}