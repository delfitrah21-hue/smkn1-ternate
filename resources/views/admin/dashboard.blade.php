@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="admin-page-heading"><div><span class="section-kicker">Ringkasan website</span><h1>Dashboard</h1><p>Halo, {{ auth()->user()->name }}. Berikut ringkasan konten sekolah.</p></div><a class="btn btn-brand" href="{{ route('admin.news.create') }}">+ Tulis berita</a></div>
<div class="row g-3 mt-2">
    @foreach ($stats as $stat)<div class="col-6 col-xl-3"><div class="stat-card"><span class="stat-icon">{{ $stat['icon'] }}</span><span class="stat-value">{{ number_format($stat['value']) }}</span><span class="stat-label">{{ $stat['label'] }}</span></div></div>@endforeach
</div>
<div class="row g-4 mt-1"><section class="col-lg-7"><div class="admin-panel"><div class="admin-panel-heading"><div><span class="section-kicker">Konten terbaru</span><h2>Berita</h2></div><a class="text-link" href="{{ route('admin.news.index') }}">Kelola <span>→</span></a></div>
    @forelse ($recentNews as $item)<div class="admin-list-row"><div><strong>{{ $item->title }}</strong><small>{{ $item->created_at->format('d M Y') }} · {{ $item->author?->name ?: 'Admin' }}</small></div><span class="status-pill {{ $item->status === 'published' ? '' : 'status-draft' }}">{{ $item->status === 'published' ? 'Terbit' : 'Draft' }}</span></div>@empty<div class="empty-panel compact"><div><h3>Belum ada berita</h3><p>Mulai dengan membuat berita pertama.</p></div></div>@endforelse
</div></section><section class="col-lg-5"><div class="admin-panel"><div class="admin-panel-heading"><div><span class="section-kicker">Perlu ditindaklanjuti</span><h2>Pesan masuk</h2></div><span class="admin-count">{{ $newContacts->count() }}</span></div>
    @forelse ($newContacts as $contact)<div class="admin-list-row"><div><strong>{{ $contact->subject }}</strong><small>{{ $contact->sender_name }} · {{ $contact->created_at->format('d M Y') }}</small></div><a class="text-link" href="mailto:{{ $contact->email }}" aria-label="Balas {{ $contact->sender_name }}">↗</a></div>@empty<div class="empty-panel compact"><div><h3>Tidak ada pesan baru</h3><p>Pesan dari formulir kontak akan muncul di sini.</p></div></div>@endforelse
</div></section></div>
@endsection
