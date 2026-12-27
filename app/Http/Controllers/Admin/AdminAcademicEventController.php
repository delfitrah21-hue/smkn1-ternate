<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAcademicEventController extends Controller
{
    public function index(): View
    {
        return view('admin.academic-events.index', ['events' => AcademicEvent::query()->orderByDesc('starts_at')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.academic-events.form', ['event' => new AcademicEvent()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['is_public'] = $request->boolean('is_public');
        AcademicEvent::query()->create($data);

        return to_route('admin.academic-events.index')->with('success', 'Agenda akademik berhasil dibuat.');
    }

    public function edit(AcademicEvent $academic_event): View
    {
        return view('admin.academic-events.form', ['event' => $academic_event]);
    }

    public function update(Request $request, AcademicEvent $academic_event): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['is_public'] = $request->boolean('is_public');
        $academic_event->update($data);

        return to_route('admin.academic-events.index')->with('success', 'Agenda akademik berhasil diperbarui.');
    }

    public function destroy(AcademicEvent $academic_event): RedirectResponse
    {
        $academic_event->delete();

        return to_route('admin.academic-events.index')->with('success', 'Agenda akademik berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category' => ['nullable', 'string', 'max:80'],
            'academic_year' => ['required', 'string', 'max:20'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:255'],
        ];
    }
}
