@extends('website.layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero-section">
    <div class="container hero-inner">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="eyebrow"><span class="eyebrow-dot"></span> Pendidikan vokasi · Kota Ternate</span>
                <h1>Membangun keterampilan.<br><span>Membuka masa depan.</span></h1>
                <p class="hero-lead">Selamat datang di website resmi SMK Negeri 1 Kota Ternate. Temukan informasi sekolah, program keahlian, kegiatan, dan layanan untuk keluarga besar sekolah.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a class="btn btn-brand btn-lg" href="{{ route('departments.index') }}">Jelajahi program <span aria-hidden="true">→</span></a>
                    <a class="btn btn-outline-light btn-lg" href="{{ route('ppdb') }}">Informasi PPDB</a>
                </div>
                <div class="hero-note mt-4"><span class="note-icon" aria-hidden="true">✦</span> Informasi resmi untuk siswa, orang tua, calon siswa, alumni, dan masyarakat.</div>
            </div>
            <div class="col-lg-6">
                <div class="hero-card">
                    <div class="hero-card-top"><span class="live-dot"></span> SMK NEGERI 1 KOTA TERNATE</div>
                    <div class="hero-illustration hero-photo-frame">
                        <img class="hero-banner-image" src="{{ asset('images/foto sekolah.jpg') }}" alt="Gedung SMK Negeri 1 Kota Ternate" fetchpriority="high">
                    </div>
                    <div class="hero-card-bottom"><span>Belajar dengan tujuan.</span><span class="card-arrow">↗</span></div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-wave" aria-hidden="true"></div>
</section>

<section class="quick-strip" aria-label="Akses cepat">
    <div class="quick-strip-inner">
        <a class="quick-item" href="{{ route('profile') }}">
            <span class="quick-item-heading"><span class="quick-number">01</span><span class="quick-title">Profil sekolah</span></span>
            <span class="quick-item-footer"><span class="quick-description">Kenali sekolah kami</span><span class="quick-arrow" aria-hidden="true">↗</span></span>
        </a>
        <a class="quick-item" href="{{ route('departments.index') }}">
            <span class="quick-item-heading"><span class="quick-number">02</span><span class="quick-title">Program keahlian</span></span>
            <span class="quick-item-footer"><span class="quick-description">Temukan bidang minatmu</span><span class="quick-arrow" aria-hidden="true">↗</span></span>
        </a>
        <a class="quick-item" href="{{ route('news.index') }}">
            <span class="quick-item-heading"><span class="quick-number">03</span><span class="quick-title">Berita sekolah</span></span>
            <span class="quick-item-footer"><span class="quick-description">Kabar dan kegiatan terbaru</span><span class="quick-arrow" aria-hidden="true">↗</span></span>
        </a>
        <a class="quick-item" href="{{ route('ppdb') }}">
            <span class="quick-item-heading"><span class="quick-number">04</span><span class="quick-title">Informasi PPDB</span></span>
            <span class="quick-item-footer"><span class="quick-description">Panduan calon peserta didik</span><span class="quick-arrow" aria-hidden="true">↗</span></span>
        </a>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row align-items-end g-3 section-heading">
            <div class="col-lg-8"><span class="section-kicker">Salam dari sekolah</span><h2>Tempat tumbuhnya <span>kompetensi dan karakter.</span></h2></div>
            <div class="col-lg-4 text-lg-end"><a class="text-link" href="{{ route('profile') }}">Kenali sekolah kami <span>→</span></a></div>
        </div>
        <div class="welcome-panel mt-4">
            <div class="welcome-mark"><img class="welcome-principal-photo" src="{{ asset('images/kepala-sekolah.png') }}" alt="Foto kepala SMK Negeri 1 Kota Ternate" loading="lazy"></div>
            <div><p class="welcome-label">Sambutan kepala sekolah</p>
                @if ($profile?->principal_message)
                    <p class="welcome-text">{{ \Illuminate\Support\Str::limit($profile->principal_message, 340) }}</p>
                    <span class="welcome-name">{{ $profile->principal_name ?: 'Kepala Sekolah' }}</span>
                @else
                    <p class="welcome-text">Informasi sambutan kepala sekolah akan ditampilkan di sini setelah profil sekolah diperbarui oleh administrator.</p>
                    <span class="welcome-name">Kepala SMK Negeri 1 Kota Ternate</span>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="section-pad section-tint">
    <div class="container">
        <div class="section-heading d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3">
            <div><span class="section-kicker">Pilih langkahmu</span><h2>Program <span>keahlian</span></h2><p class="section-intro">Kenali bidang pembelajaran dan kompetensi yang tersedia di sekolah.</p></div>
            <a class="text-link" href="{{ route('departments.index') }}">Semua program <span>→</span></a>
        </div>
        <div class="row g-3 mt-2">
            @forelse ($departments as $index => $department)
                <div class="col-md-6 col-lg-4"><a class="program-card" href="{{ route('departments.show', $department) }}">
                    <span class="program-index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span><span class="program-arrow">↗</span>
                    <h3>{{ $department->name }}</h3><p>{{ $department->short_description ?: \Illuminate\Support\Str::limit(strip_tags($department->description), 110) }}</p><span class="card-link">Lihat program <span>→</span></span>
                </a></div>
            @empty
                <div class="col-12"><div class="empty-panel"><span class="empty-symbol">✳</span><div><h3>Program keahlian segera hadir</h3><p>Informasi program akan ditampilkan setelah data jurusan dimasukkan melalui dashboard sekolah.</p></div></div></div>
            @endforelse
        </div>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="section-heading d-flex justify-content-between align-items-end gap-3"><div><span class="section-kicker">Kabar terbaru</span><h2>Berita <span>sekolah</span></h2></div><a class="text-link d-none d-sm-inline" href="{{ route('news.index') }}">Lihat semua <span>→</span></a></div>
                <div class="news-stack mt-3">
                    @forelse ($news as $item)
                        <a class="news-row" href="{{ route('news.show', $item) }}"><span class="news-date">{{ $item->published_at->translatedFormat('d M Y') }}</span><span class="news-row-title">{{ $item->title }}</span><span class="news-row-arrow">↗</span></a>
                    @empty
                        <div class="empty-panel compact"><div><h3>Belum ada berita terbit</h3><p>Berita dan kegiatan terbaru akan muncul di halaman ini.</p></div></div>
                    @endforelse
                </div>
                <a class="text-link d-sm-none mt-3" href="{{ route('news.index') }}">Lihat semua berita <span>→</span></a>
            </div>
            <div class="col-lg-5">
                <div class="notice-panel">
                    <div class="notice-heading"><div><span class="section-kicker">Perlu diketahui</span><h2>Pengumuman</h2></div><span class="notice-icon" aria-hidden="true">!</span></div>
                    @forelse ($announcements as $announcement)
                        <div class="notice-item"><span class="notice-date">{{ $announcement->published_at?->translatedFormat('d M Y') ?: 'Informasi sekolah' }}</span><h3>{{ $announcement->title }}</h3><p>{{ \Illuminate\Support\Str::limit(strip_tags($announcement->body), 115) }}</p></div>
                    @empty
                        <div class="notice-item"><h3>Pengumuman akan ditampilkan di sini</h3><p>Pantau halaman berita untuk informasi resmi dan terbaru dari sekolah.</p></div>
                    @endforelse
                    <a class="text-link" href="{{ route('news.index') }}">Semua informasi <span>→</span></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad section-tint">
    <div class="container">
        <div class="section-heading d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3"><div><span class="section-kicker">Cerita dalam gambar</span><h2>Galeri <span>kegiatan</span></h2></div><a class="text-link" href="{{ route('gallery.index') }}">Jelajahi galeri <span>→</span></a></div>
        <div class="row g-3 mt-2">
            @forelse ($galleries as $item)
                <div class="col-6 col-lg-3"><a class="gallery-tile" href="{{ route('gallery.show', $item) }}">
                    @if ($item->file_path && $item->media_type === 'image')
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk($item->disk)->url($item->file_path) }}" alt="{{ $item->title }}" loading="lazy">
                    @elseif ($item->media_type === 'video' && $item->thumbnail_path)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk($item->disk)->url($item->thumbnail_path) }}" alt="Thumbnail video: {{ $item->title }}" loading="lazy">
                        <span class="gallery-play-icon" aria-hidden="true">▶</span>
                    @else
                        <span class="gallery-placeholder" aria-hidden="true">{{ $item->media_type === 'video' ? '▶' : '✦' }}</span>
                    @endif
                    <span class="gallery-caption"><small>{{ $item->event_date?->translatedFormat('d M Y') ?: 'Kegiatan sekolah' }}</small><strong>{{ $item->title }}</strong></span>
                </a></div>
            @empty
                <div class="col-12"><div class="empty-panel"><span class="empty-symbol">▧</span><div><h3>Dokumentasi kegiatan akan hadir di sini</h3><p>Galeri foto dan video sekolah dapat dilihat setelah konten ditambahkan oleh administrator.</p></div></div></div>
            @endforelse
        </div>
    </div>
</section>

<section class="cta-section"><div class="container"><div class="cta-panel"><div><span class="section-kicker">Ada yang ingin ditanyakan?</span><h2>Kami siap membantu.</h2><p>Hubungi sekolah untuk informasi lebih lanjut mengenai layanan dan kegiatan.</p></div><a class="btn btn-brand btn-lg" href="{{ route('contact.create') }}">Hubungi sekolah <span>→</span></a></div></div></section>
@endsection
