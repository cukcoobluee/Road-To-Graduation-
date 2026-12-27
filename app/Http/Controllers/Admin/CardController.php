<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionCard;
use App\Models\CharacterCard;
use App\Models\ItemCard;
use App\Models\MissionCard;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CardController extends Controller
{
    private const MODELS = [
        'Character Card' => CharacterCard::class,
        'Mission Card'   => MissionCard::class,
        'Action Card'    => ActionCard::class,
        'Item Card'      => ItemCard::class,
    ];

    // ================= READ =================
    public function index()
    {
        $cards = collect();

        foreach (self::MODELS as $category => $model) {
            $cards = $cards->concat(
                $model::all()->each(
                    fn ($card) => $card->setAttribute('category', $category)
                )
            );
        }

        $cards = $cards->sortByDesc('created_at')->values();

        return view('admin.karakter.index', compact('cards'));
    }

    // ================= VALIDASI =================
    private function validateCard(Request $request): array
    {
        return $request->validate([
            // UMUM
            'category' => ['required', Rule::in(array_keys(self::MODELS))],
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            // CHARACTER CARD
            'faculty' => [
                'nullable',
                'required_if:category,Character Card',
                Rule::in(['FIF', 'FIT', 'FIK', 'FKS', 'FRI', 'FTE', 'FK', 'FEB']),
            ],
            'nickname' => 'nullable|required_if:category,Character Card|string|max:255',
            'buff' => 'nullable|required_if:category,Character Card|string|max:255',
            'skill' => 'nullable|required_if:category,Character Card|string',

            // MISSION CARD
            'reward_type' => [
                'nullable',
                'required_if:category,Mission Card',
                Rule::in(['PP', 'Koin']),
            ],
            'reward_amount' => 'nullable|required_if:category,Mission Card|integer|min:1',
            'task' => 'nullable|required_if:category,Mission Card|string',

            // ACTION CARD
            'value' => 'nullable|required_if:category,Action Card|string|max:255',

            // ACTION CARD DAN ITEM CARD
            'effect' => 'nullable|required_if:category,Action Card,Item Card|string',

            // ITEM CARD
            'price' => 'nullable|required_if:category,Item Card|integer|min:0',

            // BINTANG CHARACTER, MISSION, ACTION
            'stars' => 'nullable|required_unless:category,Item Card|integer|min:1|max:5',
        ], [
            'category.required' => 'Kategori kartu wajib dipilih.',
            'category.in' => 'Kategori kartu tidak valid.',
            'name.required' => 'Nama kartu wajib diisi.',
            'faculty.required_if' => 'Fakultas wajib dipilih.',
            'nickname.required_if' => 'Julukan karakter wajib diisi.',
            'buff.required_if' => 'Buff karakter wajib diisi.',
            'skill.required_if' => 'Skill karakter wajib diisi.',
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
    }

    // Ambil hanya field milik kategori tersebut
    private function onlyFillable(string $category, array $data): array
    {
        $model = self::MODELS[$category];

        return Arr::only($data, (new $model)->getFillable());
    }

    // Cari kartu berdasarkan kategori asal + ID
    private function findCard(Request $request, string $id): Model
    {
        $request->validate([
            'original_category' => ['required', Rule::in(array_keys(self::MODELS))],
        ]);

        return self::MODELS[$request->input('original_category')]::findOrFail($id);
    }

    // ================= CREATE =================
    public function store(Request $request)
    {
        $validated = $this->validateCard($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('cards', 'public');
        }

        $category = $validated['category'];

        self::MODELS[$category]::create($this->onlyFillable($category, $validated));

        return redirect()
            ->route('admin.karakter.index')
            ->with('success', 'Kartu berhasil ditambahkan!');
    }

    // ================= UPDATE =================
    public function update(Request $request, string $karakter)
    {
        $card = $this->findCard($request, $karakter);
        $validated = $this->validateCard($request);

        $oldImage = $card->image;

        $validated['image'] = $request->hasFile('image')
            ? $request->file('image')->store('cards', 'public')
            : $oldImage;

        $category = $validated['category'];
        $data = $this->onlyFillable($category, $validated);

        if ($category === $request->input('original_category')) {
            $card->update($data);
        } else {
            // Kategori diganti: pindahkan ke tabel lain (ID akan berubah)
            DB::transaction(function () use ($card, $category, $data) {
                self::MODELS[$category]::create($data);
                $card->delete();
            });
        }

        if ($request->hasFile('image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.karakter.index')
            ->with('success', 'Kartu berhasil diperbarui!');
    }

    // ================= DELETE =================
    public function destroy(Request $request, string $karakter)
    {
        $card = $this->findCard($request, $karakter);
        $image = $card->image;

        $card->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('admin.karakter.index')
            ->with('success', 'Kartu berhasil dihapus!');
    }
}