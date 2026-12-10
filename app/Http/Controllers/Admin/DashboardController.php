<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\LicenseTransaction;
use App\Models\Musisi;
use App\Models\Pendengar;
use App\Models\Song;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_songs'        => Song::count(),
            'published'          => Song::where('song_status', 'published')->count(),
            'pending'            => Song::whereIn('song_status', ['pending_review', 'under_review'])->count(),
            'rejected'           => Song::where('song_status', 'rejected')->count(),
            'total_musicians'    => Musisi::count(),
            'total_pengunjung'   => Pendengar::count(),
            'total_transactions' => LicenseTransaction::count(),
            'total_comments'     => Comment::count(),
        ];

        $pendingSongs = Song::whereIn('song_status', ['pending_review', 'under_review'])
                           ->with('musisi')
                           ->latest()->take(5)->get();

        $recentTransactions = LicenseTransaction::with('song', 'musisi')
                                                ->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'pendingSongs', 'recentTransactions'));
    }
}
