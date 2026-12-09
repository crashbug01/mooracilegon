@php
    $bukaForm = request()->is('form-*');
    $bukaTabel = request()->is('tabel-*');
    $aktif = fn (string $pola) => request()->is($pola) ? 'active' : '';
@endphp

<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('assetadmin/asset/Lambang_Kota_Cilegon-removebg-preview.png') }}" width="50rem" alt="">
        </div>
        <div id="titleJudul" class="sidebar-brand-text mx-6">E-Sekolahku</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ $aktif('dashboard') }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Beranda</span></a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Menu</div>

    <li class="nav-item {{ $bukaForm ? 'active' : '' }}">
        <a class="nav-link {{ $bukaForm ? '' : 'collapsed' }}" href="#" data-toggle="collapse"
            data-target="#collapseForm" aria-expanded="{{ $bukaForm ? 'true' : 'false' }}" aria-controls="collapseForm">
            <i class="fas fa-fw fa-folder"></i>
            <span>Form</span>
        </a>
        <div id="collapseForm" class="collapse {{ $bukaForm ? 'show' : '' }}" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Form</h6>
                <a class="collapse-item {{ $aktif('form-alternatif') }}" href="/form-alternatif">Alternatif</a>
                <a class="collapse-item {{ $aktif('form-kriteria') }}" href="/form-kriteria">Kriteria</a>
                <a class="collapse-item {{ $aktif('form-mkeputusan') }}" href="/form-mkeputusan">Matriks Keputusan</a>
                <a class="collapse-item {{ $aktif('form-matriks-massal') }}" href="/form-matriks-massal">Input Matriks Massal</a>
            </div>
        </div>
    </li>

    <li class="nav-item {{ $bukaTabel ? 'active' : '' }}">
        <a class="nav-link {{ $bukaTabel ? '' : 'collapsed' }}" href="#" data-toggle="collapse"
            data-target="#collapseTabel" aria-expanded="{{ $bukaTabel ? 'true' : 'false' }}" aria-controls="collapseTabel">
            <i class="fas fa-fw fa-table"></i>
            <span>Tabel</span>
        </a>
        <div id="collapseTabel" class="collapse {{ $bukaTabel ? 'show' : '' }}" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Tabel</h6>
                <a class="collapse-item {{ $aktif('tabel-alternatif') }}" href="/tabel-alternatif">Alternatif</a>
                <a class="collapse-item {{ $aktif('tabel-kriteria') }}" href="/tabel-kriteria">Kriteria</a>
                <a class="collapse-item {{ $aktif('tabel-mkeputusan') }}" href="/tabel-mkeputusan">Matriks Keputusan</a>
                <a class="collapse-item {{ $aktif('tabel-normalisasi') }}" href="/tabel-normalisasi">Normalisasi</a>
                <a class="collapse-item {{ $aktif('tabel-optimasi') }}" href="/tabel-optimasi">Optimasi</a>
                <a class="collapse-item {{ $aktif('tabel-rangking') }}" href="/tabel-rangking">Perangkingan</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
