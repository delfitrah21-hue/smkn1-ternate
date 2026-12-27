@extends('website.layouts.app')

@section('title', 'Galeri Kegiatan')

@section('content')
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Momen sekolah</span>
        <h1>Galeri kegiatan</h1>
        <p>Dokumentasi foto dan video kegiatan SMK Negeri 1 Kota Ternate.</p>
    </div>
</section>

<section class="content-section">
    <div class="container">
        <div class="row g-4">
            @forelse ($galleries as $item)
                @php($thumbnailPath = $item->media_type === 'video' ? $item->thumbnail_path : $item->file_path)
                <div class="col-12 col-md-6 col-xl-4">
                    <article class="gallery-detail-card">
                        <a class="gallery-detail-media" href="{{ route('gallery.show', $item) }}" aria-label="Lihat detail {{ $item->media_type === 'video' ? 'video' : 'foto' }}: {{ $item->title }}">
                            @if ($thumbnailPath)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk($item->disk)->url($thumbnailPath) }}" alt="{{ $item->media_type === 'video' ? 'Thumbnail video: ' : 'Foto kegiatan: ' }}{{ $item->title }}" loading="lazy">
                            @else
                                <span class="gallery-placeholder" aria-hidden="true">{{ $item->media_type === 'video' ? '▶' : '✦' }}</span>
                            @endif
                            <span class="gallery-type-badge">{{ $item->media_type === 'video' ? 'Video kegiatan' : 'Foto kegiatan' }}</span>
                            @if ($item->media_type === 'video')<span class="gallery-play-icon" aria-hidden="true">▶</span>@endif
                        </a>

                        <div class="gallery-detail-body">
                            <div class="gallery-detail-meta">
                                <span>{{ $item->media_type === 'video' ? 'Video' : 'Foto' }}</span>
                                <time>{{ $item->event_date?->translatedFormat('d F Y') ?: 'Tanggal belum dicantumkan' }}</time>
                            </div>
                            <h2>{{ $item->title }}</h2>
                            @if ($item->caption)
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->caption), 180) }}</p>
                            @else
                                <p class="gallery-detail-empty">Keterangan belum tersedia.</p>
                            @endif
                            @if ($item->news)
                                <p class="gallery-related-news">Terkait berita: {{ $item->news->title }}</p>
                            @endif
                            <a class="gallery-detail-link" href="{{ route('gallery.show', $item) }}">Lihat detail <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-panel">
                        <span class="empty-symbol">▧</span>
                        <div><h3>Galeri belum berisi dokumentasi</h3><p>Foto dan video kegiatan sekolah akan ditampilkan di sini.</p></div>
                    </div>
                </div>
            @endforelse
        </div>
        {{ $galleries->links() }}
    </div>
</section>
@endsection
