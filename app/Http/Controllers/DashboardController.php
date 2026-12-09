<?php

namespace App\Http\Controllers;

use App\Models\tabelAlternatif;
use App\Models\tabelKriteria;
use App\Models\tabelRangking;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAlternatif = tabelAlternatif::count();
        $totalKriteria = tabelKriteria::count();
        $totalBobot = round((float) tabelKriteria::sum('bobot'), 4);

        // Pasangan sekolah x kriteria yang belum punya nilai di matriks keputusan.
        $kosong = DB::table('alternatif as a')
            ->crossJoin('kriteria as k')
            ->leftJoin('mkeputusan as m', function ($join) {
                $join->on('m.id_alternatif', '=', 'a.id_alternatif')
                    ->on('m.id_kriteria', '=', 'k.id_kriteria');
            })
            ->whereNull('m.id_matriks')
            ->select('a.nama_alternatif', 'k.nama_kriteria')
            ->orderBy('a.nama_alternatif')
            ->orderBy('k.id_kriteria')
            ->get();

        $totalSel = $totalAlternatif * $totalKriteria;
        $terisi = $totalSel - $kosong->count();

        $rangking = tabelRangking::orderBy('ranking')->orderBy('nama_alternatif')->get();
        $top = $rangking->take(10);

        return view('admin.index', [
            'totalAlternatif' => $totalAlternatif,
            'totalKriteria' => $totalKriteria,
            'totalBobot' => $totalBobot,
            'bobotSeimbang' => $totalKriteria > 0 && abs($totalBobot - 1) < 0.001,
            'totalSel' => $totalSel,
            'terisi' => $terisi,
            'persenTerisi' => $totalSel > 0 ? (int) round($terisi / $totalSel * 100) : 0,
            'kosong' => $kosong,
            'rangking' => $rangking,
            'chartLabels' => $top->pluck('nama_alternatif')->values(),
            'chartValues' => $top->pluck('nilai_preferensi')->map(fn ($v) => (float) $v)->values(),
        ]);
    }
}
