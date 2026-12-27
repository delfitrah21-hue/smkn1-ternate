@extends('website.layouts.app')
@section('title', 'Profil Sekolah')
@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">Tentang sekolah</span><h1>Profil sekolah</h1><p>Informasi tentang identitas, perjalanan, visi, misi, dan warga SMK Negeri 1 Kota Ternate.</p></div></section>
<section class="content-section"><div class="container">
    @if (!$profile)
        <div class="empty-panel"><span class="empty-symbol">✳</span><div><h3>Profil sekolah sedang disiapkan</h3><p>Data profil resmi akan ditampilkan setelah dilengkapi oleh administrator.</p></div></div>
    @else
        <div class="row g-4">
            <div class="col-lg-7"><div class="content-card h-100"><span class="section-kicker">Sekilas sekolah</span><h2 class="h3">{{ $profile->name }}</h2><div class="prose mt-3">{!! nl2br(e($profile->history ?: 'Riwayat sekolah belum ditambahkan.')) !!}</div></div></div>
            <div class="col-lg-5"><div class="content-card h-100"><span class="section-kicker">Identitas</span><ul class="data-list mt-2">
                <li><span>NPSN</span><span>{{ $profile->npsn ?: '—' }}</span></li><li><span>NSS</span><span>{{ $profile->nss ?: '—' }}</span></li><li><span>Akreditasi</span><span>{{ $profile->accreditation ?: '—' }}</span></li><li><span>Alamat</span><span>{{ $profile->address ?: '—' }}</span></li><li><span>Telepon</span><span>{{ $profile->phone ?: '—' }}</span></li><li><span>Email</span><span>{{ $profile->email ?: '—' }}</span></li>
            </ul></div></div>
            <div class="col-md-6"><div class="content-card h-100"><span class="section-kicker">Arah sekolah</span><h2 class="h4">Visi</h2><p>{{ $profile->vision ?: 'Visi sekolah belum ditambahkan.' }}</p><h3 class="h5 mt-4">Misi</h3>
                @if ($profile->mission)<ol class="prose ps-3">@foreach ($profile->mission as $mission)<li class="mb-2">{{ $mission }}</li>@endforeach</ol>@else<p>Misi sekolah belum ditambahkan.</p>@endif
            </div></div>
            <div class="col-md-6"><div class="content-card h-100"><span class="section-kicker">Lingkungan belajar</span><h2 class="h4">Fasilitas</h2>
                @if ($profile->facilities)<ul class="prose ps-3">@foreach ($profile->facilities as $facility)<li class="mb-2">{{ $facility }}</li>@endforeach</ul>@else<p>Informasi fasilitas belum ditambahkan.</p>@endif
            </div></div>
            <div class="col-md-6"><a class="content-card h-100 org-chart-promo" href="{{ route('organization-chart') }}"><span class="section-kicker">Tata kelola sekolah</span><h2 class="h4">Struktur organisasi</h2><p>Lihat bagan organisasi sekolah beserta foto dan keterangan setiap bagian.</p><span class="org-chart-promo-link">Lihat bagan <span aria-hidden="true">↗</span></span></a></div>
            <div class="col-12"><div class="content-card"><span class="section-kicker">Tenaga pendidik</span><h2 class="h4">Guru dan tenaga kependidikan</h2>
                @if ($teachers->isNotEmpty())
                    <div class="row g-3 mt-1">
                        @foreach ($teachers as $teacher)
                            <div class="col-sm-6 col-lg-3">
                                <a class="teacher-profile-card" href="{{ route('teachers.show', $teacher) }}">
                                    @if ($teacher->photo_path)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($teacher->photo_path) }}" alt="Foto {{ $teacher->name }}" loading="lazy">
                                    @else
                                        <span class="teacher-profile-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($teacher->name, 0, 1)) }}</span>
                                    @endif
                                    <span class="teacher-profile-copy"><strong>{{ trim($teacher->title_prefix.' '.$teacher->name.' '.$teacher->title_suffix) }}</strong><small>{{ $teacher->position }}</small></span>
                                    <span class="teacher-profile-arrow" aria-hidden="true">↗</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mb-0">Data tenaga pendidik akan ditampilkan setelah diperbarui oleh administrator.</p>
                @endif
            </div></div>
        </div>
    @endif
</div></section>
@endsection
