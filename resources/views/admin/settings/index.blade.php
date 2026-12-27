@extends('admin.layouts.app')
@section('title', 'Pengaturan Website')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Konfigurasi situs</span><h1>Pengaturan website</h1><p>Kelola nilai konfigurasi seperti tautan media sosial dan informasi tambahan.</p></div><a class="btn btn-brand" href="{{ route('admin.settings.create') }}">+ Tambah pengaturan</a></div>
<div class="admin-panel mt-4"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Kunci</th><th>Grup</th><th>Tipe</th><th>Visibilitas</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($settings as $setting)<tr><td><strong>{{ $setting->key }}</strong><small class="d-block text-secondary">{{ \Illuminate\Support\Str::limit($setting->value, 90) }}</small></td><td>{{ $setting->group }}</td><td>{{ $setting->type }}</td><td>{{ $setting->is_public ? 'Publik' : 'Internal' }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.settings.edit', $setting) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.settings.destroy', $setting) }}" onsubmit="return confirm('Hapus pengaturan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="5" class="text-center py-5 text-secondary">Belum ada pengaturan website.</td></tr>@endforelse
</tbody></table></div>{{ $settings->links() }}</div>
@endsection
