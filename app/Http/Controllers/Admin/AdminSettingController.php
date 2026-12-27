<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminSettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', ['settings' => Setting::query()->orderBy('group')->orderBy('key')->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.settings.form', ['setting' => new Setting()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['is_public'] = $request->boolean('is_public');
        Setting::query()->create($data);

        return to_route('admin.settings.index')->with('success', 'Pengaturan berhasil dibuat.');
    }

    public function edit(Setting $setting): View
    {
        return view('admin.settings.form', compact('setting'));
    }

    public function update(Request $request, Setting $setting): RedirectResponse
    {
        $data = $request->validate($this->rules($setting));
        $data['is_public'] = $request->boolean('is_public');
        $setting->update($data);

        return to_route('admin.settings.index')->with('success', 'Pengaturan berhasil diperbarui.');
    }

    public function destroy(Setting $setting): RedirectResponse
    {
        $setting->delete();

        return to_route('admin.settings.index')->with('success', 'Pengaturan berhasil dihapus.');
    }

    private function rules(?Setting $setting = null): array
    {
        $valueRules = ['nullable', 'string', 'max:30000'];
        $type = request()->input('type');
        if ($type === 'url') $valueRules[] = 'url:http,https';
        if ($type === 'email') $valueRules[] = 'email';
        if ($type === 'boolean') $valueRules[] = Rule::in(['0', '1', 'true', 'false']);
        if ($type === 'integer') $valueRules[] = 'integer';
        if ($type === 'json') $valueRules[] = 'json';

        return [
            'key' => ['required', 'string', 'max:120', Rule::unique('settings', 'key')->ignore($setting?->id)],
            'value' => $valueRules,
            'type' => ['required', Rule::in(['text', 'url', 'email', 'boolean', 'integer', 'json'])],
            'group' => ['required', 'string', 'max:60'],
            'is_public' => ['sometimes', 'boolean'],
        ];
    }
}
