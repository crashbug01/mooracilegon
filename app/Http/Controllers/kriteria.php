<?php

namespace App\Http\Controllers;

use App\Models\tabelKriteria;
use Illuminate\Http\Request;

class kriteria extends Controller
{
    private function rules(): array
    {
        return [
            'nama_kriteria' => ['required', 'string', 'max:50'],
            'bobot' => ['required', 'numeric', 'min:0', 'max:1'],
            'sifat' => ['required', 'in:benefit,cost'],
        ];
    }

    public function storekriteria(Request $request)
    {
        tabelKriteria::create($request->validate($this->rules()));

        return redirect('/tabel-kriteria')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function editkriteria(tabelKriteria $kriteria)
    {
        return view('admin.edits.kriteria', ['kriteria' => $kriteria]);
    }

    public function updatekriteria(Request $request, tabelKriteria $kriteria)
    {
        $kriteria->update($request->validate($this->rules()));

        return redirect('/tabel-kriteria')->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroykriteria(tabelKriteria $kriteria)
    {
        $kriteria->delete(); // nilai di matriks keputusan ikut terhapus (cascade)

        return redirect('/tabel-kriteria')->with('success', 'Kriteria berhasil dihapus.');
    }
}
