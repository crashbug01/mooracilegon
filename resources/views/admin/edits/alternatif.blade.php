@extends('admin.layouts.app')

@section('title', 'Ubah Alternatif')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary text-center">Ubah Alternatif</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('alternatif.updatealternatif', $alternatif->id_alternatif) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_alternatif">Nama Alternatif (Sekolah)</label>
                        <input type="text" id="nama_alternatif" name="nama_alternatif"
                            value="{{ old('nama_alternatif', $alternatif->nama_alternatif) }}" required maxlength="250"
                            class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="alamat">Alamat</label>
                        <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $alternatif->alamat) }}"
                            required maxlength="250" class="form-control">
                    </div>
                    <div class="col-md-12 mb-3 text-center">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="/tabel-alternatif" class="btn btn-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
