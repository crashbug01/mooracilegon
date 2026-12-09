@extends('admin.layouts.app')

@section('title', 'Data Alternatif')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary text-center">Data Alternatif</h6>
        </div>
        <div class="card-body">
            <a href="/form-alternatif" class="btn btn-primary mb-3">Tambah Alternatif</a>
            <div class="table-responsive">
                <table class="table table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID Alternatif</th>
                            <th>Nama Alternatif</th>
                            <th>Alamat</th>
                            <th class="no-sort">Edit</th>
                            <th class="no-sort">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alternatif as $row)
                            <tr>
                                <td>{{ $row->id_alternatif }}</td>
                                <td>{{ $row->nama_alternatif }}</td>
                                <td>{{ $row->alamat }}</td>
                                <td>
                                    <a href="{{ route('alternatif.editalternatif', $row->id_alternatif) }}"
                                        class="btn btn-warning">EDIT</a>
                                </td>
                                <td>
                                    <form action="{{ route('alternatif.destroyalternatif', $row->id_alternatif) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Hapus sekolah ini beserta seluruh nilainya di matriks keputusan?')">DELETE</button>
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
