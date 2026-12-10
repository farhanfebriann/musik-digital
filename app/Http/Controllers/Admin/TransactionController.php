<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LicenseTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = LicenseTransaction::with('musisi', 'song')->latest();
        if ($status = $request->get('status')) {
            $query->where('license_status', $status);
        }
        $transactions = $query->paginate(15)->withQueryString();
        return view('admin.transactions.index', compact('transactions'));
    }

    public function show(int $id)
    {
        $transaction = LicenseTransaction::with('musisi', 'song', 'reviewer')->findOrFail($id);
        return view('admin.transactions.show', compact('transaction'));
    }

    public function certificates(Request $request)
    {
        $certs = LicenseTransaction::whereNotNull('certificate_number')
                                   ->with('song', 'reviewer', 'musisi')
                                   ->latest('issued_at')->paginate(15);
        return view('admin.certificates', compact('certs'));
    }

    public function downloadCertificate(int $id)
    {
        $cert = LicenseTransaction::whereNotNull('certificate_number')
                                  ->with(['song.musisi', 'reviewer'])
                                  ->findOrFail($id);
        $pdf  = Pdf::loadView('pdf.certificate', compact('cert'));
        return $pdf->download("svara-cert-{$cert->certificate_number}.pdf");
    }
}
