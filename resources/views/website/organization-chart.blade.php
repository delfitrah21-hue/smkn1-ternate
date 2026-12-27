@extends('website.layouts.app')
@section('title', 'Struktur Organisasi')
@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">Tata kelola sekolah</span><h1>Struktur organisasi</h1><p>Susunan pimpinan, bagian, dan unit kerja SMK Negeri 1 Kota Ternate.</p></div></section>
<section class="content-section org-chart-section"><div class="container">
    @if ($positions->isEmpty())
        <div class="empty-panel"><span class="empty-symbol">⌘</span><div><h2 class="h4">Bagan organisasi sedang disiapkan</h2><p class="mb-0">Informasi jabatan, nama, dan foto akan ditampilkan setelah dilengkapi oleh administrator.</p></div></div>
    @else
        <div class="org-chart-intro"><span class="section-kicker">SMK Negeri 1 Kota Ternate</span><p>Nama yang belum dilengkapi ditandai dengan “Nama belum diisi”. Silakan perbarui data dan foto melalui pengelolaan struktur organisasi.</p></div>
        <div class="org-tree">
            @foreach ($positions as $position)
                @include('website.partials.organization-node', ['node' => $position, 'profile' => $profile, 'level' => 0])
            @endforeach
        </div>
    @endif

    <section class="org-program-leaders" aria-labelledby="org-program-leaders-heading">
        <h2 class="org-chart-row-heading org-program-leaders-title" id="org-program-leaders-heading">Ketua Program Keahlian</h2>
        @if ($programLeaders->isNotEmpty())
            <div class="org-program-leaders-grid">
                @foreach ($programLeaders as $teacher)
                    <article class="org-program-leader-card org-person-card">
                        @if ($teacher->photo_path)
                            <img class="org-program-leader-photo" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($teacher->photo_path) }}" alt="Foto {{ $teacher->name }}" loading="lazy">
                        @else
                            <span class="org-program-leader-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($teacher->name, 0, 1)) }}</span>
                        @endif
                        <div class="org-person-copy">
                            <span class="org-person-title">Ketua Program Keahlian</span>
                            <h3>{{ trim($teacher->title_prefix.' '.$teacher->name.' '.$teacher->title_suffix) }}</h3>
                            <p class="org-program-leader-department">{{ $teacher->department?->name ?? 'Program keahlian belum ditentukan' }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="org-program-leaders-empty"><span aria-hidden="true">♙</span><p>Informasi ketua program keahlian akan ditampilkan di sini setelah ditambahkan oleh administrator.</p></div>
        @endif
    </section>
</div></section>
@endsection
