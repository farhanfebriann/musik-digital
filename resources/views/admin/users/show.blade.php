@extends('layouts.admin')

@section('title', 'Detail Pengguna ??? ' . $user->name)
@section('page_title', 'Profil Pengguna: ' . $user->name)

@section('content')
<div class="space-y-6 max-w-4xl">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-xs text-svara-muted hover:text-white transition">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Daftar Pengguna</span>
    </a>

    <div class="bg-dark-card border border-dark-border rounded-3xl p-8 shadow-xl space-y-6">
        <div class="flex items-center gap-6 pb-6 border-b border-dark-border">
            <img src="{{ $user->avatar_url }}" 
                 class="w-20 h-20 rounded-2xl object-cover border-2 border-dark-border">
            <div>
                <h1 class="text-2xl font-bold text-white">{{ $user->name }}</h1>
                <p class="text-xs text-svara-muted">{{ $user->email }} &bull; Peran: <span class="text-svara-cyan font-bold uppercase">{{ $user->role }}</span></p>
                <p class="text-xs text-svara-muted mt-1">{{ $user->location ?? 'Indonesia' }}</p>
            </div>
        </div>

        <div>
            <h3 class="font-bold text-white text-sm mb-3">Karya yang Diajukan ({{ $user->songs->count() }})</h3>
            <div class="space-y-2">
                @forelse($user->songs as $s)
                    <div class="bg-dark-base/50 p-3 rounded-xl border border-dark-border flex items-center justify-between text-xs">
                        <span class="font-bold text-white">{{ $s->title }} ({{ $s->genre }})</span>
                        @if($s->status == 'published')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Terbit</span>
                        @elseif(in_array($s->status, ['pending_review', 'under_review']))
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30">Kurasi</span>
                        @elseif($s->status == 'revision_required')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-500/15 text-indigo-400 border border-indigo-500/30">Revisi</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/15 text-rose-400 border border-rose-500/30">Ditolak</span>
                        @endif
                    </div>
                @empty
                    <div class="text-xs text-svara-muted py-2">Belum ada karya yang diajukan oleh pengguna ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

