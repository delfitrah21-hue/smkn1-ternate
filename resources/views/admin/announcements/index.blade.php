@extends('admin.layouts.app')
@section('title', 'Pengumuman')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Informasi sekolah</span><h1>Pengumuman</h1><p>Kelola informasi penting dan masa berlaku pengumuman.</p></div><a class="btn btn-brand" href="{{ route('admin.announcements.create') }}">+ Buat pengumuman</a></div>
<div class="admin-panel mt-4"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Judul</th><th>Periode</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($announcements as $announcement)<tr><td><strong>{{ $announcement->title }}</strong><small class="d-block text-secondary">{{ $announcement->slug }}</small></td><td>{{ $announcement->starts_at?->format('d M Y') ?: '—' }} s.d. {{ $announcement->ends_at?->format('d M Y') ?: '—' }}</td><td><span class="status-pill {{ $announcement->status === 'published' ? '' : 'status-draft' }}">{{ $announcement->status === 'published' ? 'Terbit' : 'Draft' }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.announcements.edit', $announcement) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="4" class="text-center py-5 text-secondary">Belum ada pengumuman.</td></tr>@endforelse
</tbody></table></div>{{ $announcements->links() }}</div>
@endsection
