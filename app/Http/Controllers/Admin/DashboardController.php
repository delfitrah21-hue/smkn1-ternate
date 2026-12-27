<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicEvent;
use App\Models\Announcement;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Teacher;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            ['label' => 'Berita', 'value' => News::query()->count(), 'icon' => '01'],
            ['label' => 'Program keahlian', 'value' => Department::query()->count(), 'icon' => '02'],
            ['label' => 'Guru & tendik', 'value' => Teacher::query()->count(), 'icon' => '03'],
            ['label' => 'Foto & video', 'value' => Gallery::query()->count(), 'icon' => '04'],
            ['label' => 'Pengumuman', 'value' => Announcement::query()->count(), 'icon' => '05'],
            ['label' => 'Pesan masuk', 'value' => Contact::query()->where('status', 'new')->count(), 'icon' => '06'],
            ['label' => 'Agenda akademik', 'value' => AcademicEvent::query()->count(), 'icon' => '07'],
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentNews' => News::query()->latest()->limit(5)->get(),
            'newContacts' => Contact::query()->where('status', 'new')->latest()->limit(5)->get(),
        ]);
    }
}
