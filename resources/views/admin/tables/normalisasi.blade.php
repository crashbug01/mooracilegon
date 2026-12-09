@extends('admin.layouts.app')

@section('title', 'Normalisasi')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary text-center">Data Normalisasi</h6>
        </div>
        <div class="card-body">
            <p class="text-muted small mb-3">Setiap nilai dibagi akar dari jumlah kuadrat seluruh nilai pada kriteria yang sama.</p>
            <div class="table-responsive">
                <table class="table table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Alternatif</th>
                            <th>Nama Kriteria</th>
                            <th>Nilai</th>
                            <th>Nilai Normalisasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($normalisasi as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->nama_alternatif }}</td>
                                <td>{{ $row->nama_kriteria }}</td>
                                <td>{{ $row->nilai }}</td>
                                <td>{{ $row->nilai_ternormalisasi }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
