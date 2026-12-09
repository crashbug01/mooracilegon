@extends('admin.layouts.app')

@section('title', 'Ubah Kriteria')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary text-center">Ubah Kriteria</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('kriteria.updatekriteria', $kriteria->id_kriteria) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_kriteria">Nama Kriteria</label>
                        <input type="text" id="nama_kriteria" name="nama_kriteria"
                            value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}" required maxlength="50"
                            class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="bobot">Bobot (0 sampai 1)</label>
                        <input type="number" step="0.0001" min="0" max="1" id="bobot" name="bobot"
                            value="{{ old('bobot', $kriteria->bobot) }}" required class="form-control">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="sifat">Sifat</label>
                        @php $sifat = old('sifat', $kriteria->sifat); @endphp
                        <select id="sifat" name="sifat" class="form-control">
                            <option value="benefit" @selected($sifat === 'benefit')>benefit (nilai besar lebih baik)</option>
                            <option value="cost" @selected($sifat === 'cost')>cost (nilai besar lebih buruk)</option>
                        </select>
                    </div>
                    <div class="col-md-12 mb-3 text-center">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="/tabel-kriteria" class="btn btn-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
