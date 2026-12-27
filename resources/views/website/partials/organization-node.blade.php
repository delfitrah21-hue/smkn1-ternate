@php($children = $node->activeChildren)
<div class="org-node">
    <article class="org-person-card {{ \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($node->title), 'kepala sekolah') ? 'org-person-leader' : '' }}">
        <div class="org-person-photo">
            @if ($node->photo_path)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($node->photo_path) }}" alt="Foto {{ $node->person_name }}" loading="lazy">
            @elseif (\Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($node->title), 'kepala sekolah') && $profile?->principal_photo_path)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->principal_photo_path) }}" alt="Foto {{ $node->person_name }}" loading="lazy">
            @elseif (\Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($node->title), 'kepala sekolah') && file_exists(public_path('images/kepala-sekolah.png')))
                <img src="{{ asset('images/kepala-sekolah.png') }}" alt="Foto {{ $node->person_name }}" loading="lazy">
            @else
                <span aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($node->person_name, 0, 1)) }}</span>
            @endif
        </div>
        <div class="org-person-copy"><span class="org-person-title">{{ $node->title }}</span><h2 class="{{ $node->person_name === 'Nama belum diisi' ? 'org-person-name-pending' : '' }}">{{ $node->person_name }}</h2>@if ($node->description)<p>{{ $node->description }}</p>@endif</div>
    </article>
    @if ($children->isNotEmpty())
        @foreach ($children->groupBy('chart_row') as $rowChildren)
            @php($isVicePrincipalRow = $rowChildren->every(fn ($position) => str_contains(strtolower($position->title), 'wakasek') || str_contains(strtolower($position->title), 'wakil kepala sekolah')))
            <div class="org-chart-row org-chart-row-count-{{ min($rowChildren->count(), 4) }} org-chart-row-level-{{ $level + 1 }} {{ $isVicePrincipalRow ? 'org-chart-row-vp' : '' }}">
                @if ($isVicePrincipalRow)
                    <h2 class="org-chart-row-heading">Wakil Kepala Sekolah</h2>
                @endif
                @foreach ($rowChildren as $child)
                    <div class="org-chart-branch">
                        @include('website.partials.organization-node', ['node' => $child, 'profile' => $profile, 'level' => $level + 1])
                    </div>
                @endforeach
            </div>
        @endforeach
    @endif
</div>
