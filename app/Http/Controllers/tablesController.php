<?php

namespace App\Http\Controllers;

use App\Models\tabelAlternatif;
use App\Models\tabelKriteria;
use App\Models\tabelMKeputusan;
use App\Models\tabelNormalisasi;
use App\Models\tabelOptimasi;
use App\Models\tabelRangking;
use App\Models\tampilanMKeputusan;
use Illuminate\Http\Request;

class tablesController extends Controller
{
    public function talternatif()
    {
        $alternatif = tabelAlternatif::all();
        return view("admin.tables.alternatif", ['alternatif' => $alternatif]);
    }

    public function tkriteria()
    {
        $kriteria = tabelKriteria::all();
        return view("admin.tables.kriteria", ['kriteria' => $kriteria]);
    }

    public function tMKeputusan()
    {
        $mKeputusan = tampilanMKeputusan::all();
        return view("admin.tables.mKeputusan", ['mKeputusan' => $mKeputusan]);
    }

    public function tnormalisasi()
    {
        $normalisasi = tabelNormalisasi::all();
        return view("admin.tables.normalisasi", ['normalisasi' => $normalisasi]);
    }

    public function toptimasi()
    {
        $optimasi = tabelOptimasi::all();
        return view("admin.tables.optimasi", ['optimasi' => $optimasi]);
    }

    public function trangking()
    {
        $rangking = tabelRangking::all();
        return view("admin.tables.rangking", ['rangking' => $rangking]);
    }
}
