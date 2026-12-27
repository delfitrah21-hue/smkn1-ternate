<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminTeacherController extends Controller
{
    public function index(): View
    {
        return view('admin.teachers.index', ['teachers' => Teacher::query()->with('department')->orderBy('sort_order')->orderBy('name')->paginate(15)]);
    }

    public function create(Request $request): View
    {
        $teacher = new Teacher();
        if ($request->query('position_template') === 'program_head') {
            $teacher->position = 'Ketua Program Keahlian';
        }

        return view('admin.teachers.form', [
            'teacher' => $teacher,
            'departments' => Department::query()->orderBy('name')->get(),
            'returnToOrganization' => $request->query('from') === 'organization',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['is_active'] = $request->boolean('is_active');
        $data['photo_path'] = $request->file('photo')?->store('teachers', 'public');
        unset($data['photo']);
        Teacher::query()->create($data);

        $destination = $request->boolean('return_to_organization') ? 'admin.organization-positions.index' : 'admin.teachers.index';

        return to_route($destination)->with('success', 'Data tenaga pendidik berhasil dibuat.');
    }

    public function edit(Request $request, Teacher $teacher): View
    {
        return view('admin.teachers.form', [
            'teacher' => $teacher,
            'departments' => Department::query()->orderBy('name')->get(),
            'returnToOrganization' => $request->query('from') === 'organization',
        ]);
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $data = $request->validate($this->rules($teacher));
        $data['is_active'] = $request->boolean('is_active');
        unset($data['photo']);
        if ($request->hasFile('photo')) {
            $oldPhoto = $teacher->photo_path;
            $data['photo_path'] = $request->file('photo')->store('teachers', 'public');
            if ($oldPhoto) Storage::disk('public')->delete($oldPhoto);
        }
        $teacher->update($data);

        $destination = $request->boolean('return_to_organization') ? 'admin.organization-positions.index' : 'admin.teachers.index';

        return to_route($destination)->with('success', 'Data tenaga pendidik berhasil diperbarui.');
    }

    public function destroy(Request $request, Teacher $teacher): RedirectResponse
    {
        $photo = $teacher->photo_path;
        $teacher->delete();
        if ($photo) Storage::disk('public')->delete($photo);

        $destination = $request->boolean('return_to_organization') ? 'admin.organization-positions.index' : 'admin.teachers.index';

        return to_route($destination)->with('success', 'Data tenaga pendidik berhasil dihapus.');
    }

    private function rules(?Teacher $teacher = null): array
    {
        return [
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'nip' => ['nullable', 'string', 'max:40', Rule::unique('teachers', 'nip')->ignore($teacher?->id)],
            'name' => ['required', 'string', 'max:150'],
            'title_prefix' => ['nullable', 'string', 'max:50'],
            'title_suffix' => ['nullable', 'string', 'max:100'],
            'position' => ['required', 'string', 'max:120'],
            'employment_type' => ['nullable', 'string', 'max:40'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
