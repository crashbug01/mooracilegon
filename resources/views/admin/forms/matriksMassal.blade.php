@extends('admin.layouts.app')

@section('title', 'Input Matriks Massal')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary text-center">Input Matriks Keputusan Massal</h6>
        </div>
        <div class="card-body">
            @if ($alternatif->isEmpty() || $kriteria->isEmpty())
                <div class="alert alert-warning mb-0">
                    Tambahkan <a href="/form-alternatif">alternatif</a> dan <a href="/form-kriteria">kriteria</a>
                    terlebih dahulu sebelum mengisi matriks.
                </div>
            @else
                <p class="text-muted">
                    Isi nilai setiap sekolah pada setiap kriteria dalam satu halaman. Sel yang sudah punya nilai
                    ditampilkan apa adanya dan akan diperbarui. Sel yang dibiarkan kosong tidak diubah.
                </p>
                <form action="{{ route('mkeputusan.storemassal') }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-bordered text-center">
                            <thead>
                                <tr>
                                    <th class="text-left">Alternatif</th>
                                    @foreach ($kriteria as $kri)
                                        <th>
                                            {{ $kri->nama_kriteria }}
                                            <br>
                                            <span class="badge {{ $kri->sifat === 'cost' ? 'badge-danger' : 'badge-success' }}">{{ $kri->sifat }}</span>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($alternatif as $alt)
                                    <tr>
                                        <td class="text-left">{{ $alt->nama_alternatif }}</td>
                                        @foreach ($kriteria as $kri)
                                            <td>
                                                <input type="number" step="0.0001" min="0" class="form-control form-control-sm"
                                                    style="min-width: 5.5rem"
                                                    name="nilai[{{ $alt->id_alternatif }}][{{ $kri->id_kriteria }}]"
                                                    value="{{ old('nilai.'.$alt->id_alternatif.'.'.$kri->id_kriteria, $nilai[$alt->id_alternatif][$kri->id_kriteria] ?? '') }}">
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Simpan Semua</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
