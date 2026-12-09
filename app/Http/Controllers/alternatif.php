<?php

namespace App\Http\Controllers;

use App\Models\tabelAlternatif;
use Illuminate\Http\Request;

class alternatif extends Controller
{
    private function rules(): array
    {
        return [
            'nama_alternatif' => ['required', 'string', 'max:250'],
            'alamat' => ['required', 'string', 'max:250'],
        ];
    }

    public function storealternatif(Request $request)
    {
        tabelAlternatif::create($request->validate($this->rules()));

        return redirect('/tabel-alternatif')->with('success', 'Alternatif berhasil ditambahkan.');
    }

    public function editalternatif(tabelAlternatif $alternatif)
    {
        return view('admin.edits.alternatif', ['alternatif' => $alternatif]);
    }

    public function updatealternatif(Request $request, tabelAlternatif $alternatif)
    {
        $alternatif->update($request->validate($this->rules()));

        return redirect('/tabel-alternatif')->with('success', 'Alternatif berhasil diperbarui.');
    }

    public function destroyalternatif(tabelAlternatif $alternatif)
    {
        $alternatif->delete(); // nilai di matriks keputusan ikut terhapus (cascade)

        return redirect('/tabel-alternatif')->with('success', 'Alternatif berhasil dihapus.');
    }
}
