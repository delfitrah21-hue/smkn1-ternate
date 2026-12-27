@extends('admin.layouts.app')
@section('title', 'Guru dan Tenaga Kependidikan')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Warga sekolah</span><h1>Guru & tenaga kependidikan</h1><p>Kelola profil yang ditampilkan di halaman profil sekolah.</p></div><a class="btn btn-brand" href="{{ route('admin.teachers.create') }}">+ Tambah data</a></div>
<div class="admin-panel mt-4"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Nama</th><th>Jabatan</th><th>Program</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($teachers as $teacher)<tr><td><strong>{{ $teacher->title_prefix }} {{ $teacher->name }} {{ $teacher->title_suffix }}</strong><small class="d-block text-secondary">{{ $teacher->nip ?: 'NIP belum diisi' }}</small></td><td>{{ $teacher->position }}</td><td>{{ $teacher->department?->name ?: '—' }}</td><td><span class="status-pill {{ $teacher->is_active ? '' : 'status-draft' }}">{{ $teacher->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.teachers.edit', $teacher) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="5" class="text-center py-5 text-secondary">Belum ada data tenaga pendidik.</td></tr>@endforelse
</tbody></table></div>{{ $teachers->links() }}</div>
@endsection
