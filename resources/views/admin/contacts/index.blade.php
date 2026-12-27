@extends('admin.layouts.app')
@section('title', 'Pesan Pengunjung')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Layanan masyarakat</span><h1>Pesan pengunjung</h1><p>Tinjau pesan yang dikirim melalui formulir kontak website.</p></div></div>
<div class="admin-panel mt-4"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Pengirim</th><th>Subjek</th><th>Diterima</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($contacts as $contact)<tr><td><strong>{{ $contact->sender_name }}</strong><small class="d-block text-secondary">{{ $contact->email }}</small></td><td>{{ $contact->subject }}</td><td>{{ $contact->created_at->format('d M Y H:i') }}</td><td><span class="status-pill {{ $contact->status === 'new' ? 'status-draft' : '' }}">{{ ['new' => 'Baru', 'in_progress' => 'Diproses', 'handled' => 'Selesai'][$contact->status] ?? $contact->status }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.contacts.show', $contact) }}">Buka</a></td></tr>@empty<tr><td colspan="5" class="text-center py-5 text-secondary">Belum ada pesan dari pengunjung.</td></tr>@endforelse
</tbody></table></div>{{ $contacts->links() }}</div>
@endsection
