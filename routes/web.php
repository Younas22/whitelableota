<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SitemapController;

// Admin login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/signin', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('admin.signin.post');

// Public pages
Route::get('/', [PagesController::class, 'home'])->name('home');
Route::get('/contact', [PagesController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');
Route::get('/blogs', [PagesController::class, 'blog'])->name('blog');
Route::post('/blog/load-more', [PagesController::class, 'loadMore'])->name('blog.load-more');

// Contact messages (admin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/contacts', [ContactController::class, 'index'])->name('admin.contacts.index');
    Route::get('/admin/contacts/export', [ContactController::class, 'export'])->name('admin.contacts.export');
    Route::get('/admin/contacts/{contact}', [ContactController::class, 'show'])->whereNumber('contact')->name('admin.contacts.show');
    Route::patch('/admin/contacts/{contact}/status', [ContactController::class, 'updateStatus'])->name('admin.contacts.status');
    Route::patch('/admin/contacts/{contact}/meta', [ContactController::class, 'updateMeta'])->name('admin.contacts.meta');
    Route::post('/admin/contacts/{contact}/reply', [ContactController::class, 'reply'])->middleware('throttle:20,1')->name('admin.contacts.reply');
    Route::delete('/admin/contacts/{contact}', [ContactController::class, 'destroy'])->name('admin.contacts.destroy');

    Route::post('/admin/contacts/bulk-status', [ContactController::class, 'bulkUpdateStatus'])->name('admin.contacts.bulk-status');
    Route::post('/admin/contacts/bulk-archive', [ContactController::class, 'bulkArchive'])->name('admin.contacts.bulk-archive');
    Route::post('/admin/contacts/bulk-delete', [ContactController::class, 'bulkDelete'])->name('admin.contacts.bulk-delete');
});

// SEO
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Blog detail — keep LAST (catch-all slug)
Route::get('/{slug}', [PagesController::class, 'blogdetail'])->name('blog.details');
