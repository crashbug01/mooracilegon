<?php

namespace App\Http\Controllers;

use App\Models\tabelAlternatif;
use App\Models\tabelKriteria;
use Illuminate\Http\Request;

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
        $kriteria = tabelKriteria::all();
        $alternatif = tabelAlternatif::all();
        return view(
            'admin.forms.mKeputusan',
            [
                'kriteria' => $kriteria,
                'alternatif' => $alternatif,
            ]
        );
    }
}
