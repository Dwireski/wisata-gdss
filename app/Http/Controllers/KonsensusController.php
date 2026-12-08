<?php

namespace App\Http\Controllers;

use App\Services\KonsensusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KonsensusController extends Controller
{
    public function jalankan(Request $request, KonsensusService $konsensus): RedirectResponse
    {
        $user = $request->user();

        abort_unless($konsensus->adalahKetua($user), 403, 'Hanya Ketua yang dapat menjalankan konsensus.');

        if ($konsensus->sudahDijalankan()) {
            return redirect()->route('hasil.akhir')->with('peringatan', 'Konsensus sudah dijalankan.');
        }

        if (! $konsensus->semuaSelesai()) {
            return redirect()->route('dashboard')
                ->with('peringatan', 'Konsensus belum bisa dijalankan: semua decision maker harus selesai menilai.');
        }

        $konsensus->jalankan($user);

        return redirect()->route('hasil.akhir')->with('sukses', 'Konsensus berhasil dijalankan.');
    }

    public function reset(Request $request, KonsensusService $konsensus): RedirectResponse
    {
        abort_unless($konsensus->adalahKetua($request->user()), 403, 'Hanya Ketua yang dapat mereset konsensus.');

        $konsensus->reset();

        return redirect()->route('dashboard')
            ->with('sukses', 'Konsensus direset. Penilaian dapat diubah kembali.');
    }
}
