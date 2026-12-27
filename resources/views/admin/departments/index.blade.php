@extends('admin.layouts.app')
@section('title', 'Program Keahlian')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Konten website</span><h1>Program keahlian</h1><p>Atur nama, deskripsi, kompetensi, dan prospek setiap jurusan.</p></div><a class="btn btn-brand" href="{{ route('admin.departments.create') }}">+ Tambah program</a></div>
<div class="admin-panel mt-4"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Program</th><th>Slug</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($departments as $department)<tr><td><strong>{{ $department->name }}</strong><small class="d-block text-secondary">{{ $department->short_description }}</small></td><td>{{ $department->slug }}</td><td><span class="status-pill {{ $department->is_active ? '' : 'status-draft' }}">{{ $department->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.departments.edit', $department) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.departments.destroy', $department) }}" onsubmit="return confirm('Hapus program ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="4" class="text-center py-5 text-secondary">Belum ada program keahlian.</td></tr>@endforelse
</tbody></table></div>{{ $departments->links() }}</div>
@endsection
