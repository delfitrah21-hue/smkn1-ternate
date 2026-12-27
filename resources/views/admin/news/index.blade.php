@extends('admin.layouts.app')
@section('title', 'Kelola Berita')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Konten website</span><h1>Berita</h1><p>Kelola draf dan berita yang ditampilkan untuk publik.</p></div><a class="btn btn-brand" href="{{ route('admin.news.create') }}">+ Tulis berita</a></div>
<div class="admin-panel mt-4"><form class="admin-search mb-3" method="GET" action="{{ route('admin.news.index') }}"><input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul berita…"><button class="btn btn-outline-secondary" type="submit">Cari</button></form>
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Diperbarui</th><th class="text-end">Aksi</th></tr></thead><tbody>
        @forelse ($news as $item)<tr><td><strong>{{ $item->title }}</strong><small class="d-block text-secondary">/{{ $item->slug }}</small></td><td>{{ $item->category?->name ?: '—' }}</td><td><span class="status-pill {{ $item->status === 'published' ? '' : 'status-draft' }}">{{ $item->status === 'published' ? 'Terbit' : 'Draft' }}</span></td><td>{{ $item->updated_at->format('d M Y') }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.news.edit', $item) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></td></tr>
        @empty<tr><td colspan="5" class="text-center py-5 text-secondary">Belum ada berita. Buat berita pertama untuk memulai.</td></tr>@endforelse
    </tbody></table></div>{{ $news->links() }}
</div>
@endsection
