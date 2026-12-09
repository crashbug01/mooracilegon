<?php

namespace App\Http\Controllers;

use App\Models\tabelAlternatif;
use App\Models\tabelKriteria;
use App\Models\tabelNormalisasi;
use App\Models\tabelOptimasi;
use App\Models\tabelRangking;
use App\Models\tampilanMKeputusan;

class tablesController extends Controller
{
    public function talternatif()
    {
        return view('admin.tables.alternatif', [
            'alternatif' => tabelAlternatif::orderBy('id_alternatif')->get(),
        ]);
    }

    public function tkriteria()
    {
        $kriteria = tabelKriteria::orderBy('id_kriteria')->get();
        $totalBobot = round((float) $kriteria->sum('bobot'), 4);

        return view('admin.tables.kriteria', [
            'kriteria' => $kriteria,
            'totalBobot' => $totalBobot,
            'bobotSeimbang' => $kriteria->isNotEmpty() && abs($totalBobot - 1) < 0.001,
        ]);
    }

    public function tMKeputusan()
    {
        return view('admin.tables.mKeputusan', [
            'mKeputusan' => tampilanMKeputusan::orderBy('nama_alternatif')->orderBy('id_matriks')->get(),
        ]);
    }

    public function tnormalisasi()
    {
        return view('admin.tables.normalisasi', [
            'normalisasi' => tabelNormalisasi::orderBy('id_alternatif')->orderBy('id_kriteria')->get(),
        ]);
    }

    public function toptimasi()
    {
        return view('admin.tables.optimasi', [
            'optimasi' => tabelOptimasi::orderBy('id_alternatif')->orderBy('id_kriteria')->get(),
        ]);
    }

    public function trangking()
    {
        return view('admin.tables.rangking', [
            'rangking' => tabelRangking::orderBy('ranking')->orderBy('nama_alternatif')->get(),
        ]);
    }
}
