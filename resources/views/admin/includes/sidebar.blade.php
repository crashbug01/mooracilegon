<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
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
        Interface
    </div>

    <!-- Ini buat input Alternatif penilaian -->
    <li class="nav-item">
        <a class="nav-link" href="/form-alternatif" data-target="#collapseUtilities" aria-expanded="true"
            aria-controls="collapseUtilities">
            <!-- <i class="fas fa-fw fa-wrench"></i> -->
            <i class="fas fa-fw fa-table"></i>
            <span>Input Alternatif</span>
        </a>
    </li>

    <!-- Ini buat alternatif -->
    <li class="nav-item">
        <a class="nav-link" href="/tabel-alternatif" data-target="#collapseUtilities" aria-expanded="true"
            aria-controls="collapseUtilities">
            <i class="fas fa-fw fa-table"></i>
            <span>Alternatif</span>
        </a>
    </li>

    <!-- Ini buat kriteria -->
    <li class="nav-item">
        <a class="nav-link" href="/tabel-kriteria" data-target="#collapseUtilities" aria-expanded="true"
            aria-controls="collapseUtilities">
            <!-- <i class="fas fa-fw fa-wrench"></i> -->
            <i class="fas fa-fw fa-table"></i>
            <span>Kriteria</span>
        </a>
    </li>

    <!-- Ini buat sub kriteria -->
    <li class="nav-item">
        <a class="nav-link" href="/form-subkriteria" data-target="#collapseUtilities" aria-expanded="true"
            aria-controls="collapseUtilities">
            <!-- <i class="fas fa-fw fa-wrench"></i> -->
            <i class="fas fa-fw fa-table"></i>
            <span>Sub Kriteria</span>
        </a>
    </li>

    <!-- Ini buat hasil analisa MOORA -->
    <li class="nav-item">
        <a class="nav-link" href="/tabel-moora" data-target="#collapseUtilities" aria-expanded="true"
            aria-controls="collapseUtilities">
            <!-- <i class="fas fa-fw fa-wrench"></i> -->
            <i class="fas fa-fw fa-table"></i>
            <span>Analisa MOORA</span>
        </a>
    </li>

    <!-- Ini buat Perangkingan -->
    <li class="nav-item">
        <a class="nav-link" href="/tabel-rangking" data-target="#collapseUtilities" aria-expanded="true"
            aria-controls="collapseUtilities">
            <!-- <i class="fas fa-fw fa-wrench"></i> -->
            <i class="fas fa-fw fa-table"></i>
            <span>Perangkingan</span>
        </a>
    </li>

    <!-- Ini buat Logout -->
    <li class="nav-item">
        <a class="nav-link" href="index.html" data-target="#collapseUtilities" aria-expanded="true"
            aria-controls="collapseUtilities">
            <!-- <i class="fas fa-fw fa-wrench"></i> -->
            <i class="fas fa-fw fa-table"></i>
            <span>Logout</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>