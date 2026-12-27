@extends('website.layouts.app')
@section('title', 'Berita dan Pengumuman')
@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">Kabar sekolah</span><h1>Berita & pengumuman</h1><p>Ikuti informasi, kegiatan, prestasi, dan pengumuman terbaru dari sekolah.</p></div></section>
<section class="content-section"><div class="container"><div class="row g-5"><div class="col-lg-8">
    @forelse ($news as $item)
        <article class="content-card mb-3"><div class="d-flex justify-content-between gap-3"><span class="section-kicker">{{ $item->category?->name ?: 'Berita sekolah' }}</span><time class="small text-secondary">{{ $item->published_at->translatedFormat('d M Y') }}</time></div><h2 class="h4 mt-2"><a href="{{ route('news.show', $item) }}">{{ $item->title }}</a></h2><p>{{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->body), 200) }}</p><a class="text-link" href="{{ route('news.show', $item) }}">Baca selengkapnya <span>→</span></a></article>
    @empty
        <div class="empty-panel"><span class="empty-symbol">✳</span><div><h3>Belum ada berita terbit</h3><p>Berita sekolah akan muncul di halaman ini setelah diterbitkan.</p></div></div>
    @endforelse
    {{ $news->links() }}
</div><aside class="col-lg-4"><div class="notice-panel"><div class="notice-heading"><h2>Pengumuman</h2><span class="notice-icon">!</span></div>
    @forelse ($announcements as $announcement)<div class="notice-item"><span class="notice-date">{{ $announcement->published_at?->translatedFormat('d M Y') ?: 'Pengumuman' }}</span><h3>{{ $announcement->title }}</h3><p>{{ \Illuminate\Support\Str::limit(strip_tags($announcement->body), 150) }}</p></div>@empty<div class="notice-item"><p>Belum ada pengumuman aktif.</p></div>@endforelse
</div></aside></div></div></section>
@endsection
