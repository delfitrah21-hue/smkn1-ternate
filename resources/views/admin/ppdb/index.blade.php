@extends('admin.layouts.app')
@section('title', 'Informasi PPDB')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Penerimaan siswa baru</span><h1>Informasi PPDB</h1><p>Kelola jadwal, persyaratan, prosedur, dan tautan pendaftaran.</p></div><a class="btn btn-brand" href="{{ route('admin.ppdb.create') }}">+ Tambah informasi</a></div>
<div class="admin-panel mt-4"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Tahun ajaran</th><th>Judul</th><th>Status</th><th>Periode</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ $item->academic_year }}</td><td><strong>{{ $item->title }}</strong></td><td><span class="status-pill {{ $item->is_active ? '' : 'status-draft' }}">{{ $item->is_active ? 'Aktif' : ($item->status === 'published' ? 'Terbit' : 'Draft') }}</span></td><td>{{ $item->registration_opens_at?->format('d M Y') ?: '—' }} – {{ $item->registration_closes_at?->format('d M Y') ?: '—' }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.ppdb.edit', $item) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.ppdb.destroy', $item) }}" onsubmit="return confirm('Hapus informasi PPDB ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="5" class="text-center py-5 text-secondary">Belum ada informasi PPDB.</td></tr>@endforelse
</tbody></table></div>{{ $items->links() }}</div>
@endsection
