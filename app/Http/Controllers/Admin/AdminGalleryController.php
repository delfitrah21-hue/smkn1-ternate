<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminGalleryController extends Controller
{
    public function index(): View
    {
        return view('admin.galleries.index', ['galleries' => Gallery::query()->with('news')->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.galleries.form', ['gallery' => new Gallery(), 'newsItems' => News::query()->latest()->limit(100)->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['author_id'] = $request->user()->id;
        $data['is_published'] = $request->boolean('is_published');
        $data['disk'] = 'public';
        if ($data['media_type'] === 'image' || $request->hasFile('media_file')) $data['video_url'] = null;
        $data['file_path'] = $request->file('media_file')?->store('galleries', 'public');
        $data['thumbnail_path'] = $request->file('thumbnail_file')?->store('galleries/thumbnails', 'public');
        unset($data['media_file'], $data['thumbnail_file']);
        Gallery::query()->create($data);

        return to_route('admin.galleries.index')->with('success', 'Media galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.form', ['gallery' => $gallery, 'newsItems' => News::query()->latest()->limit(100)->get()]);
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validate($this->rules($gallery));
        $data['is_published'] = $request->boolean('is_published');
        $data['disk'] = 'public';
        if ($data['media_type'] === 'image' || $request->hasFile('media_file')) $data['video_url'] = null;
        unset($data['media_file'], $data['thumbnail_file']);
        if ($request->hasFile('media_file')) {
            $oldFile = $gallery->file_path;
            $data['file_path'] = $request->file('media_file')->store('galleries', 'public');
            if ($oldFile) Storage::disk($gallery->disk)->delete($oldFile);
        }
        if ($data['media_type'] === 'video' && ! $request->hasFile('media_file') && filled($data['video_url'] ?? null)) {
            $oldFile = $gallery->file_path;
            $data['file_path'] = null;
            if ($oldFile) Storage::disk($gallery->disk)->delete($oldFile);
        }
        if ($request->hasFile('thumbnail_file')) {
            $oldThumbnail = $gallery->thumbnail_path;
            $data['thumbnail_path'] = $request->file('thumbnail_file')->store('galleries/thumbnails', 'public');
            if ($oldThumbnail) Storage::disk($gallery->disk)->delete($oldThumbnail);
        } elseif ($data['media_type'] === 'image' && $gallery->thumbnail_path) {
            Storage::disk($gallery->disk)->delete($gallery->thumbnail_path);
            $data['thumbnail_path'] = null;
        }
        $gallery->update($data);

        return to_route('admin.galleries.index')->with('success', 'Media galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $file = $gallery->file_path;
        $thumbnail = $gallery->thumbnail_path;
        $disk = $gallery->disk;
        $gallery->delete();
        if ($file) Storage::disk($disk)->delete($file);
        if ($thumbnail) Storage::disk($disk)->delete($thumbnail);

        return to_route('admin.galleries.index')->with('success', 'Media galeri berhasil dihapus.');
    }

    private function rules(?Gallery $gallery = null): array
    {
        $isVideo = request()->input('media_type') === 'video';
        $fileRules = $isVideo
            ? ['nullable', 'file', 'mimes:mp4,webm,ogg,ogv,mov', 'max:102400']
            : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:102400'];
        array_unshift($fileRules, Rule::requiredIf(function () use ($isVideo, $gallery) {
            if (! $isVideo) {
                return ! ($gallery?->media_type === 'image' && $gallery->file_path);
            }

            return ! request()->hasFile('media_file')
                && ! filled(request()->input('video_url'))
                && ! ($gallery?->media_type === 'video' && $gallery->file_path);
        }));

        return [
            'news_id' => ['nullable', 'integer', 'exists:news,id'],
            'title' => ['required', 'string', 'max:180'],
            'media_type' => ['required', Rule::in(['image', 'video'])],
            'video_url' => ['nullable', Rule::requiredIf(fn () => $isVideo && ! request()->hasFile('media_file') && ! ($gallery?->media_type === 'video' && $gallery->file_path)), 'url:http,https', 'max:2048'],
            'media_file' => $fileRules,
            'thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'caption' => ['nullable', 'string', 'max:2000'],
            'event_date' => ['nullable', 'date'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
