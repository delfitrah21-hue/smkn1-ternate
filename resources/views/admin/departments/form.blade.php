@extends('admin.layouts.app')
@php($editing = $department->exists)
@section('title', $editing ? 'Edit Program' : 'Tambah Program')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Konten website</span><h1>{{ $editing ? 'Edit program keahlian' : 'Tambah program keahlian' }}</h1><p>Kompetensi dan prospek ditulis satu butir per baris.</p></div><a class="btn btn-outline-secondary" href="{{ route('admin.departments.index') }}">← Kembali</a></div>
<form class="admin-panel mt-4" method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.departments.update', $department) : route('admin.departments.store') }}">@csrf @if($editing) @method('PUT') @endif
<div class="row g-3"><div class="col-md-8"><label class="form-label" for="name">Nama program</label><input class="form-control" id="name" name="name" value="{{ old('name', $department->name) }}" required maxlength="150">
<label class="form-label mt-3" for="slug">Slug URL</label><input class="form-control" id="slug" name="slug" value="{{ old('slug', $department->slug) }}" placeholder="otomatis dari nama program" maxlength="180"><div class="form-text">Dibuat otomatis dari nama program. Anda tetap bisa mengubahnya.</div>
<label class="form-label mt-3" for="short_description">Ringkasan</label><input class="form-control" id="short_description" name="short_description" value="{{ old('short_description', $department->short_description) }}" placeholder="Otomatis diambil dari deskripsi" maxlength="255"><div class="form-text">Jika dibiarkan otomatis, ringkasan diambil dari awal deskripsi (maksimal 255 karakter).</div>
<label class="form-label mt-3" for="description">Deskripsi</label><textarea class="form-control" id="description" name="description" rows="6">{{ old('description', $department->description) }}</textarea></div>
<div class="col-md-4"><label class="form-label" for="competencies_text">Kompetensi (satu per baris)</label><textarea class="form-control" id="competencies_text" name="competencies_text" rows="5">{{ old('competencies_text', implode("\n", $department->competencies ?? [])) }}</textarea>
<label class="form-label mt-3" for="career_prospects_text">Prospek lulusan (satu per baris)</label><textarea class="form-control" id="career_prospects_text" name="career_prospects_text" rows="5">{{ old('career_prospects_text', implode("\n", $department->career_prospects ?? [])) }}</textarea>
<label class="form-label mt-3" for="sort_order">Urutan tampil</label><input class="form-control" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $department->sort_order ?? 0) }}" required>
<label class="form-label mt-3" for="image">Gambar program</label><input class="form-control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"><div class="form-text">JPG/PNG/WebP, maksimal 4 MB.</div>
<div class="form-check mt-3"><input class="form-check-input" id="is_active" name="is_active" value="1" type="checkbox" @checked(old('is_active', $department->is_active ?? true))><label class="form-check-label" for="is_active">Tampilkan ke publik</label></div>
</div><div class="col-12 d-flex gap-2"><button class="btn btn-brand">{{ $editing ? 'Simpan perubahan' : 'Simpan program' }}</button><a class="btn btn-outline-secondary" href="{{ route('admin.departments.index') }}">Batal</a></div></div></form>
<script>
(() => {
    const name = document.getElementById('name');
    const slug = document.getElementById('slug');
    const description = document.getElementById('description');
    const summary = document.getElementById('short_description');
    if (!name || !slug || !description || !summary) return;

    let slugIsAutomatic = slug.value.trim() === '';
    let summaryIsAutomatic = summary.value.trim() === '';

    const makeSlug = (value) => value.toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 180);
    const makeSummary = (value) => value.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim().slice(0, 255);

    const updateSlug = () => { if (slugIsAutomatic) slug.value = makeSlug(name.value); };
    const updateSummary = () => { if (summaryIsAutomatic) summary.value = makeSummary(description.value); };

    name.addEventListener('input', updateSlug);
    slug.addEventListener('input', () => {
        slugIsAutomatic = slug.value.trim() === '';
        if (slugIsAutomatic) updateSlug();
    });
    description.addEventListener('input', updateSummary);
    summary.addEventListener('input', () => {
        summaryIsAutomatic = summary.value.trim() === '';
        if (summaryIsAutomatic) updateSummary();
    });
    updateSlug();
    updateSummary();
})();
</script>
@endsection
