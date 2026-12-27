@extends('website.layouts.app')
@section('title', 'PPDB')
@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">Penerimaan peserta didik baru</span><h1>Informasi PPDB</h1><p>Persyaratan, jadwal, dan prosedur pendaftaran peserta didik baru.</p></div></section>
<section class="content-section"><div class="container">
    @if (!$information)
        <div class="empty-panel"><span class="empty-symbol">✳</span><div><h3>Informasi PPDB belum diterbitkan</h3><p>Jadwal dan persyaratan resmi akan dimuat setelah ada pengumuman dari sekolah.</p></div></div>
    @else
        <div class="row g-4"><div class="col-lg-8"><article class="content-card"><span class="section-kicker">Tahun ajaran {{ $information->academic_year }}</span><h2 class="h3">{{ $information->title }}</h2><div class="prose mt-3">{!! nl2br(e($information->description)) !!}</div>
            @if ($information->requirements)<h3 class="h5 mt-4">Persyaratan</h3><ul class="prose ps-3">@foreach ($information->requirements as $item)<li>{{ is_array($item) ? ($item['title'] ?? json_encode($item, JSON_UNESCAPED_UNICODE)) : $item }}</li>@endforeach</ul>@endif
            @if ($information->procedure)<h3 class="h5 mt-4">Prosedur pendaftaran</h3><ol class="prose ps-3">@foreach ($information->procedure as $item)<li>{{ is_array($item) ? ($item['title'] ?? json_encode($item, JSON_UNESCAPED_UNICODE)) : $item }}</li>@endforeach</ol>@endif
        </article></div><aside class="col-lg-4"><div class="content-card"><span class="section-kicker">Jadwal penting</span><ul class="data-list">@if($information->registration_opens_at)<li><span>Pendaftaran dibuka</span><span>{{ $information->registration_opens_at->translatedFormat('d M Y') }}</span></li>@endif @if($information->registration_closes_at)<li><span>Pendaftaran ditutup</span><span>{{ $information->registration_closes_at->translatedFormat('d M Y') }}</span></li>@endif @if($information->announcement_at)<li><span>Pengumuman</span><span>{{ $information->announcement_at->translatedFormat('d M Y') }}</span></li>@endif</ul>
            @if ($information->registration_url)<a class="btn btn-brand w-100 mt-3" href="{{ $information->registration_url }}" target="_blank" rel="noopener noreferrer">Buka pendaftaran <span>↗</span></a>@endif
        </div></aside></div>
    @endif
</div></section>
@endsection
