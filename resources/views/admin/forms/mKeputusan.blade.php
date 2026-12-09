@extends('admin.layouts.app')

@section('title', 'Form Matriks Keputusan')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary text-center">Form Matriks Keputusan</h6>
        </div>
        <div class="card-body">
            @if ($alternatif->isEmpty() || $kriteria->isEmpty())
                <div class="alert alert-warning mb-0">
                    Matriks keputusan membutuhkan minimal satu alternatif dan satu kriteria.
                    Tambahkan <a href="/form-alternatif">alternatif</a> dan <a href="/form-kriteria">kriteria</a> terlebih dahulu.
                </div>
            @else
                <form action="{{ route('mkeputusan.storemkeputusan') }}" method="POST">
                    @csrf
                    <div class="row">
                        @include('admin.forms._matriks-fields')
                        <div class="col-md-12 mb-3 text-center">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="/form-matriks-massal" class="btn btn-outline-secondary">Isi banyak nilai sekaligus</a>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
