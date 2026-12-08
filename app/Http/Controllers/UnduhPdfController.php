<?php

namespace App\Http\Controllers;

use App\Services\LaporanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class UnduhPdfController extends Controller
{
    /** PDF lengkap untuk decision maker (sudah login). */
    public function decisionMaker(LaporanService $laporan): Response|RedirectResponse
    {
        $data = $laporan->data(true);
        if ($data === null) {
            return redirect()->route('hasil.akhir')->with('peringatan', 'Konsensus belum dijalankan, jadi belum ada hasil untuk diunduh.');
        }

        return $this->pdf($data, 'Hasil-GDSS-Lengkap');
    }

    /** PDF untuk anggota komunitas (tanpa login, hanya hasil kelompok). */
    public function publik(LaporanService $laporan): Response|RedirectResponse
    {
        $data = $laporan->data(false);
        if ($data === null) {
            return redirect()->route('publik')->with('peringatan', 'Keputusan belum diumumkan, jadi belum ada hasil untuk diunduh.');
        }

        return $this->pdf($data, 'Hasil-GDSS-Wisata');
    }

    private function pdf(array $data, string $nama): Response
    {
        return Pdf::loadView('pdf.hasil', $data)
            ->setPaper('a4', 'portrait')
            ->download($nama.'-'.now()->format('Y-m-d').'.pdf');
    }
}
