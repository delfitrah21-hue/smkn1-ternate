@extends('website.layouts.app')

@section('title', 'Kalender Akademik')

@section('content')
<section class="page-hero academic-hero">
    <div class="container">
        <span class="eyebrow">Informasi pembelajaran</span>
        <h1>Kalender akademik</h1>
        <p>Temukan jadwal kegiatan belajar dan agenda resmi SMK Negeri 1 Kota Ternate.</p>
    </div>
</section>

<section class="academic-section">
    <div class="container">
        <div class="academic-section-heading">
            <div>
                <span class="section-kicker">Rencana kegiatan sekolah</span>
                <h2>Agenda akademik</h2>
                <p>Jadwal yang ditampilkan di sini mengikuti informasi yang telah diterbitkan oleh sekolah.</p>
            </div>
            <div class="academic-count"><strong>{{ $events->total() }}</strong><span>agenda tersedia</span></div>
        </div>

        @forelse ($events as $event)
            <article class="academic-event-card">
                <div class="academic-date-block">
                    <span>{{ $event->starts_at->translatedFormat('M') }}</span>
                    <strong>{{ $event->starts_at->translatedFormat('d') }}</strong>
                    <small>{{ $event->starts_at->translatedFormat('Y') }}</small>
                </div>
                <div class="academic-event-content">
                    <div class="academic-event-tags">
                        <span class="academic-category">{{ $event->category ?: 'Agenda akademik' }}</span>
                        <span class="academic-year-tag">Tahun ajaran {{ $event->academic_year }}</span>
                    </div>
                    <h3>{{ $event->title }}</h3>
                    @if ($event->description)
                        <p class="academic-event-description">{{ $event->description }}</p>
                    @else
                        <p class="academic-event-description academic-muted">Keterangan kegiatan belum ditambahkan.</p>
                    @endif
                    <div class="academic-event-meta">
                        <span><span aria-hidden="true">◷</span> {{ $event->starts_at->translatedFormat('d F Y, H:i') }}@if($event->ends_at) – {{ $event->ends_at->isSameDay($event->starts_at) ? $event->ends_at->translatedFormat('H:i') : $event->ends_at->translatedFormat('d F Y, H:i') }}@endif</span>
                        <span><span aria-hidden="true">⌖</span> {{ $event->location ?: 'Lokasi belum ditentukan' }}</span>
                    </div>
                </div>
            </article>
        @empty
            <div class="academic-empty-state">
                <span class="academic-empty-icon" aria-hidden="true">▦</span>
                <div>
                    <span class="section-kicker">Kalender sekolah</span>
                    <h3>Belum ada agenda yang diterbitkan</h3>
                    <p>Jadwal kegiatan akademik akan ditampilkan di halaman ini setelah sekolah mengonfirmasi tanggal dan informasinya.</p>
                </div>
            </div>
        @endforelse

        <div class="academic-pagination">{{ $events->links() }}</div>
    </div>
</section>
@endsection
