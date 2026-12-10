<?php

namespace App\Http\Controllers\Musician;

use App\Http\Controllers\Controller;
use App\Models\LicenseTransaction;
use App\Models\Song;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $musisiId = Auth::guard('musisi')->id();

        $stats = [
            'total'     => Song::where('musisi_id', $musisiId)->count(),
            'published' => Song::where('musisi_id', $musisiId)->where('song_status', 'published')->count(),
            'pending'   => Song::where('musisi_id', $musisiId)->whereIn('song_status', ['pending_review', 'under_review'])->count(),
            'rejected'  => Song::where('musisi_id', $musisiId)->where('song_status', 'rejected')->count(),
        ];

        $recentSongs = Song::where('musisi_id', $musisiId)
                           ->with('transactions')
                           ->latest()->take(5)->get();

        $recentTransactions = LicenseTransaction::where('musisi_id', $musisiId)
                                                ->with('song')
                                                ->latest()->take(5)->get();

        return view('musician.dashboard', compact('stats', 'recentSongs', 'recentTransactions'));
    }
}
