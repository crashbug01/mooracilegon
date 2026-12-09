{{-- Dipakai bersama oleh form tambah dan form ubah matriks keputusan. --}}
<div class="col-md-6 mb-3">
    <label for="id_alternatif">Alternatif</label>
    <select id="id_alternatif" name="id_alternatif" class="form-control" required>
        @foreach ($alternatif as $alt)
            <option value="{{ $alt->id_alternatif }}"
                @selected((int) old('id_alternatif', $terpilih->id_alternatif ?? 0) === (int) $alt->id_alternatif)>
                {{ $alt->id_alternatif }} - {{ $alt->nama_alternatif }}
            </option>
        @endforeach
    </select>
</div>
<div class="col-md-6 mb-3">
    <label for="id_kriteria">Kriteria</label>
    <select id="id_kriteria" name="id_kriteria" class="form-control" required>
        @foreach ($kriteria as $kri)
            <option value="{{ $kri->id_kriteria }}"
                @selected((int) old('id_kriteria', $terpilih->id_kriteria ?? 0) === (int) $kri->id_kriteria)>
                {{ $kri->id_kriteria }} - {{ $kri->nama_kriteria }}
            </option>
        @endforeach
    </select>
</div>
<div class="col-md-12 mb-3">
    <label for="nilai">Nilai</label>
    <input type="number" step="0.0001" min="0" id="nilai" name="nilai" value="{{ old('nilai', $terpilih->nilai ?? '') }}"
        required class="form-control">
</div>
