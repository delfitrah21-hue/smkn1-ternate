<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminContactController extends Controller
{
    public function index(): View
    {
        return view('admin.contacts.index', ['contacts' => Contact::query()->latest()->paginate(20)]);
    }

    public function show(Contact $contact): View
    {
        return view('admin.contacts.show', compact('contact'));
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'in_progress', 'handled'])],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $data['handled_at'] = $data['status'] === 'handled' ? ($contact->handled_at ?? now()) : null;
        $contact->update($data);

        return to_route('admin.contacts.show', $contact)->with('success', 'Status pesan berhasil diperbarui.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return to_route('admin.contacts.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
