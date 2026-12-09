<?php

namespace App\Http\Controllers;

use App\Models\tabelAlternatif;
use App\Models\tabelKriteria;
use App\Models\tabelMKeputusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class mKeputusan extends Controller
{
    /**
     * Satu pasangan sekolah x kriteria hanya boleh punya satu nilai.
     * Duplikat akan menggandakan jumlah kuadrat pada normalisasi dan merusak peringkat.
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $unique = Rule::unique('mkeputusan', 'id_alternatif')
            ->where(fn ($query) => $query->where('id_kriteria', $request->input('id_kriteria')));

        if ($ignoreId !== null) {
            $unique->ignore($ignoreId, 'id_matriks');
        }

        return $request->validate([
            'id_alternatif' => ['required', 'integer', 'exists:alternatif,id_alternatif', $unique],
            'id_kriteria' => ['required', 'integer', 'exists:kriteria,id_kriteria'],
            'nilai' => ['required', 'numeric', 'min:0'],
        ], [
            'id_alternatif.unique' => 'Nilai untuk kombinasi sekolah dan kriteria ini sudah ada. Gunakan Edit untuk mengubahnya.',
        ]);
    }

    public function storemkeputusan(Request $request)
    {
        tabelMKeputusan::create($this->validated($request));

        return redirect('/tabel-mkeputusan')->with('success', 'Matriks keputusan berhasil ditambahkan.');
    }

    public function editmkeputusan(tabelMKeputusan $mKeputusan)
    {
        return view('admin.edits.mKeputusan', [
            'mKeputusan' => $mKeputusan,
            'kriteria' => tabelKriteria::orderBy('id_kriteria')->get(),
            'alternatif' => tabelAlternatif::orderBy('id_alternatif')->get(),
        ]);
    }

    public function updatemkeputusan(Request $request, tabelMKeputusan $mKeputusan)
    {
        $mKeputusan->update($this->validated($request, (int) $mKeputusan->id_matriks));

        return redirect('/tabel-mkeputusan')->with('success', 'Matriks keputusan berhasil diperbarui.');
    }

    public function destroymkeputusan(tabelMKeputusan $mKeputusan)
    {
        $mKeputusan->delete();

        return redirect('/tabel-mkeputusan')->with('success', 'Matriks keputusan berhasil dihapus.');
    }

    /**
     * Simpan grid input massal. Sel kosong dilewati, sel berisi disimpan atau diperbarui.
     */
    public function storemassal(Request $request)
    {
        $request->validate([
            'nilai' => ['nullable', 'array'],
            'nilai.*.*' => ['nullable', 'numeric', 'min:0'],
        ], [
            'nilai.*.*.numeric' => 'Semua nilai harus berupa angka.',
            'nilai.*.*.min' => 'Nilai tidak boleh negatif.',
        ]);

        $idAlternatif = tabelAlternatif::pluck('id_alternatif')->map(fn ($id) => (int) $id)->all();
        $idKriteria = tabelKriteria::pluck('id_kriteria')->map(fn ($id) => (int) $id)->all();
        $tersimpan = 0;

        DB::transaction(function () use ($request, $idAlternatif, $idKriteria, &$tersimpan) {
            foreach ((array) $request->input('nilai', []) as $a => $baris) {
                if (! in_array((int) $a, $idAlternatif, true)) {
                    continue;
                }

                foreach ((array) $baris as $k => $nilai) {
                    if ($nilai === null || $nilai === '' || ! in_array((int) $k, $idKriteria, true)) {
                        continue;
                    }

                    tabelMKeputusan::updateOrCreate(
                        ['id_alternatif' => (int) $a, 'id_kriteria' => (int) $k],
                        ['nilai' => $nilai],
                    );
                    $tersimpan++;
                }
            }
        });

        return redirect('/tabel-mkeputusan')->with('success', "$tersimpan nilai matriks keputusan berhasil disimpan.");
    }
}
