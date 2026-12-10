<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Musisi;
use App\Models\Pendengar;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('q');
        $role   = $request->get('role');

        $applySearch = function ($query) use ($search) {
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }
            return $query;
        };

        $items = collect();

        if (!$role || $role === 'admin') {
            $items = $items->concat($applySearch(Admin::query())->get());
        }
        if (!$role || in_array($role, ['musisi', 'musician'], true)) {
            $items = $items->concat($applySearch(Musisi::query())->get());
        }
        if (!$role || in_array($role, ['pendengar', 'pengunjung'], true)) {
            $items = $items->concat($applySearch(Pendengar::query())->get());
        }

        $items = $items->sortByDesc('created_at')->values();

        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 15;
        $users = new LengthAwarePaginator(
            $items->slice(($page - 1) * $perPage, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.users.index', compact('users'));
    }

    public function show(Request $request, int $id)
    {
        $role = $request->get('role', 'musisi');

        if ($role === 'admin') {
            $user = Admin::findOrFail($id);
            $user->setRelation('songs', collect());
        } elseif (in_array($role, ['pendengar', 'pengunjung'], true)) {
            $user = Pendengar::findOrFail($id);
            $user->setRelation('songs', collect());
        } else {
            $user = Musisi::with('songs')->findOrFail($id);
        }

        return view('admin.users.show', compact('user'));
    }

    public function destroy(Request $request, int $id)
    {
        $role = $request->get('role');

        if ($role === 'admin') {
            return back()->withErrors(['error' => 'Tidak dapat menghapus akun admin.']);
        }

        if (in_array($role, ['pendengar', 'pengunjung'], true)) {
            Pendengar::findOrFail($id)->delete();
        } elseif ($role === 'musisi') {
            Musisi::findOrFail($id)->delete();
        } else {
            $target = Musisi::find($id) ?? Pendengar::find($id);
            if (!$target) {
                return back()->withErrors(['error' => 'Pengguna tidak ditemukan atau akun admin tidak dapat dihapus.']);
            }
            $target->delete();
        }

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
