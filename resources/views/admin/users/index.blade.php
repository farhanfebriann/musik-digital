@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — SVARA Admin')
@section('page_title', 'Manajemen Pengguna & Musisi')

@section('content')
<div class="space-y-6 max-w-6xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white">Daftar Pengguna Platform</h1>
            <p class="text-xs text-svara-muted mt-1">Kelola akun musisi dan administrator platform SVARA</p>
        </div>

        <form action="{{ route('admin.users.index') }}" method="GET" class="flex items-center gap-3">
            <select name="role" onchange="this.form.submit()" class="bg-dark-card text-white text-xs px-3 py-2 rounded-xl border border-dark-border">
                <option value="">Semua Peran</option>
                <option value="pendengar" {{ in_array(request('role'), ['pendengar', 'pengunjung']) ? 'selected' : '' }}>Pendengar</option>
                <option value="musisi" {{ in_array(request('role'), ['musisi', 'musician']) ? 'selected' : '' }}>Musisi Svara</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
            </select>
        </form>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-dark-base/80 border-b border-dark-border text-svara-muted uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Pengguna</th>
                        <th class="py-3.5 px-4">Email</th>
                        <th class="py-3.5 px-4">Peran (Role)</th>
                        <th class="py-3.5 px-4">Lokasi</th>
                        <th class="py-3.5 px-4">Terdaftar</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                    @forelse($users as $u)
                    <tr class="hover:bg-dark-hover/50 transition">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $u->avatar_url }}" 
                                     class="w-8 h-8 rounded-full object-cover">
                                <div>
                                    <span class="font-bold text-white block">{{ $u->name }}</span>
                                    <span class="text-[10px] text-svara-muted font-mono">@<span>{{ $u->username ?? '-' }}</span></span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 font-mono text-svara-muted text-[11px]">{{ $u->email }}</td>
                        <td class="py-3.5 px-4">
                            @if($u->role == 'admin')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">Admin Kurator</span>
                            @elseif($u->isMusician())
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-svara-purple/20 text-svara-purple border border-svara-purple/30">Musisi</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-svara-cyan/20 text-svara-cyan border border-svara-cyan/30">Pendengar</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted">
                            {{ $u->location ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted text-[11px]">
                            {{ $u->created_at?->format('d/m/Y') ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.users.show', ['id' => $u->id, 'role' => $u->role]) }}" class="p-1.5 rounded-lg bg-dark-base hover:bg-dark-hover text-svara-muted hover:text-white transition">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                @if(!$u->isAdmin())
                                    <form action="{{ route('admin.users.destroy', ['id' => $u->id, 'role' => $u->role]) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini beserta datanya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-dark-base hover:bg-rose-500/20 text-rose-400 transition">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-svara-muted">
                            Tidak ada data pengguna.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="p-4 border-t border-dark-border">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
