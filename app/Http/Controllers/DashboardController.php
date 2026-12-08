<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Konsensus;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use App\Services\KonsensusService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, KonsensusService $konsensus): View
    {
        $user = $request->user();

        // Jumlah nilai yang harus diisi tiap DM: alternatif x kriteria bersumber DM (5 x 3 = 15).
        $target = Alternatif::count() * Kriteria::where('sumber', 'dm')->count();

        $terisiPerUser = Penilaian::selectRaw('user_id, count(*) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        $dms = User::orderByDesc('level')->orderBy('id')->get();

        $status = $dms->map(function (User $dm) use ($terisiPerUser, $target) {
            $terisi = (int) ($terisiPerUser[$dm->id] ?? 0);

            if ($terisi === 0) {
                $label = 'Belum menilai';
                $kelas = 'none';
            } elseif ($target > 0 && $terisi >= $target) {
                $label = 'Sudah menilai';
                $kelas = 'ok';
            } else {
                $label = 'Sedang menilai';
                $kelas = 'warn';
            }

            return [
                'user' => $dm,
                'terisi' => $terisi,
                'target' => $target,
                'persen' => $target > 0 ? min(100, (int) round($terisi / $target * 100)) : 0,
                'label' => $label,
                'kelas' => $kelas,
            ];
        });

        $terkunci = $konsensus->sudahDijalankan();
        $keputusan = $terkunci
            ? Konsensus::with('alternatif')->orderBy('ranking_akhir')->first()?->alternatif?->nama
            : null;

        return view('dashboard', [
            'user' => $user,
            'status' => $status,
            'saya' => $status->first(fn (array $s) => (int) $s['user']->id === (int) $user->id),
            'selesai' => $status->where('label', 'Sudah menilai')->count(),
            'totalDm' => $status->count(),
            'levelTertinggi' => $dms->max('level'),
            'alternatifs' => Alternatif::orderBy('kode')->get(),
            'terkunci' => $terkunci,
            'keputusan' => $keputusan,
            'semuaSelesai' => $konsensus->semuaSelesai(),
            'adalahKetua' => $konsensus->adalahKetua($user),
        ]);
    }
}
