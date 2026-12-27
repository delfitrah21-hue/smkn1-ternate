@extends('admin.layouts.app')
@section('title', 'Kalender Akademik')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Kegiatan belajar</span><h1>Kalender akademik</h1><p>Atur agenda sekolah yang dapat dilihat masyarakat.</p></div><a class="btn btn-brand" href="{{ route('admin.academic-events.create') }}">+ Tambah agenda</a></div>
<div class="admin-panel mt-4"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Agenda</th><th>Tahun ajaran</th><th>Waktu</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($events as $event)<tr><td><strong>{{ $event->title }}</strong><small class="d-block text-secondary">{{ $event->category ?: 'Agenda akademik' }}</small></td><td>{{ $event->academic_year }}</td><td>{{ $event->starts_at->format('d M Y H:i') }}</td><td><span class="status-pill {{ $event->is_public ? '' : 'status-draft' }}">{{ $event->is_public ? 'Publik' : 'Internal' }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.academic-events.edit', $event) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.academic-events.destroy', $event) }}" onsubmit="return confirm('Hapus agenda ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="5" class="text-center py-5 text-secondary">Belum ada agenda akademik.</td></tr>@endforelse
</tbody></table></div>{{ $events->links() }}</div>
@endsection
