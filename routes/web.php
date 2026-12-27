<?php

use App\Http\Controllers\Website\WebsiteController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminDepartmentController;
use App\Http\Controllers\Admin\AdminTeacherController;
use App\Http\Controllers\Admin\AdminAnnouncementController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminSchoolProfileController;
use App\Http\Controllers\Admin\AdminPpdbController;
use App\Http\Controllers\Admin\AdminAcademicEventController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminOrganizationPositionController;
use Illuminate\Support\Facades\Route;

Route::controller(WebsiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profile')->name('profile');
    Route::get('/struktur-organisasi', 'organizationChart')->name('organization-chart');
    Route::get('/guru/{teacher}', 'teacherDetail')->name('teachers.show');
    Route::get('/program-keahlian', 'departments')->name('departments.index');
    Route::get('/program-keahlian/{department:slug}', 'department')->name('departments.show');
    Route::get('/berita', 'news')->name('news.index');
    Route::get('/berita/{news:slug}', 'newsDetail')->name('news.show');
    Route::get('/galeri', 'gallery')->name('gallery.index');
    Route::get('/galeri/{gallery}', 'galleryDetail')->name('gallery.show');
    Route::get('/akademik', 'academic')->name('academic.index');
    Route::get('/ppdb', 'ppdb')->name('ppdb');
    Route::get('/kontak', 'contact')->name('contact.create');
    Route::post('/kontak', 'sendContact')->middleware('throttle:5,1')->name('contact.store');
});

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:5,1')->name('admin.login.store');
Route::get('/login', fn () => to_route('admin.login'))->name('login');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
    Route::resource('news', AdminNewsController::class)->except(['show']);
    Route::resource('departments', AdminDepartmentController::class)->except(['show']);
    Route::resource('teachers', AdminTeacherController::class)->except(['show']);
    Route::post('/organization-positions/susun', [AdminOrganizationPositionController::class, 'reorder'])->name('organization-positions.reorder');
    Route::resource('organization-positions', AdminOrganizationPositionController::class)->except(['show']);
    Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
    Route::resource('galleries', AdminGalleryController::class)->except(['show']);
    Route::get('/school-profile', [AdminSchoolProfileController::class, 'edit'])->name('school-profile.edit');
    Route::put('/school-profile', [AdminSchoolProfileController::class, 'update'])->name('school-profile.update');
    Route::resource('ppdb', AdminPpdbController::class)->except(['show']);
    Route::resource('academic-events', AdminAcademicEventController::class)->except(['show']);
    Route::resource('contacts', AdminContactController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::resource('settings', AdminSettingController::class)->except(['show']);
});
