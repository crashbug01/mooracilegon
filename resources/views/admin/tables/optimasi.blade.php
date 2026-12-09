@extends('admin.layouts.app')

@section('title', 'Optimasi')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary text-center">Data Optimasi</h6>
        </div>
        <div class="card-body">
            <p class="text-muted small mb-3">Nilai normalisasi dikalikan bobot kriteria.</p>
            <div class="table-responsive">
                <table class="table table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Alternatif</th>
                            <th>Nama Kriteria</th>
                            <th>Bobot</th>
                            <th>Nilai Teroptimasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($optimasi as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->nama_alternatif }}</td>
                                <td>{{ $row->nama_kriteria }}</td>
                                <td>{{ $row->bobot }}</td>
                                <td>{{ $row->nilai_teroptimasi }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
