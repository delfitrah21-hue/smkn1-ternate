@extends('admin.layouts.app')
@php($editing = $news->exists)
@section('title', $editing ? 'Edit Berita' : 'Tulis Berita')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Konten website</span><h1>{{ $editing ? 'Edit berita' : 'Tulis berita' }}</h1><p>Lengkapi informasi yang akan ditampilkan di website sekolah.</p></div><a class="btn btn-outline-secondary" href="{{ route('admin.news.index') }}">← Kembali</a></div>
<form class="admin-panel mt-4" method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.news.update', $news) : route('admin.news.store') }}">
    @csrf @if($editing) @method('PUT') @endif
    <div class="row g-3"><div class="col-lg-8">
        <label class="form-label" for="title">Judul berita</label><input class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $news->title) }}" required maxlength="200">@error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <label class="form-label mt-3" for="slug">Alamat berita (slug)</label><input class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $news->slug) }}" placeholder="otomatis dari judul berita" maxlength="220"><div class="form-text">Dibuat otomatis dari judul. Anda tetap bisa mengubahnya.</div>@error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <label class="form-label mt-3" for="excerpt">Ringkasan</label><textarea class="form-control @error('excerpt') is-invalid @enderror" id="excerpt" name="excerpt" rows="3" maxlength="1000" placeholder="Otomatis diambil dari isi berita">{{ old('excerpt', $news->excerpt) }}</textarea><div class="form-text">Jika dibiarkan otomatis, ringkasan diambil dari awal isi berita (maksimal 240 karakter). Anda bisa mengubahnya.</div>@error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <label class="form-label mt-3" for="body">Isi berita</label><textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="13" required>{{ old('body', $news->body) }}</textarea><div class="form-text">Teks ditampilkan sebagai teks biasa; HTML tidak diproses.</div>@error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div><div class="col-lg-4">
        <label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="draft" @selected(old('status', $news->status ?: 'draft') === 'draft')>Draft</option><option value="published" @selected(old('status', $news->status) === 'published')>Terbit</option></select><div class="form-text">Berita berstatus Draft hanya terlihat di admin. Pilih Terbit agar berita muncul di halaman berita dan beranda.</div>
        <label class="form-label mt-3" for="published_at">Tanggal terbit</label><input class="form-control" id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $news->published_at?->format('Y-m-d\TH:i')) }}">
        <label class="form-label mt-3" for="category_id">Kategori</label><select class="form-select" id="category_id" name="category_id"><option value="">Tanpa kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id', $news->category_id) === (string) $category->id)>{{ $category->name }}</option>@endforeach</select>
        <label class="form-label mt-3" for="department_id">Program keahlian</label><select class="form-select" id="department_id" name="department_id"><option value="">Semua program</option>@foreach(\App\Models\Department::query()->where('is_active', true)->orderBy('name')->get() as $department)<option value="{{ $department->id }}" @selected((string) old('department_id', $news->department_id) === (string) $department->id)>{{ $department->name }}</option>@endforeach</select>
        <label class="form-label mt-3" for="cover_image">Gambar sampul</label><input class="form-control @error('cover_image') is-invalid @enderror" id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp">@error('cover_image')<div class="invalid-feedback">{{ $message }}</div>@enderror<div class="form-text">JPG, PNG, atau WebP. Maksimal 4 MB.</div>
        @if ($news->cover_image_path)<img class="img-fluid rounded-3 mt-3" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($news->cover_image_path) }}" alt="Sampul saat ini">@endif
    </div><div class="col-12 d-flex gap-2 mt-4"><button class="btn btn-brand" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan berita' }}</button><a class="btn btn-outline-secondary" href="{{ route('admin.news.index') }}">Batal</a></div></div>
</form>
<script>
(() => {
    const title = document.getElementById('title');
    const slug = document.getElementById('slug');
    const body = document.getElementById('body');
    const excerpt = document.getElementById('excerpt');
    if (!title || !slug || !body || !excerpt) return;

    let slugIsAutomatic = slug.value.trim() === '';
    let excerptIsAutomatic = excerpt.value.trim() === '';

    const makeSlug = (value) => value.toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 220);
    const makeExcerpt = (value) => value.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim().slice(0, 240);

    const updateSlug = () => { if (slugIsAutomatic) slug.value = makeSlug(title.value); };
    const updateExcerpt = () => { if (excerptIsAutomatic) excerpt.value = makeExcerpt(body.value); };

    title.addEventListener('input', updateSlug);
    slug.addEventListener('input', () => {
        slugIsAutomatic = slug.value.trim() === '';
        if (slugIsAutomatic) updateSlug();
    });
    body.addEventListener('input', updateExcerpt);
    excerpt.addEventListener('input', () => {
        excerptIsAutomatic = excerpt.value.trim() === '';
        if (excerptIsAutomatic) updateExcerpt();
    });
    updateSlug();
    updateExcerpt();
})();
</script>
@endsection
