<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\AcademicEvent;
use App\Models\Announcement;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Gallery;
use App\Models\News;
use App\Models\PpdbInformation;
use App\Models\SchoolProfile;
use App\Models\Setting;
use App\Models\Teacher;
use App\Models\OrganizationPosition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function home(): View
    {
        $profile = SchoolProfile::query()->first();
        $departments = Department::query()->where('is_active', true)->orderBy('sort_order')->limit(6)->get();
        $news = News::query()->where('status', 'published')->whereNotNull('published_at')
            ->where('published_at', '<=', now())->latest('published_at')->limit(6)->get();
        $announcements = Announcement::query()->where('status', 'published')
            ->where(function ($query) { $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()); })
            ->where(function ($query) { $query->whereNull('ends_at')->orWhere('ends_at', '>=', now()); })
            ->latest('published_at')->limit(3)->get();
        $galleries = Gallery::query()->where('is_published', true)->latest('event_date')->limit(4)->get();

        return view('website.home', compact('profile', 'departments', 'news', 'announcements', 'galleries'));
    }

    public function profile(): View
    {
        return view('website.profile', [
            'profile' => SchoolProfile::query()->first(),
            'teachers' => \App\Models\Teacher::query()->where('is_active', true)->orderBy('sort_order')->limit(8)->get(),
        ]);
    }

    public function organizationChart(): View
    {
        $positions = OrganizationPosition::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->with('activeChildren.activeChildren.activeChildren.activeChildren')
            ->orderBy('sort_order')->orderBy('title')->get();

        return view('website.organization-chart', [
            'profile' => SchoolProfile::query()->first(),
            'positions' => $positions,
            'programLeaders' => Teacher::query()
                ->with('department')
                ->where('is_active', true)
                ->where('position', 'like', '%Ketua Program Keahlian%')
                ->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function teacherDetail(Teacher $teacher): View
    {
        abort_unless($teacher->is_active, 404);
        $teacher->load('department');

        return view('website.teachers.show', compact('teacher'));
    }

    public function departments(): View
    {
        return view('website.departments.index', [
            'departments' => Department::query()->where('is_active', true)->orderBy('sort_order')->paginate(9),
        ]);
    }

    public function department(Department $department): View
    {
        abort_unless($department->is_active, 404);

        return view('website.departments.show', compact('department'));
    }

    public function news(): View
    {
        return view('website.news.index', [
            'news' => News::query()->where('status', 'published')->whereNotNull('published_at')
                ->where('published_at', '<=', now())->latest('published_at')->paginate(9),
            'announcements' => Announcement::query()->where('status', 'published')
                ->where(function ($query) { $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()); })
                ->where(function ($query) { $query->whereNull('ends_at')->orWhere('ends_at', '>=', now()); })
                ->latest('published_at')->limit(5)->get(),
        ]);
    }

    public function newsDetail(News $news): View
    {
        abort_unless($news->status === 'published' && $news->published_at && $news->published_at->isPast(), 404);

        return view('website.news.show', compact('news'));
    }

    public function gallery(): View
    {
        return view('website.gallery.index', [
            'galleries' => Gallery::query()->with('news')->where('is_published', true)->latest('event_date')->paginate(12),
        ]);
    }

    public function galleryDetail(Gallery $gallery): View
    {
        abort_unless($gallery->is_published, 404);

        $gallery->load(['news' => fn ($query) => $query->where('status', 'published')]);

        return view('website.gallery.show', compact('gallery'));
    }

    public function academic(): View
    {
        return view('website.academic.index', [
            'events' => AcademicEvent::query()->where('is_public', true)->orderBy('starts_at')->paginate(12),
        ]);
    }

    public function ppdb(): View
    {
        return view('website.ppdb.index', [
            'information' => PpdbInformation::query()->where('is_active', true)->where('status', 'published')->latest()->first(),
        ]);
    }

    public function contact(): View
    {
        return view('website.contact.create', [
            'profile' => SchoolProfile::query()->first(),
            'socialLinks' => Setting::query()->where('is_public', true)
                ->whereIn('key', ['instagram_url', 'facebook_url', 'youtube_url', 'tiktok_url'])
                ->pluck('value', 'key'),
        ]);
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        Contact::query()->create($validated);

        return to_route('contact.create')->with('success', 'Pesan Anda berhasil dikirim. Terima kasih telah menghubungi sekolah.');
    }
}
