<?php

namespace App\Http\Controllers;

use App\Models\tabelMKeputusan;
use App\Models\tabelAlternatif;
use App\Models\tabelKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class mKeputusan extends Controller
{
    public function storemkeputusan(Request $request)
    {
        $validatedData = $request->validate([
            'id_alternatif' => 'required|exists:alternatif,id_alternatif',
            'id_kriteria' => 'required|exists:kriteria,id_kriteria',
            'nilai' => 'required|numeric',
        ]);

        // ambil id tertinggi
        $maxId = DB::table('mkeputusan')->max('id_matriks');

        // tentukan id baru
        $newId = $maxId ? $maxId + 1 : 1;

        // buat data mKeputusan dengan id manual
        $mKeputusan = tabelMKeputusan::create([
            'id_matriks' => $newId,
            'id_alternatif' => $request->input('id_alternatif'),
            'id_kriteria' => $request->input('id_kriteria'),
            'nilai' => $request->input('nilai'),
        ]);

        if ($mKeputusan) {
            return redirect('/tabel-mkeputusan')->with('success', 'Matriks keputusan berhasil ditambahkan');
        } else {
            return redirect('/form-mkeputusan')->with('error', 'Matriks keputusan gagal ditambahkan');
        }
    }

    public function editmkeputusan(tabelMKeputusan $mKeputusan)
    {
        $kriteria = tabelKriteria::all();
        $alternatif = tabelAlternatif::all();
        return view('admin.edits.mKeputusan', [
            'mKeputusan' => $mKeputusan,
            'kriteria' => $kriteria,
            'alternatif' => $alternatif,
        ]);
    }

    public function updatemkeputusan(Request $request, tabelMKeputusan $mKeputusan)
    {
        $request->validate([
            'id_alternatif' => 'required|exists:alternatif,id_alternatif',
            'id_kriteria' => 'required|exists:kriteria,id_kriteria',
            'nilai' => 'required|numeric',
        ]);

        $input = $request->all();
        $mKeputusan->update($input);
        return redirect('/tabel-mkeputusan');
    }

    public function destroymkeputusan(tabelMKeputusan $mKeputusan)
    {
        $mKeputusan->delete();
        return redirect('/tabel-mkeputusan');
    }
}
