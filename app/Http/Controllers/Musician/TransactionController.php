<?php

namespace App\Http\Controllers\Musician;

use App\Http\Controllers\Controller;
use App\Models\LicenseTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $musisiId = Auth::guard('musisi')->id();
        $transactions = LicenseTransaction::where('musisi_id', $musisiId)
                                          ->with('song')
                                          ->latest()->paginate(10);
        return view('musician.transactions.index', compact('transactions'));
    }

    public function show(int $id)
    {
        $musisiId = Auth::guard('musisi')->id();
        $transaction = LicenseTransaction::where('musisi_id', $musisiId)
                                         ->with(['song', 'reviewer'])
                                         ->findOrFail($id);
        return view('musician.transactions.show', compact('transaction'));
    }

    public function certificates()
    {
        $musisiId = Auth::guard('musisi')->id();
        $certificates = LicenseTransaction::where('musisi_id', $musisiId)
                                          ->whereNotNull('certificate_number')
                                          ->with(['song', 'reviewer'])
                                          ->latest('issued_at')->paginate(10);
        return view('musician.certificates', compact('certificates'));
    }

    public function downloadCertificate(int $id)
    {
        $musisiId = Auth::guard('musisi')->id();
        $cert = LicenseTransaction::where('musisi_id', $musisiId)
                                  ->whereNotNull('certificate_number')
                                  ->with(['song.musisi', 'reviewer'])
                                  ->findOrFail($id);

        $pdf = Pdf::loadView('pdf.certificate', compact('cert'));
        return $pdf->download("svara-cert-{$cert->certificate_number}.pdf");
    }
}
