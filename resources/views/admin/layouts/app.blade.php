<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - E-Sekolahku</title>
    <link rel="icon" href="{{ asset('assetadmin/asset/Lambang_Kota_Cilegon-removebg-preview.png') }}" type="image/png">

    <link href="{{ asset('assetadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('assetadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assetadmin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body id="page-top">
    <div id="wrapper">

        @include('admin.includes.newsidebar')

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                @include('admin.includes.topbar')

                <div class="container-fluid">
                    @include('admin.includes.alerts')
                    @yield('content')
                </div>
            </div>

            @include('admin.includes.footer')
        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Keluar dari aplikasi?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Logout" untuk mengakhiri sesi Anda.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assetadmin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assetadmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetadmin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assetadmin/js/sb-admin-2.min.js') }}"></script>
    <script src="{{ asset('assetadmin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assetadmin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

    @stack('scripts')

    <script>
        $(function () {
            var $tabel = $('#dataTable');
            var tabel = null;

            if ($tabel.length) {
                tabel = $tabel.DataTable($.extend(true, {
                    columnDefs: [{ targets: 'no-sort', orderable: false }],
                    language: {
                        search: 'Cari:',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                        infoEmpty: 'Tidak ada data',
                        infoFiltered: '(disaring dari _MAX_ data)',
                        zeroRecords: 'Data tidak ditemukan',
                        emptyTable: 'Belum ada data',
                        paginate: { first: 'Pertama', last: 'Terakhir', next: 'Berikutnya', previous: 'Sebelumnya' }
                    }
                }, window.tableOptions || {}));
            }

            // Kolom pencarian di topbar menyaring tabel pada halaman yang sedang dibuka.
            $('#topbarSearch').on('submit', function (e) {
                e.preventDefault();
                if (tabel) { tabel.search($('#topbarSearchInput').val()).draw(); }
            });
        });
    </script>
</body>

</html>
