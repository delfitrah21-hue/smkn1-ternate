<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizationPosition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminOrganizationPositionController extends Controller
{
    public function index(): View
    {
        return view('admin.organization-positions.index', [
            'positions' => OrganizationPosition::query()->with('parent')->orderBy('parent_id')->orderBy('chart_row')->orderBy('sort_order')->orderBy('title')->get(),
            'programLeaders' => \App\Models\Teacher::query()->with('department')->where('position', 'like', '%Ketua Program Keahlian%')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function reorder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'positions' => ['required', 'array'],
            'positions.*.parent_id' => ['nullable', 'integer', 'exists:organization_positions,id', function ($attribute, $value, $fail) {
                preg_match('/positions\.(\d+)\.parent_id$/', $attribute, $matches);
                $position = isset($matches[1]) ? OrganizationPosition::query()->find($matches[1]) : null;
                if ($value && $position?->is_active && ! OrganizationPosition::query()->whereKey($value)->where('is_active', true)->exists()) {
                    $fail('Bagian induk yang dipilih sedang disembunyikan dari website. Aktifkan bagian itu terlebih dahulu.');
                }
            }],
            'positions.*.chart_row' => ['required', 'integer', 'min:1', 'max:20'],
            'positions.*.sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        ]);

        $existing = OrganizationPosition::query()->get(['id', 'parent_id'])->keyBy('id');
        $parentMap = $existing->mapWithKeys(fn (OrganizationPosition $position) => [$position->id => $position->parent_id])->all();

        foreach ($data['positions'] as $id => $arrangement) {
            if (! $existing->has((int) $id)) {
                throw ValidationException::withMessages(['positions' => 'Ada bagian bagan yang tidak dikenali. Muat ulang halaman lalu coba lagi.']);
            }

            if (array_key_exists('parent_id', $arrangement)) {
                $parentMap[(int) $id] = filled($arrangement['parent_id']) ? (int) $arrangement['parent_id'] : null;
            }
        }

        foreach ($parentMap as $id => $parentId) {
            $visited = [];
            $cursor = (int) $id;
            while ($cursor && isset($parentMap[$cursor])) {
                if (in_array($cursor, $visited, true)) {
                    throw ValidationException::withMessages(['positions' => 'Susunan induk membentuk lingkaran. Pilih induk lain untuk bagian terkait.']);
                }
                $visited[] = $cursor;
                $cursor = $parentMap[$cursor] ? (int) $parentMap[$cursor] : 0;
            }
        }

        DB::transaction(function () use ($data, $parentMap): void {
            foreach ($data['positions'] as $id => $arrangement) {
                OrganizationPosition::query()->whereKey($id)->update([
                    'parent_id' => $parentMap[(int) $id] ?? null,
                    'chart_row' => (int) $arrangement['chart_row'],
                    'sort_order' => (int) $arrangement['sort_order'],
                ]);
            }
        });

        return to_route('admin.organization-positions.index')->with('success', 'Susunan bagan organisasi berhasil disimpan.');
    }

    public function create(): View
    {
        return view('admin.organization-positions.form', [
            'position' => new OrganizationPosition(),
            'parents' => OrganizationPosition::query()->orderBy('chart_row')->orderBy('sort_order')->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['is_active'] = $request->boolean('is_active');
        $data['photo_path'] = $request->file('photo')?->store('organization', 'public');
        unset($data['photo']);
        OrganizationPosition::query()->create($data);

        return to_route('admin.organization-positions.index')->with('success', 'Bagian organisasi berhasil ditambahkan.');
    }

    public function edit(OrganizationPosition $organization_position): View
    {
        return view('admin.organization-positions.form', [
            'position' => $organization_position,
            'parents' => OrganizationPosition::query()->whereKeyNot($organization_position->id)->whereNotIn('id', $this->descendantIds($organization_position))->orderBy('chart_row')->orderBy('sort_order')->orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, OrganizationPosition $organization_position): RedirectResponse
    {
        $data = $request->validate($this->rules($organization_position));
        $data['is_active'] = $request->boolean('is_active');
        unset($data['photo']);
        if ($request->hasFile('photo')) {
            $oldPhoto = $organization_position->photo_path;
            $data['photo_path'] = $request->file('photo')->store('organization', 'public');
            if ($oldPhoto) Storage::disk('public')->delete($oldPhoto);
        }
        $organization_position->update($data);

        return to_route('admin.organization-positions.index')->with('success', 'Bagian organisasi berhasil diperbarui.');
    }

    public function destroy(OrganizationPosition $organization_position): RedirectResponse
    {
        $positionIds = [$organization_position->id, ...$this->descendantIds($organization_position)];
        $photos = OrganizationPosition::query()->whereIn('id', $positionIds)->whereNotNull('photo_path')->pluck('photo_path')->all();
        $organization_position->delete();
        if ($photos) Storage::disk('public')->delete($photos);

        return to_route('admin.organization-positions.index')->with('success', 'Bagian organisasi berhasil dihapus.');
    }

    private function rules(?OrganizationPosition $position = null): array
    {
        return [
            'parent_id' => ['nullable', 'integer', 'exists:organization_positions,id', function ($attribute, $value, $fail) use ($position) {
                if ($position && $value && in_array((int) $value, [$position->id, ...$this->descendantIds($position)], true)) {
                    $fail('Bagian ini tidak dapat menjadi induk bagi dirinya sendiri atau bawahannya.');
                }
            }],
            'title' => ['required', 'string', 'max:150'],
            'person_name' => ['required', 'string', 'max:150'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'description' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'chart_row' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }

    private function descendantIds(OrganizationPosition $position): array
    {
        $ids = [];
        $pending = [$position->id];
        while ($pending) {
            $children = OrganizationPosition::query()->whereIn('parent_id', $pending)->pluck('id')->all();
            $ids = [...$ids, ...$children];
            $pending = $children;
        }

        return $ids;
    }
}
