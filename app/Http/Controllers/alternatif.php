<?php

namespace App\Http\Controllers;

use App\Models\tabelAlternatif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class alternatif extends Controller
{
    public function storealternatif(Request $request)
    {
        $validatedData = $request->validate([
            'nama_alternatif' => 'required|string',
            'alamat' => 'required|string',
        ]);

        // ambil id tertinggi
        $maxId = DB::table('alternatif')->max('id_alternatif');

        // tentukan id baru
        $newId = $maxId ? $maxId + 1 : 1;

        // buat data alternatif dengan id manual
        $alternatif = tabelAlternatif::create([
            'id_alternatif' => $newId,
            'nama_alternatif' => $request->input('nama_alternatif'),
            'alamat' => $request->input('alamat'),
        ]);

        if ($alternatif) {
            return redirect('/tabel-alternatif')->with('success', 'Alternatif berhasil ditambahkan');
        } else {
            return redirect('/form-alternatif')->with('error', 'Alternatif gagal ditambahkan');
        }
    }

    public function editalternatif(tabelAlternatif $alternatif)
    {
        return view("admin.edits.alternatif", ['alternatif' => $alternatif]);
    }

    public function updatealternatif(Request $request, tabelAlternatif $alternatif)
    {
        $request->validate([
            'nama_alternatif' => 'required',
            'alamat' => 'required',
        ]);

        $input = $request->all();

        $alternatif->update($input);
        return redirect('/tabel-alternatif');
    }

    public function destroyalternatif(tabelAlternatif $alternatif)
    {
        $alternatif->delete();
        return redirect('/tabel-alternatif');
    }
}
