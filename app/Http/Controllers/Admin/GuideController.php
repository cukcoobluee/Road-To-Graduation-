<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guide;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    public function index(Request $request)
    {
        $guides = Guide::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%');
            })
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.guides', compact('guides'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'sort_order' => 'required|integer|min:0',
        ]);

        Guide::create($validated);

        return redirect()
            ->route('admin.guides.index')
            ->with('success', 'Guide berhasil ditambahkan!');
    }

    public function update(Request $request, Guide $guide)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'sort_order' => 'required|integer|min:0',
        ]);

        $guide->update($validated);

        return redirect()
            ->route('admin.guides.index')
            ->with('success', 'Guide berhasil diperbarui!');
    }

    public function destroy(Guide $guide)
    {
        $guide->delete();

        return redirect()
            ->route('admin.guides.index')
            ->with('success', 'Guide berhasil dihapus!');
    }
}