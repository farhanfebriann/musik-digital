<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LicenseTransaction;
use App\Models\Song;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SongController extends Controller
{
    public function index(Request $request)
    {
        $query  = Song::with('musisi', 'transactions')->latest();
        $status = $request->get('status');
        $search = $request->get('q');

        if ($status) {
            $query->where('song_status', $status);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('artist_name', 'like', "%{$search}%");
            });
        }

        $songs = $query->paginate(15)->withQueryString();
        return view('admin.songs.index', compact('songs', 'status', 'search'));
    }

    public function queue(Request $request)
    {
        $songs = Song::whereIn('song_status', ['pending_review', 'under_review'])
                     ->with('musisi', 'transactions')
                     ->latest()->paginate(15);
        return view('admin.songs.queue', compact('songs'));
    }

    public function show(int $id)
    {
        $song = Song::with([
            'musisi',
            'reviews.reviewer',
            'transactions.reviewer',
            'certificate',
        ])->findOrFail($id);

        $latestTransaction = $song->transactions()->latest('license_id')->first();

        return view('admin.songs.show', compact('song', 'latestTransaction'));
    }

    public function approve(Request $request, int $id)
    {
        $song  = Song::findOrFail($id);
        $admin = Auth::guard('admin')->user();
        $notes = $request->input('notes', 'Lagu memenuhi standar platform Svara.');

        try {
            DB::transaction(function () use ($song, $admin, $notes) {
                $song->update(['song_status' => 'published']);

                $tx = $song->transactions()->latest('license_id')->first();
                $certNumber = $tx?->certificate_number ?: LicenseTransaction::generateCertificateNumber();
                $now = now();

                if ($tx) {
                    $tx->update([
                        'license_status'     => 'approved',
                        'admin_id'           => $admin->admin_id,
                        'reviewed_at'        => $now,
                        'issued_at'          => $tx->issued_at ?: $now,
                        'certificate_number' => $certNumber,
                        'admin_notes'        => $notes,
                    ]);
                } else {
                    $tx = LicenseTransaction::create([
                        'musisi_id'          => $song->musisi_id,
                        'song_id'            => $song->song_id,
                        'admin_id'           => $admin->admin_id,
                        'agreement_type'     => 'publication_license',
                        'license_status'     => 'approved',
                        'agreed_at'          => $song->created_at ?: $now,
                        'reviewed_at'        => $now,
                        'issued_at'          => $now,
                        'certificate_number' => $certNumber,
                        'admin_notes'        => $notes,
                    ]);
                }

                $pdf  = Pdf::loadView('pdf.certificate', ['cert' => $tx->load('song.musisi', 'reviewer')]);
                $name = 'certificates/' . $tx->certificate_number . '.pdf';
                Storage::disk('public')->put($name, $pdf->output());
                $tx->update(['certificate_pdf_path' => $name]);
            });
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyetujui lagu: ' . $e->getMessage()]);
        }

        return redirect()->route('admin.songs.show', $song->song_id)
                         ->with('success', 'Lagu berhasil disetujui dan dipublikasikan!');
    }

    public function reject(Request $request, int $id)
    {
        $request->validate(['notes' => 'required|string|min:10|max:1000']);

        $song  = Song::findOrFail($id);
        $admin = Auth::guard('admin')->user();

        try {
            DB::transaction(function () use ($song, $admin, $request) {
                $song->update(['song_status' => 'rejected']);

                $tx = $song->transactions()->latest('license_id')->first();
                if ($tx) {
                    $tx->update([
                        'license_status' => 'rejected',
                        'admin_id'       => $admin->admin_id,
                        'reviewed_at'    => now(),
                        'admin_notes'    => $request->notes,
                    ]);
                } else {
                    LicenseTransaction::create([
                        'musisi_id'      => $song->musisi_id,
                        'song_id'        => $song->song_id,
                        'admin_id'       => $admin->admin_id,
                        'agreement_type' => 'publication_license',
                        'license_status' => 'rejected',
                        'agreed_at'      => $song->created_at ?: now(),
                        'reviewed_at'    => now(),
                        'admin_notes'    => $request->notes,
                    ]);
                }
            });
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menolak lagu.']);
        }

        return redirect()->route('admin.songs.show', $song->song_id)
                         ->with('success', 'Lagu berhasil ditolak.');
    }

    public function requestRevision(Request $request, int $id)
    {
        $request->validate(['notes' => 'required|string|min:10|max:1000']);

        $song  = Song::findOrFail($id);
        $admin = Auth::guard('admin')->user();

        DB::transaction(function () use ($song, $admin, $request) {
            $song->update(['song_status' => 'revision_required']);

            $tx = $song->transactions()->latest('license_id')->first();
            if ($tx) {
                $tx->update([
                    'license_status' => 'revision_required',
                    'admin_id'       => $admin->admin_id,
                    'reviewed_at'    => now(),
                    'admin_notes'    => $request->notes,
                ]);
            } else {
                LicenseTransaction::create([
                    'musisi_id'      => $song->musisi_id,
                    'song_id'        => $song->song_id,
                    'admin_id'       => $admin->admin_id,
                    'agreement_type' => 'publication_license',
                    'license_status' => 'revision_required',
                    'agreed_at'      => $song->created_at ?: now(),
                    'reviewed_at'    => now(),
                    'admin_notes'    => $request->notes,
                ]);
            }
        });

        return redirect()->route('admin.songs.show', $song->song_id)
                         ->with('success', 'Permintaan revisi berhasil dikirim ke musisi.');
    }
}
