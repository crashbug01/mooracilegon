@php
    $aktif = $active ?? '';
    $gaya = fn (string $nama) => 'font-weight: 500;'.($aktif === $nama ? ' color: rgba(65, 188, 197, 1)' : '');
@endphp
<section id="navbar">
    <nav class="navbar navbar-expand-lg navbar-light" style="margin-top: 0">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="navbar-imgWrapper" class="col">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img id="logo-dindikbud" src="{{ asset('assetadmin/asset/logo_dindikbud-removebg-preview.png') }}"
                        alt="Logo" class="d-inline-block align-text-top" />
                </a>
            </div>
            <ul class="nav justify-content-end navbar-nav collapse navbar-collapse" id="navbarTogglerDemo02">
                <li id="navbar-menusWrapper-beranda" class="nav-item">
                    <a class="nav-link active" href="{{ route('home') }}" style="{{ $gaya('home') }}">BERANDA</a>
                </li>
                <li id="navbar-menusWrapper-informasi" class="nav-item">
                    <a class="nav-link active" href="{{ route('information') }}" style="{{ $gaya('information') }}">INFORMASI</a>
                </li>
                <li id="navbar-menusWrapper-kontakKami" class="nav-item">
                    <a class="nav-link active" href="{{ route('contact') }}" style="{{ $gaya('contact') }}">KONTAK KAMI</a>
                </li>
                @auth
                    <li id="navbar-menusWrapper-dashboard" class="nav-item">
                        <a class="nav-link active" href="{{ route('dashboard') }}" style="{{ $gaya('dashboard') }}">DASHBOARD</a>
                    </li>
                @else
                    <li id="navbar-menusWrapper-masuk" class="nav-item">
                        <a class="nav-link active" href="{{ route('login') }}" style="{{ $gaya('login') }}">MASUK</a>
                    </li>
                    @if (config('esekolahku.registration'))
                        <li id="navbar-menusWrapper-daftar" class="nav-item">
                            <a class="nav-link active" href="{{ route('signup') }}" style="{{ $gaya('signup') }}">DAFTAR</a>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </nav>
    <hr style="height: 5px; background-color: #ff4000; opacity: 0.75; margin-top: 0; margin-bottom: 0" />
</section>
