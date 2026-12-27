@extends('website.layouts.app')
@section('title', 'Program Keahlian')
@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">Belajar sesuai minat</span><h1>Program keahlian</h1><p>Jelajahi bidang pembelajaran, kompetensi, dan peluang karier yang tersedia.</p></div></section>
<section class="content-section"><div class="container"><div class="row g-3">
    @forelse ($departments as $index => $department)
        <div class="col-md-6 col-lg-4"><a class="program-card" href="{{ route('departments.show', $department) }}"><span class="program-index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span><span class="program-arrow">↗</span><h3>{{ $department->name }}</h3><p>{{ $department->short_description ?: \Illuminate\Support\Str::limit(strip_tags($department->description), 120) }}</p><span class="card-link">Pelajari program <span>→</span></span></a></div>
    @empty
        <div class="col-12"><div class="empty-panel"><span class="empty-symbol">✳</span><div><h3>Data program keahlian belum tersedia</h3><p>Informasi resmi akan dimuat setelah data jurusan ditambahkan.</p></div></div></div>
    @endforelse
</div>{{ $departments->links() }}</div></section>
@endsection
