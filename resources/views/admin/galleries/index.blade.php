@extends('admin.layouts.app')
@section('title', 'Galeri')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Dokumentasi sekolah</span><h1>Galeri</h1><p>Kelola foto dan tautan video kegiatan sekolah.</p></div><a class="btn btn-brand" href="{{ route('admin.galleries.create') }}">+ Tambah media</a></div>
<div class="admin-panel mt-4"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Judul</th><th>Jenis</th><th>Terkait berita</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($galleries as $gallery)<tr><td><strong>{{ $gallery->title }}</strong><small class="d-block text-secondary">{{ $gallery->event_date?->format('d M Y') ?: 'Tanggal tidak dicantumkan' }}</small></td><td>{{ $gallery->media_type === 'image' ? 'Foto' : 'Video' }}</td><td>{{ $gallery->news?->title ?: '—' }}</td><td><span class="status-pill {{ $gallery->is_published ? '' : 'status-draft' }}">{{ $gallery->is_published ? 'Tayang' : 'Sembunyi' }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.galleries.edit', $gallery) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}" onsubmit="return confirm('Hapus media ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="5" class="text-center py-5 text-secondary">Belum ada media galeri.</td></tr>@endforelse
</tbody></table></div>{{ $galleries->links() }}</div>
@endsection
