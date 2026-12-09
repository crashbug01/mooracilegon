<?php

namespace App\Http\Controllers;

use App\Models\tabelAlternatif;
use App\Models\tabelKriteria;
use App\Models\tabelMKeputusan;

class formsController extends Controller
{
    public function falternatif()
    {
        return view('admin.forms.alternatif');
    }

    public function fkriteria()
    {
        return view('admin.forms.kriteria');
    }

    public function fMKeputusan()
    {
        return view('admin.forms.mKeputusan', [
            'kriteria' => tabelKriteria::orderBy('id_kriteria')->get(),
            'alternatif' => tabelAlternatif::orderBy('id_alternatif')->get(),
        ]);
    }

    /**
     * Input massal: satu grid sekolah x kriteria, terisi dengan nilai yang sudah ada.
     */
    public function fMatriksMassal()
    {
        $nilai = [];
        foreach (tabelMKeputusan::all() as $m) {
            $nilai[$m->id_alternatif][$m->id_kriteria] = $m->nilai;
        }

        return view('admin.forms.matriksMassal', [
            'kriteria' => tabelKriteria::orderBy('id_kriteria')->get(),
            'alternatif' => tabelAlternatif::orderBy('id_alternatif')->get(),
            'nilai' => $nilai,
        ]);
    }
}
