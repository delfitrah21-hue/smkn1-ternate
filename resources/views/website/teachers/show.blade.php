@extends('website.layouts.app')

@php($fullName = trim($teacher->title_prefix.' '.$teacher->name.' '.$teacher->title_suffix))
@section('title', $fullName)

@section('content')
<section class="page-hero teacher-detail-hero">
    <div class="container">
        <span class="eyebrow">Tenaga pendidik</span>
        <h1>Profil guru</h1>
        <p>Kenali tenaga pendidik SMK Negeri 1 Kota Ternate.</p>
    </div>
</section>

<section class="teacher-detail-section">
    <div class="container">
        <a class="teacher-back-link" href="{{ route('profile') }}">← Kembali ke profil sekolah</a>

        <article class="teacher-detail-panel">
            <div class="teacher-detail-photo-wrap">
                @if ($teacher->photo_path)
                    <img class="teacher-detail-photo" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($teacher->photo_path) }}" alt="Foto {{ $fullName }}">
                @else
                    <div class="teacher-detail-photo-placeholder" aria-label="Foto belum tersedia">
                        <span>{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($teacher->name, 0, 1)) }}</span>
                    </div>
                @endif
            </div>

            <div class="teacher-detail-content">
                <span class="teacher-detail-kicker">{{ $teacher->position }}</span>
                <h1>{{ $fullName }}</h1>
                <p class="teacher-detail-school">SMK Negeri 1 Kota Ternate</p>

                <dl class="teacher-detail-facts">
                    <div><dt>Jabatan</dt><dd>{{ $teacher->position }}</dd></div>
                    @if ($teacher->department)
                        <div><dt>Program keahlian</dt><dd>{{ $teacher->department->name }}</dd></div>
                    @endif
                    @if ($teacher->employment_type)
                        <div><dt>Status kepegawaian</dt><dd>{{ $teacher->employment_type }}</dd></div>
                    @endif
                </dl>

                <section class="teacher-detail-bio">
                    <h2>Tentang {{ $teacher->name }}</h2>
                    @if ($teacher->bio)
                        <p>{{ $teacher->bio }}</p>
                    @else
                        <p class="teacher-detail-empty">Informasi profil guru belum ditambahkan.</p>
                    @endif
                </section>
            </div>
        </article>
    </div>
</section>
@endsection
