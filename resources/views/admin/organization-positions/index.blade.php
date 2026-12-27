@extends('admin.layouts.app')
@section('title', 'Struktur Organisasi')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Konten website</span><h1>Struktur organisasi</h1><p>Atur hubungan jabatan dan susunan bagan langsung dari halaman ini.</p></div><a class="btn btn-brand" href="{{ route('admin.organization-positions.create') }}">+ Tambah bagian</a></div>

<form method="POST" action="{{ route('admin.organization-positions.reorder') }}" class="admin-panel mt-4">
    @csrf
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
        <div><h2 class="h5 mb-1">Atur susunan bagan</h2><p class="text-secondary small mb-0">Pilih bagian induk, nomor baris, dan urutan tampil. Bagian dengan induk serta baris yang sama akan disejajarkan. Induk yang disembunyikan tidak tampil di website.</p></div>
        <button class="btn btn-brand" type="submit">Simpan susunan</button>
    </div>
    <div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Jabatan dan nama</th><th style="min-width:250px">Bagian induk</th><th style="width:120px">Baris</th><th style="width:120px">Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($positions as $position)
            <tr>
                <td><strong>{{ $position->title }}</strong><br><span class="small text-secondary">{{ $position->person_name }}</span></td>
                <td><select class="form-select form-select-sm" name="positions[{{ $position->id }}][parent_id]" aria-label="Bagian induk untuk {{ $position->title }}"><option value="">Posisi paling atas</option>@foreach($positions as $parent) @if($parent->id !== $position->id)<option value="{{ $parent->id }}" @disabled(!$parent->is_active && $position->is_active) @selected((string) old('positions.'.$position->id.'.parent_id', $position->parent_id) === (string) $parent->id)>{{ $parent->title }} — {{ $parent->person_name }}{{ $parent->is_active ? '' : ' (disembunyikan)' }}</option>@endif @endforeach</select></td>
                <td><input class="form-control form-control-sm" type="number" min="1" max="20" name="positions[{{ $position->id }}][chart_row]" value="{{ old('positions.'.$position->id.'.chart_row', $position->chart_row) }}" aria-label="Baris untuk {{ $position->title }}" required></td>
                <td><input class="form-control form-control-sm" type="number" min="0" max="65535" name="positions[{{ $position->id }}][sort_order]" value="{{ old('positions.'.$position->id.'.sort_order', $position->sort_order) }}" aria-label="Urutan untuk {{ $position->title }}" required></td>
                <td><span class="badge {{ $position->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $position->is_active ? 'Tampil' : 'Disembunyikan' }}</span></td>
                <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.organization-positions.edit', $position) }}">Edit</a> <button class="btn btn-sm btn-outline-danger" type="submit" form="delete-position-{{ $position->id }}" onclick="return confirm('Hapus {{ $position->title }}? Bagian di bawahnya juga akan dihapus.')">Hapus</button></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-5"><h2 class="h5">Belum ada bagian organisasi</h2><p class="mb-3">Tambahkan kepala sekolah terlebih dahulu, lalu isi bagian dan jabatan di bawahnya.</p><a class="btn btn-brand" href="{{ route('admin.organization-positions.create') }}">Tambah bagian pertama</a></td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($positions->isNotEmpty())<div class="d-flex justify-content-end mt-3"><button class="btn btn-brand" type="submit">Simpan susunan</button></div>@endif
</form>
@foreach($positions as $position)
    <form id="delete-position-{{ $position->id }}" method="POST" action="{{ route('admin.organization-positions.destroy', $position) }}">@csrf @method('DELETE')</form>
@endforeach

<section class="admin-panel mt-4" aria-labelledby="program-leaders-heading">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
        <div><span class="section-kicker">Tenaga pendidik</span><h2 class="h5 mb-1" id="program-leaders-heading">Ketua Program Keahlian</h2><p class="text-secondary small mb-0">Informasi di bawah bagan publik diambil dari data guru dengan jabatan Ketua Program Keahlian.</p></div>
        <a class="btn btn-brand" href="{{ route('admin.teachers.create', ['position_template' => 'program_head', 'from' => 'organization']) }}">+ Tambah ketua program</a>
    </div>
    <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Nama guru</th><th>Program keahlian</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse($programLeaders as $teacher)
            <tr><td><strong>{{ trim($teacher->title_prefix.' '.$teacher->name.' '.$teacher->title_suffix) }}</strong></td><td>{{ $teacher->department?->name ?? 'Belum ditentukan' }}</td><td><span class="badge {{ $teacher->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $teacher->is_active ? 'Tampil' : 'Disembunyikan' }}</span></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.teachers.edit', ['teacher' => $teacher, 'from' => 'organization']) }}">Edit informasi</a> <form class="d-inline" method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('Hapus data {{ $teacher->name }}? Data ini juga akan dihapus dari daftar guru dan tenaga kependidikan.')">@csrf @method('DELETE')<input type="hidden" name="return_to_organization" value="1"><button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></td></tr>
        @empty
            <tr><td colspan="4" class="text-center py-4 text-secondary">Belum ada ketua program keahlian. Tambahkan data guru untuk menampilkannya di bawah bagan.</td></tr>
        @endforelse
    </tbody></table></div>
</section>
@endsection
