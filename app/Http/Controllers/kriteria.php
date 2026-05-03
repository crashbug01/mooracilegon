<?php

namespace App\Http\Controllers;

use App\Models\tabelKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class kriteria extends Controller
{
    public function storekriteria(Request $request)
    {
        // validasi input
        $validatedData = $request->validate([
            'nama_kriteria' => 'required|string',
            'bobot' => 'required|numeric',
            'sifat' => 'required|string',
        ]);

        // ambil id tertinggi
        $maxId = DB::table('kriteria')->max('id_kriteria');

        // tentukan id baru
        $newId = $maxId ? $maxId + 1 : 1;

        // buat data kriteria dengan id manual
        $kriteria = tabelKriteria::create([
            'id_kriteria' => $newId,
            'nama_kriteria' => $request->input('nama_kriteria'),
            'bobot' => $request->input('bobot'),
            'sifat' => $request->input('sifat'),
        ]);

        // cek hasil penyimpanan
        if ($kriteria) {
            return redirect('/tabel-kriteria')->with('success', 'Kriteria berhasil ditambahkan');
        } else {
            return redirect('/form-kriteria')->with('error', 'Kriteria gagal ditambahkan');
        }
    }

    public function editkriteria(tabelKriteria $kriteria)
    {
        return view('admin.edits.kriteria', ['kriteria' => $kriteria]);
    }

    public function updatekriteria(Request $request, tabelKriteria $kriteria)
    {
        $request->validate([
            'nama_kriteria' => 'required',
            'bobot' => 'required',
            'sifat' => 'required',
        ]);

        $input = $request->all();

        $kriteria->update($input);
        return redirect('/tabel-kriteria');
    }

    public function destroykriteria(tabelKriteria $kriteria)
    {
        $kriteria->delete();
        return redirect('/tabel-kriteria');
    }
}
