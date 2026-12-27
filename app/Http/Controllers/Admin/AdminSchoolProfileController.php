<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminSchoolProfileController extends Controller
{
    public function edit(): View
    {
        return view('admin.school-profile.form', ['profile' => SchoolProfile::query()->firstOrNew(['profile_key' => 'main'])]);
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = SchoolProfile::query()->firstOrNew(['profile_key' => 'main']);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'npsn' => ['nullable', 'string', 'max:20', Rule::unique('school_profiles', 'npsn')->ignore($profile->id)],
            'nss' => ['nullable', 'string', 'max:30'],
            'accreditation' => ['nullable', 'string', 'max:10'],
            'address' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url:http,https', 'max:255'],
            'principal_name' => ['nullable', 'string', 'max:150'],
            'principal_message' => ['nullable', 'string', 'max:10000'],
            'history' => ['nullable', 'string', 'max:30000'],
            'vision' => ['nullable', 'string', 'max:5000'],
            'mission_text' => ['nullable', 'string', 'max:10000'],
            'facilities_text' => ['nullable', 'string', 'max:10000'],
            'organization_structure_text' => ['nullable', 'string', 'max:10000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'principal_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
        $data['profile_key'] = 'main';
        $data['mission'] = $this->lines($data['mission_text'] ?? null);
        $data['facilities'] = $this->lines($data['facilities_text'] ?? null);
        $data['organization_structure'] = $this->lines($data['organization_structure_text'] ?? null);
        unset($data['mission_text'], $data['facilities_text'], $data['organization_structure_text']);

        foreach (['logo' => 'logo_path', 'hero_image' => 'hero_image_path', 'principal_photo' => 'principal_photo_path'] as $field => $column) {
            if ($request->hasFile($field)) {
                $oldPath = $profile->{$column};
                $data[$column] = $request->file($field)->store('school', 'public');
                if ($oldPath) Storage::disk('public')->delete($oldPath);
            }
            unset($data[$field]);
        }

        $profile->fill($data)->save();

        return to_route('admin.school-profile.edit')->with('success', 'Profil sekolah berhasil diperbarui.');
    }

    private function lines(?string $text): ?array
    {
        $items = array_values(array_filter(array_map('trim', preg_split('/\R/', $text ?? ''))));

        return $items ?: null;
    }
}
