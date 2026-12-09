@extends('admin.layouts.app')

@section('title', 'Data Matriks Keputusan')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary text-center">Data Matriks Keputusan</h6>
        </div>
        <div class="card-body">
            <a href="/form-mkeputusan" class="btn btn-primary mb-3">Tambah Matriks Keputusan</a>
            <a href="/form-matriks-massal" class="btn btn-outline-primary mb-3">Input Massal</a>
            <div class="table-responsive">
                <table class="table table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Alternatif</th>
                            <th>Nama Kriteria</th>
                            <th>Sifat</th>
                            <th>Nilai</th>
                            <th class="no-sort">Edit</th>
                            <th class="no-sort">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mKeputusan as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->nama_alternatif }}</td>
                                <td>{{ $row->nama_kriteria }}</td>
                                <td>{{ $row->sifat }}</td>
                                <td>{{ $row->nilai }}</td>
                                <td>
                                    <a href="{{ route('mkeputusan.editmkeputusan', $row->id_matriks) }}"
                                        class="btn btn-warning">EDIT</a>
                                </td>
                                <td>
                                    <form action="{{ route('mkeputusan.destroymkeputusan', $row->id_matriks) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Hapus nilai ini dari matriks keputusan?')">DELETE</button>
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
