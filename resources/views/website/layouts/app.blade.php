<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Website resmi SMK Negeri 1 Kota Ternate — informasi sekolah, program keahlian, berita, akademik, dan PPDB.">
    <title>@yield('title', 'Beranda') | SMK Negeri 1 Kota Ternate</title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}?v=23" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="topline">
    <div class="container d-flex justify-content-between align-items-center py-2">
        <span>Website Resmi SMK Negeri 1 Kota Ternate</span>
        <a href="{{ route('contact.create') }}">Hubungi sekolah <span aria-hidden="true">↗</span></a>
    </div>
</div>
<nav class="navbar navbar-expand-lg site-nav sticky-top" aria-label="Navigasi utama">
    <div class="container">
        <a class="navbar-brand brand-lockup" href="{{ route('home') }}">
            <img class="brand-mark brand-mark-image" src="{{ asset('images/Logo Smkn 1 Ternate.jpg') }}" alt="" aria-hidden="true">
            <span><strong>SMKN 1 Ternate</strong><small>Kota Ternate, Maluku Utara</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('profile', 'organization-chart') ? 'active' : '' }}" href="{{ route('profile') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">Profil</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">Profil sekolah</a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('organization-chart') ? 'active' : '' }}" href="{{ route('organization-chart') }}">Struktur organisasi</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}" href="{{ route('departments.index') }}">Program Keahlian</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}" href="{{ route('news.index') }}">Berita</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}" href="{{ route('gallery.index') }}">Galeri</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('academic.*') ? 'active' : '' }}" href="{{ route('academic.index') }}">Akademik</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('ppdb') ? 'active' : '' }}" href="{{ route('ppdb') }}">PPDB</a></li>
                <li class="nav-item ms-lg-2"><a class="btn btn-brand btn-sm px-3" href="{{ route('contact.create') }}">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<main id="main-content">
    @if (session('success'))
        <div class="container pt-4"><div class="alert alert-success mb-0" role="status">{{ session('success') }}</div></div>
    @endif
    @yield('content')
</main>

<footer class="site-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="brand-lockup text-white mb-3" href="{{ route('home') }}">
                    <img class="brand-mark brand-mark-image footer-logo-transparent" src="{{ asset('images/Logo Smkn 1.png') }}" alt="" aria-hidden="true">
                    <span><strong>SMK Negeri 1 Kota Ternate</strong><small>Belajar, berkarya, dan siap melangkah.</small></span>
                </a>
                <p class="footer-copy">Pusat informasi sekolah, program keahlian, kegiatan akademik, dan layanan bagi masyarakat.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h2 class="footer-title">Jelajahi</h2>
                <a href="{{ route('profile') }}">Profil sekolah</a>
                <a href="{{ route('organization-chart') }}">Struktur organisasi</a>
                <a href="{{ route('departments.index') }}">Program keahlian</a>
                <a href="{{ route('news.index') }}">Berita & pengumuman</a>
                <a href="{{ route('academic.index') }}">Informasi akademik</a>
            </div>
            <div class="col-6 col-lg-4">
                <h2 class="footer-title">Layanan</h2>
                <a href="{{ route('ppdb') }}">Informasi PPDB</a>
                <a href="{{ route('gallery.index') }}">Galeri kegiatan</a>
                <a href="{{ route('contact.create') }}">Kontak sekolah</a>
                @if (!empty($profile->address ?? null))<p class="footer-copy mt-3 mb-0">{{ $profile->address }}</p>@endif
            </div>
        </div>
        <div class="footer-bottom mt-4 pt-3 d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>© {{ date('Y') }} SMK Negeri 1 Kota Ternate</span>
            <span>Website informasi dan layanan sekolah</span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
@stack('scripts')
</body>
</html>
