@extends('admin.layouts.app')

@section('title', 'Ubah Matriks Keputusan')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary text-center">Ubah Matriks Keputusan</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('mkeputusan.updatemkeputusan', $mKeputusan->id_matriks) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    @include('admin.forms._matriks-fields', ['terpilih' => $mKeputusan])
                    <div class="col-md-12 mb-3 text-center">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="/tabel-mkeputusan" class="btn btn-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
