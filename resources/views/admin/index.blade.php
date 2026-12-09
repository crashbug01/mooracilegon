@extends('admin.layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Ringkasan</h1>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Jumlah Sekolah</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAlternatif }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Jumlah Kriteria</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalKriteria }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card {{ $bobotSeimbang ? 'border-left-success' : 'border-left-warning' }} shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold {{ $bobotSeimbang ? 'text-success' : 'text-warning' }} text-uppercase mb-1">Total Bobot</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalBobot }}</div>
                    @unless ($bobotSeimbang)
                        <div class="small text-muted mt-1">Sebaiknya bernilai 1</div>
                    @endunless
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card {{ $kosong->isEmpty() && $totalSel > 0 ? 'border-left-success' : 'border-left-warning' }} shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold {{ $kosong->isEmpty() && $totalSel > 0 ? 'text-success' : 'text-warning' }} text-uppercase mb-1">Kelengkapan Matriks</div>
                    <div class="row no-gutters align-items-center">
                        <div class="col-auto"><div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ $persenTerisi }}%</div></div>
                        <div class="col">
                            <div class="progress progress-sm mr-2">
                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $persenTerisi }}%"
                                    aria-valuenow="{{ $persenTerisi }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                    <div class="small text-muted mt-1">{{ $terisi }} dari {{ $totalSel }} sel terisi</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Peringatan data belum lengkap --}}
    @if ($totalAlternatif === 0 || $totalKriteria === 0)
        <div class="alert alert-info">
            Mulai dengan menambahkan <a href="/form-kriteria">kriteria</a> dan <a href="/form-alternatif">alternatif</a>,
            lalu isi nilainya melalui <a href="/form-matriks-massal">input matriks massal</a>.
        </div>
    @elseif ($kosong->isNotEmpty())
        <div class="alert alert-warning">
            <strong>Matriks keputusan belum lengkap.</strong>
            Sekolah yang nilainya kurang akan mendapat peringkat yang tidak sebanding.
            <a href="/form-matriks-massal" class="alert-link">Lengkapi sekarang</a>.
            <ul class="mb-0 mt-2 small">
                @foreach ($kosong->take(8) as $sel)
                    <li>{{ $sel->nama_alternatif }}: belum ada nilai untuk {{ $sel->nama_kriteria }}</li>
                @endforeach
                @if ($kosong->count() > 8)
                    <li>dan {{ $kosong->count() - 8 }} sel lainnya.</li>
                @endif
            </ul>
        </div>
    @endif

    {{-- Peringkat --}}
    <div class="row">
        <div class="col-xl-7 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Nilai Preferensi (10 Teratas)</h6>
                </div>
                <div class="card-body">
                    @if ($chartLabels->isEmpty())
                        <p class="text-muted mb-0">Grafik muncul setelah matriks keputusan terisi.</p>
                    @else
                        <div style="position: relative; height: 320px;">
                            <canvas id="grafikPeringkat"></canvas>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-5 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Prioritas Teratas</h6>
                    <a href="/tabel-rangking" class="small">Lihat semua</a>
                </div>
                <div class="card-body">
                    @forelse ($rangking->take(5) as $row)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <span class="badge badge-primary mr-2">{{ $row->ranking }}</span>
                                {{ $row->nama_alternatif }}
                            </div>
                            <span class="text-gray-600 small">{{ $row->nilai_preferensi }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada hasil perangkingan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if ($chartLabels->isNotEmpty())
        <script src="{{ asset('assetadmin/vendor/chart.js/Chart.min.js') }}"></script>
        <script>
            new Chart(document.getElementById('grafikPeringkat'), {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Nilai preferensi',
                        data: @json($chartValues),
                        backgroundColor: '#4e73df',
                        hoverBackgroundColor: '#2e59d9'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    scales: {
                        xAxes: [{ ticks: { maxRotation: 60, minRotation: 30 } }],
                        yAxes: [{ ticks: { beginAtZero: false } }]
                    }
                }
            });
        </script>
    @endif
@endpush
