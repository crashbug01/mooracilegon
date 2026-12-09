@extends('admin.layouts.app')

@section('title', 'Data Kriteria')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary text-center">Data Kriteria</h6>
        </div>
        <div class="card-body">
            <a href="/form-kriteria" class="btn btn-primary mb-3">Tambah Kriteria</a>

            @if ($kriteria->isNotEmpty())
                @if ($bobotSeimbang)
                    <span class="badge badge-success ml-2 p-2">Total bobot: {{ $totalBobot }}</span>
                @else
                    <span class="badge badge-warning ml-2 p-2">Total bobot: {{ $totalBobot }} (sebaiknya 1)</span>
                @endif
            @endif

            <div class="table-responsive">
                <table class="table table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID Kriteria</th>
                            <th>Nama Kriteria</th>
                            <th>Bobot</th>
                            <th>Sifat</th>
                            <th class="no-sort">Edit</th>
                            <th class="no-sort">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kriteria as $row)
                            <tr>
                                <td>{{ $row->id_kriteria }}</td>
                                <td>{{ $row->nama_kriteria }}</td>
                                <td>{{ $row->bobot }}</td>
                                <td>{{ $row->sifat }}</td>
                                <td>
                                    <a href="{{ route('kriteria.editkriteria', $row->id_kriteria) }}"
                                        class="btn btn-warning">EDIT</a>
                                </td>
                                <td>
                                    <form action="{{ route('kriteria.destroykriteria', $row->id_kriteria) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Hapus kriteria ini beserta seluruh nilainya di matriks keputusan?')">DELETE</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
