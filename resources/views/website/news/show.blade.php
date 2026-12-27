@extends('website.layouts.app')
@section('title', $news->title)
@section('content')
<section class="page-hero"><div class="container"><nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a class="text-white-50" href="{{ route('news.index') }}">Berita</a></li><li class="breadcrumb-item active text-white" aria-current="page">Artikel</li></ol></nav><span class="eyebrow">{{ $news->category?->name ?: 'Berita sekolah' }} · {{ $news->published_at->translatedFormat('d M Y') }}</span><h1>{{ $news->title }}</h1></div></section>
<section class="content-section"><div class="container"><article class="mx-auto" style="max-width:850px">
    @if ($news->cover_image_path)<div class="media-frame mb-4"><img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($news->cover_image_path) }}" alt="Sampul {{ $news->title }}"></div>@endif
    @if ($news->excerpt)<p class="lead text-secondary">{{ $news->excerpt }}</p>@endif
    <div class="prose">{!! nl2br(e($news->body)) !!}</div>
    <hr class="my-5"><a class="text-link" href="{{ route('news.index') }}">← Kembali ke berita</a>
</article></div></section>
@endsection
