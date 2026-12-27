<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminAnnouncementController extends Controller
{
    public function index(): View
    {
        return view('admin.announcements.index', ['announcements' => Announcement::query()->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.announcements.form', ['announcement' => new Announcement()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['author_id'] = Auth::id();
        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['published_at'] = $this->publishedAt($data);
        Announcement::query()->create($data);

        return to_route('admin.announcements.index')->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.form', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validate($this->rules($announcement));
        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['published_at'] = $this->publishedAt($data, $announcement);
        $announcement->update($data);

        return to_route('admin.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return to_route('admin.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function rules(?Announcement $announcement = null): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:220', Rule::unique('announcements', 'slug')->ignore($announcement?->id)],
            'body' => ['required', 'string', 'min:5', 'max:20000'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    private function publishedAt(array $data, ?Announcement $announcement = null): ?string
    {
        if ($data['status'] !== 'published') return null;

        return $data['published_at'] ?? $announcement?->published_at?->toDateTimeString() ?? now()->toDateTimeString();
    }
}
