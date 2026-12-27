<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · Admin SMKN 1 Ternate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}?v=2" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body class="admin-body">
<header class="admin-topbar"><div class="container-fluid px-3 px-lg-4 d-flex align-items-center justify-content-between">
    <a class="brand-lockup" href="{{ route('admin.dashboard') }}"><span class="brand-mark">S1</span><span><strong>SMKN 1 Ternate</strong><small>Panel administrator</small></span></a>
    <div class="d-flex align-items-center gap-3"><span class="small text-secondary d-none d-sm-inline">{{ auth()->user()->name }}</span><form action="{{ route('admin.logout') }}" method="POST">@csrf<button class="btn btn-outline-secondary btn-sm" type="submit">Keluar</button></form></div>
</div></header>
<div class="admin-shell">
    <aside class="admin-sidebar"><span class="admin-nav-label">MENU UTAMA</span><a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span>▦</span> Ringkasan</a><a class="admin-nav-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}" href="{{ route('admin.news.index') }}"><span>▤</span> Berita</a><a class="admin-nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}" href="{{ route('admin.departments.index') }}"><span>⌘</span> Program keahlian</a><a class="admin-nav-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}" href="{{ route('admin.teachers.index') }}"><span>♙</span> Guru & tendik</a><a class="admin-nav-link {{ request()->routeIs('admin.organization-positions.*') ? 'active' : '' }}" href="{{ route('admin.organization-positions.index') }}"><span>⌘</span> Struktur organisasi</a><a class="admin-nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}" href="{{ route('admin.announcements.index') }}"><span>⚑</span> Pengumuman</a><a class="admin-nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}" href="{{ route('admin.galleries.index') }}"><span>▧</span> Galeri</a><a class="admin-nav-link {{ request()->routeIs('admin.academic-events.*') ? 'active' : '' }}" href="{{ route('admin.academic-events.index') }}"><span>▦</span> Kalender akademik</a><a class="admin-nav-link {{ request()->routeIs('admin.school-profile.*') ? 'active' : '' }}" href="{{ route('admin.school-profile.edit') }}"><span>⌂</span> Profil sekolah</a><a class="admin-nav-link {{ request()->routeIs('admin.ppdb.*') ? 'active' : '' }}" href="{{ route('admin.ppdb.index') }}"><span>✎</span> PPDB</a><a class="admin-nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}" href="{{ route('admin.contacts.index') }}"><span>✉</span> Pesan masuk</a><a class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}"><span>⚙</span> Pengaturan</a><a class="admin-view-site" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">Lihat website <span>↗</span></a></aside>
    <main class="admin-main">
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="alert alert-danger"><strong>Periksa kembali data berikut:</strong><ul class="mb-0 mt-2">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
