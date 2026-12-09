@extends('admin.layouts.app')

@section('title', 'Perangkingan')

@push('scripts')
    <script>
        // Urutkan menurut kolom Rangking (kolom ke-4), terkecil di atas.
        window.tableOptions = { order: [[3, 'asc']] };
    </script>
@endpush

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary text-center">Data Preferensi</h6>
        </div>
        <div class="card-body">
            <p class="text-muted small mb-3">
                Nilai preferensi adalah total nilai kriteria benefit dikurangi total nilai kriteria cost.
                Nilai yang sama memperoleh peringkat yang sama.
            </p>
            <div class="table-responsive">
                <table class="table table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Alternatif</th>
                            <th>Nilai Preferensi</th>
                            <th>Rangking</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rangking as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->nama_alternatif }}</td>
                                <td>{{ $row->nilai_preferensi }}</td>
                                <td>
                                    @if ($row->ranking <= 3)
                                        <span class="badge badge-primary p-2">{{ $row->ranking }}</span>
                                    @else
                                        {{ $row->ranking }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
