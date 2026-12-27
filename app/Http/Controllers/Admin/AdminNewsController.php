<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminNewsController extends Controller
{
    public function index(Request $request): View
    {
        $news = News::query()->with(['author', 'category'])
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.news.index', compact('news'));
    }

    public function create(): View
    {
        return view('admin.news.form', ['news' => new News(), 'categories' => NewsCategory::query()->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data = $this->fillGeneratedFields($data);
        // Validate the generated slug too, including uniqueness in the database.
        validator($data, $this->rules())->validate();
        $data['author_id'] = $request->user()->id;
        $data['published_at'] = $this->publishedAt($data);
        $data['cover_image_path'] = $request->file('cover_image')?->store('news', 'public');
        unset($data['cover_image']);

        News::query()->create($data);

        return to_route('admin.news.index')->with('success', 'Berita berhasil dibuat.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', ['news' => $news, 'categories' => NewsCategory::query()->orderBy('name')->get()]);
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $data = $request->validate($this->rules($news));
        $data = $this->fillGeneratedFields($data, $news);
        validator($data, $this->rules($news))->validate();
        $data['published_at'] = $this->publishedAt($data, $news);
        unset($data['cover_image']);

        if ($request->hasFile('cover_image')) {
            $oldImage = $news->cover_image_path;
            $data['cover_image_path'] = $request->file('cover_image')->store('news', 'public');
            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        $news->update($data);

        return to_route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $image = $news->cover_image_path;
        $news->delete();
        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return to_route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    private function rules(?News $news = null): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('news', 'slug')->ignore($news?->id)],
            'category_id' => ['nullable', 'integer', 'exists:news_categories,id'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'body' => ['required', 'string', 'min:20'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /** Fill optional fields when the form did not supply them. */
    private function fillGeneratedFields(array $data, ?News $news = null): array
    {
        if (blank($data['slug'] ?? null)) {
            $base = Str::slug($data['title']);
            $base = $base !== '' ? $base : 'berita';
            $slug = $base;
            $suffix = 2;

            while (News::query()->where('slug', $slug)->when($news, fn ($query) => $query->where('id', '!=', $news->id))->exists()) {
                $slug = $base.'-'.$suffix++;
            }

            $data['slug'] = $slug;
        }

        if (blank($data['excerpt'] ?? null) && filled($data['body'] ?? null)) {
            $plainText = trim(preg_replace('/\\s+/u', ' ', strip_tags($data['body'])) ?? '');
            $data['excerpt'] = Str::limit($plainText, 240, '…');
        }

        return $data;
    }

    private function publishedAt(array $data, ?News $news = null): ?string
    {
        if ($data['status'] !== 'published') {
            return null;
        }

        return $data['published_at'] ?? $news?->published_at?->toDateTimeString() ?? now()->toDateTimeString();
    }
}
