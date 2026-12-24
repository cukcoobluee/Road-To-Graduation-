<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Hanya Super Admin yang boleh membuka halaman ini
        if (auth()->user()->role !== 'super_admin') {
            return redirect()->route('admin.dashboard')->with('akses_ditolak', true);
        }

        $query = User::whereIn('role', ['admin', 'super_admin']);

        // Search pengguna
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        // Statistik pengguna
        $totalUsers = User::whereIn('role', ['admin', 'super_admin'])->count();

        $totalAdmin = User::where('role', 'admin')->count();

        $totalSuperAdmin = User::where('role', 'super_admin')->count();

        return view('admin.kelolaAkses', compact(
            'users',
            'totalUsers',
            'totalAdmin',
            'totalSuperAdmin'
        ));
    }

    public function destroy(User $user)
    {
        if (auth()->user()->role !== 'super_admin') {
            return redirect()->route('admin.dashboard')->with('akses_ditolak', true);
        }

        if ($user->role === 'super_admin') {
            return back()->with('error', 'Super Admin tidak dapat dihapus.');
        }

        if ($user->is(auth()->user())) {
            return back()->with('error', 'Kamu tidak dapat menghapus akunmu sendiri.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}