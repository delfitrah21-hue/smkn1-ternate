<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDepartmentController extends Controller
{
    public function index(): View
    {
        return view('admin.departments.index', ['departments' => Department::query()->orderBy('sort_order')->orderBy('name')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.departments.form', ['department' => new Department()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data = $this->fillGeneratedFields($data);
        validator($data, $this->rules())->validate();
        $data['competencies'] = $this->lines($data['competencies_text'] ?? null);
        $data['career_prospects'] = $this->lines($data['career_prospects_text'] ?? null);
        $data['is_active'] = $request->boolean('is_active');
        $data['image_path'] = $request->file('image')?->store('departments', 'public');
        unset($data['competencies_text'], $data['career_prospects_text'], $data['image']);
        Department::query()->create($data);

        return to_route('admin.departments.index')->with('success', 'Program keahlian berhasil dibuat.');
    }

    public function edit(Department $department): View
    {
        return view('admin.departments.form', compact('department'));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $data = $request->validate($this->rules($department));
        $data = $this->fillGeneratedFields($data, $department);
        validator($data, $this->rules($department))->validate();
        $data['competencies'] = $this->lines($data['competencies_text'] ?? null);
        $data['career_prospects'] = $this->lines($data['career_prospects_text'] ?? null);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['competencies_text'], $data['career_prospects_text'], $data['image']);
        if ($request->hasFile('image')) {
            $oldImage = $department->image_path;
            $data['image_path'] = $request->file('image')->store('departments', 'public');
            if ($oldImage) Storage::disk('public')->delete($oldImage);
        }
        $department->update($data);

        return to_route('admin.departments.index')->with('success', 'Program keahlian berhasil diperbarui.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $image = $department->image_path;
        $department->delete();
        if ($image) Storage::disk('public')->delete($image);

        return to_route('admin.departments.index')->with('success', 'Program keahlian berhasil dihapus.');
    }

    private function rules(?Department $department = null): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('departments', 'slug')->ignore($department?->id)],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:20000'],
            'competencies_text' => ['nullable', 'string', 'max:10000'],
            'career_prospects_text' => ['nullable', 'string', 'max:10000'],
            'icon' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /** Generate the URL and short summary when the form leaves them blank. */
    private function fillGeneratedFields(array $data, ?Department $department = null): array
    {
        if (blank($data['slug'] ?? null)) {
            $base = Str::slug($data['name']);
            $base = $base !== '' ? $base : 'program-keahlian';
            $slug = $base;
            $suffix = 2;

            while (Department::query()->where('slug', $slug)->when($department, fn ($query) => $query->where('id', '!=', $department->id))->exists()) {
                $slug = $base.'-'.$suffix++;
            }

            $data['slug'] = $slug;
        }

        if (blank($data['short_description'] ?? null) && filled($data['description'] ?? null)) {
            $plainText = trim(preg_replace('/\\s+/u', ' ', strip_tags($data['description'])) ?? '');
            $data['short_description'] = Str::limit($plainText, 255, '…');
        }

        return $data;
    }

    private function lines(?string $text): ?array
    {
        $items = array_values(array_filter(array_map('trim', preg_split('/\R/', $text ?? ''))));

        return $items ?: null;
    }
}
