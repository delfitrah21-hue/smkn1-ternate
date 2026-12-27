<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PpdbInformation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminPpdbController extends Controller
{
    public function index(): View
    {
        return view('admin.ppdb.index', ['items' => PpdbInformation::query()->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.ppdb.form', ['item' => new PpdbInformation()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['author_id'] = Auth::id();
        $data['requirements'] = $this->lines($data['requirements_text'] ?? null);
        $data['procedure'] = $this->lines($data['procedure_text'] ?? null);
        $data['schedule'] = $this->lines($data['schedule_text'] ?? null);
        $data['is_active'] = $request->boolean('is_active') && $data['status'] === 'published';
        unset($data['requirements_text'], $data['procedure_text'], $data['schedule_text']);
        PpdbInformation::query()->create($data);

        return to_route('admin.ppdb.index')->with('success', 'Informasi PPDB berhasil dibuat.');
    }

    public function edit(PpdbInformation $ppdb): View
    {
        return view('admin.ppdb.form', ['item' => $ppdb]);
    }

    public function update(Request $request, PpdbInformation $ppdb): RedirectResponse
    {
        $data = $request->validate($this->rules($ppdb));
        $data['requirements'] = $this->lines($data['requirements_text'] ?? null);
        $data['procedure'] = $this->lines($data['procedure_text'] ?? null);
        $data['schedule'] = $this->lines($data['schedule_text'] ?? null);
        $data['is_active'] = $request->boolean('is_active') && $data['status'] === 'published';
        unset($data['requirements_text'], $data['procedure_text'], $data['schedule_text']);
        $ppdb->update($data);

        return to_route('admin.ppdb.index')->with('success', 'Informasi PPDB berhasil diperbarui.');
    }

    public function destroy(PpdbInformation $ppdb): RedirectResponse
    {
        $ppdb->delete();

        return to_route('admin.ppdb.index')->with('success', 'Informasi PPDB berhasil dihapus.');
    }

    private function rules(?PpdbInformation $item = null): array
    {
        return [
            'academic_year' => ['required', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:20000'],
            'requirements_text' => ['nullable', 'string', 'max:10000'],
            'procedure_text' => ['nullable', 'string', 'max:10000'],
            'schedule_text' => ['nullable', 'string', 'max:10000'],
            'registration_url' => ['nullable', 'url:http,https', 'max:2048'],
            'registration_opens_at' => ['nullable', 'date'],
            'registration_closes_at' => ['nullable', 'date', 'after_or_equal:registration_opens_at'],
            'announcement_at' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ];
    }

    private function lines(?string $text): ?array
    {
        $items = array_values(array_filter(array_map('trim', preg_split('/\R/', $text ?? ''))));

        return $items ?: null;
    }
}
