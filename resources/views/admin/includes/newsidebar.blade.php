<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/">
        <div class="sidebar-brand-icon">
            <!-- <div class="sidebar-brand-icon rotate-n-15"> -->
            <!-- <i class="fas fa-laugh-wink"></i> -->
            <img src="{{ asset('assetadmin/asset/Lambang_Kota_Cilegon-removebg-preview.png') }}" width="50rem" alt="">
        </div>
        <div id="titleJudul" class="sidebar-brand-text mx-6">E-Sekolahku</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="/">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Beranda</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Menu
    </div>

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"
            aria-controls="collapseTwo">
            <i class="fas fa-fw fa-folder"></i>
            <span>Form</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Form</h6>
                <a class="collapse-item" href="/form-alternatif">Alternatif</a>
                <a class="collapse-item" href="/form-kriteria">Kriteria</a>
                <a class="collapse-item" href="/form-mkeputusan">Matriks Keputusan</a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Utilities Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
            aria-expanded="true" aria-controls="collapseUtilities">
            <i class="fas fa-fw fa-table"></i>
            <span>Tabel</span>
        </a>
        <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Tabel</h6>
                <a class="collapse-item" href="/tabel-alternatif">Alternatif</a>
                <a class="collapse-item" href="/tabel-kriteria">Kriteria</a>
                <a class="collapse-item" href="/tabel-mkeputusan">Matriks Keputusan</a>
                <a class="collapse-item" href="/tabel-normalisasi">Normalisasi</a>
                <a class="collapse-item" href="/tabel-optimasi">Optimasi</a>
                <a class="collapse-item" href="/tabel-rangking">Perangkingan</a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    {{-- <li class="nav-item">
        <a class="nav-link" href="index.html" data-target="#collapseUtilities" aria-expanded="true"
            aria-controls="collapseUtilities">
            <!-- <i class="fas fa-fw fa-wrench"></i> -->
            <i class="fas fa-fw fa-cog"></i>
            <span>Logout</span>
        </a>
    </li> --}}
</ul>