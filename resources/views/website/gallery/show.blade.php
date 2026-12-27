@extends('website.layouts.app')

@section('title', $gallery->title.' · Galeri')

@section('content')
<section class="gallery-detail-page">
    <div class="container">
        <nav class="gallery-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a><span aria-hidden="true">/</span>
            <a href="{{ route('gallery.index') }}">Galeri</a><span aria-hidden="true">/</span>
            <span aria-current="page">Detail</span>
        </nav>

        <a class="gallery-back-link" href="{{ route('gallery.index') }}">← Kembali ke galeri</a>

        <div class="gallery-detail-layout">
            <div class="gallery-detail-viewer">
                @if ($gallery->media_type === 'image' && $gallery->file_path)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk($gallery->disk)->url($gallery->file_path) }}" alt="{{ $gallery->title }}" class="gallery-full-image">
                @elseif ($gallery->media_type === 'video' && $gallery->file_path)
                    <video class="gallery-video-player" controls preload="metadata" playsinline>
                        <source src="{{ \Illuminate\Support\Facades\Storage::disk($gallery->disk)->url($gallery->file_path) }}">
                        Browser Anda belum mendukung pemutar video.
                    </video>
                @elseif ($gallery->media_type === 'video' && $gallery->thumbnail_path)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk($gallery->disk)->url($gallery->thumbnail_path) }}" alt="Thumbnail video: {{ $gallery->title }}" class="gallery-full-image">
                @else
                    <div class="gallery-detail-placeholder"><span>{{ $gallery->media_type === 'video' ? '▶' : '✦' }}</span><p>{{ $gallery->media_type === 'video' ? 'Video tersedia melalui tautan.' : 'Foto belum tersedia.' }}</p></div>
                @endif
            </div>

            <aside class="gallery-detail-info">
                <span class="gallery-detail-type">{{ $gallery->media_type === 'video' ? 'Video kegiatan' : 'Foto kegiatan' }}</span>
                <h1>{{ $gallery->title }}</h1>

                <dl class="gallery-detail-facts">
                    <div><dt>Tanggal kegiatan</dt><dd>{{ $gallery->event_date?->translatedFormat('d F Y') ?: 'Belum dicantumkan' }}</dd></div>
                    <div><dt>Jenis dokumentasi</dt><dd>{{ $gallery->media_type === 'video' ? 'Video' : 'Foto' }}</dd></div>
                </dl>

                <section class="gallery-description">
                    <h2>Deskripsi {{ $gallery->media_type === 'video' ? 'kegiatan' : 'foto' }}</h2>
                    @if ($gallery->caption)
                        <p>{{ $gallery->caption }}</p>
                    @else
                        <p class="gallery-description-empty">Deskripsi belum tersedia. Informasi akan ditampilkan setelah admin menambahkan keterangan pada galeri.</p>
                    @endif
                </section>

                @if ($gallery->news)
                    <div class="gallery-related-card">
                        <span>Terkait berita</span>
                        <strong>{{ $gallery->news->title }}</strong>
                    </div>
                @endif

                @if ($gallery->media_type === 'video' && $gallery->video_url)
                    <a class="btn btn-brand gallery-external-video" href="{{ $gallery->video_url }}" target="_blank" rel="noopener noreferrer">Buka video <span aria-hidden="true">↗</span></a>
                @endif
            </aside>
        </div>
    </div>
</section>
@endsection
