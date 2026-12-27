@extends('admin.layouts.app')
@php($editing = $gallery->exists)
@section('title', $editing ? 'Edit Media' : 'Tambah Media')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Dokumentasi sekolah</span><h1>{{ $editing ? 'Edit media' : 'Tambah media galeri' }}</h1><p>Unggah foto atau video, atau tautkan video dari sumber tepercaya.</p></div><a class="btn btn-outline-secondary" href="{{ route('admin.galleries.index') }}">← Kembali</a></div>
<form class="admin-panel mt-4" method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}">@csrf @if($editing) @method('PUT') @endif
<div class="row g-3"><div class="col-md-8"><label class="form-label" for="title">Judul</label><input class="form-control" id="title" name="title" value="{{ old('title', $gallery->title) }}" required maxlength="180"><label class="form-label mt-3" for="caption">Keterangan</label><textarea class="form-control" id="caption" name="caption" rows="4">{{ old('caption', $gallery->caption) }}</textarea><div class="form-text">Keterangan ini akan tampil di halaman galeri pengunjung.</div><label class="form-label mt-3" for="news_id">Tautkan ke berita (opsional)</label><select class="form-select" id="news_id" name="news_id"><option value="">Tidak terkait berita</option>@foreach($newsItems as $news)<option value="{{ $news->id }}" @selected((string) old('news_id', $gallery->news_id) === (string) $news->id)>{{ $news->title }}</option>@endforeach</select></div>
<div class="col-md-4">
    <label class="form-label" for="media_type">Jenis media</label>
    <select class="form-select" id="media_type" name="media_type"><option value="image" @selected(old('media_type', $gallery->media_type ?: 'image') === 'image')>Foto</option><option value="video" @selected(old('media_type', $gallery->media_type) === 'video')>Video</option></select>
    <label class="form-label mt-3" id="media-file-label" for="media_file">File foto</label>
    <input class="form-control" id="media_file" name="media_file" type="file" accept="image/jpeg,image/png,image/webp">
    <div class="form-text" id="media-file-help">JPG/PNG/WebP, maksimal 100 MB.</div>
    <div id="video-url-group"><label class="form-label mt-3" for="video_url">URL video (opsional jika memakai file)</label><input class="form-control" id="video_url" name="video_url" type="url" value="{{ old('video_url', $gallery->video_url) }}" placeholder="https://…"><div class="form-text">Untuk video, unggah berkas atau isi URL video.</div></div>
    <div id="video-thumbnail-group" @if(old('media_type', $gallery->media_type ?: 'image') !== 'video') hidden @endif>
        <label class="form-label mt-3" for="thumbnail_file">Thumbnail video</label>
        <input class="form-control @error('thumbnail_file') is-invalid @enderror" id="thumbnail_file" name="thumbnail_file" type="file" accept="image/jpeg,image/png,image/webp">
        <div class="form-text">JPG, PNG, atau WebP. Maksimal 4 MB. Opsional.</div>
        @error('thumbnail_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($gallery->thumbnail_path)<img class="img-fluid rounded-3 mt-2" style="max-height:130px" src="{{ \Illuminate\Support\Facades\Storage::disk($gallery->disk)->url($gallery->thumbnail_path) }}" alt="Thumbnail saat ini">@endif
    </div>
    <label class="form-label mt-3" for="event_date">Tanggal kegiatan</label><input class="form-control" id="event_date" name="event_date" type="date" value="{{ old('event_date', $gallery->event_date?->format('Y-m-d')) }}">
    <label class="form-label mt-3" for="sort_order">Urutan tampil</label><input class="form-control" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $gallery->sort_order ?? 0) }}" required>
    <div class="form-check mt-3"><input class="form-check-input" id="is_published" name="is_published" value="1" type="checkbox" @checked(old('is_published', $gallery->is_published ?? false))><label class="form-check-label" for="is_published">Tampilkan ke publik</label></div>
</div>
<div class="col-12"><button class="btn btn-brand">{{ $editing ? 'Simpan perubahan' : 'Simpan media' }}</button> <a class="btn btn-outline-secondary" href="{{ route('admin.galleries.index') }}">Batal</a></div></div></form>
<script>
(() => {
    const type = document.getElementById('media_type');
    const file = document.getElementById('media_file');
    const label = document.getElementById('media-file-label');
    const help = document.getElementById('media-file-help');
    const urlGroup = document.getElementById('video-url-group');
    const thumbnailGroup = document.getElementById('video-thumbnail-group');
    if (!type || !file || !label || !help || !urlGroup || !thumbnailGroup) return;

    const updateMediaFields = () => {
        const isVideo = type.value === 'video';
        label.textContent = isVideo ? 'File video (opsional jika memakai URL)' : 'File foto';
        file.accept = isVideo ? 'video/mp4,video/webm,video/ogg,video/quicktime' : 'image/jpeg,image/png,image/webp';
        help.textContent = isVideo
            ? 'MP4, WebM, OGG, atau MOV. Maksimal 100 MB.'
            : 'JPG/PNG/WebP, maksimal 100 MB.';
        urlGroup.hidden = !isVideo;
        thumbnailGroup.hidden = !isVideo;
    };

    type.addEventListener('change', updateMediaFields);
    updateMediaFields();
})();
</script>
@endsection
