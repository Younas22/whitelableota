<?php
// routes/admin.php  (prefix: /admin, middleware: web)

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SystemUpdateController;
use App\Http\Controllers\Admin\UserController;

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard.index');

    // Settings
    Route::prefix('settings')->name('admin.settings.')->group(function () {
        Route::get('/website', [SettingController::class, 'website'])->name('website');
        Route::post('/website', [SettingController::class, 'updateWebsite'])->name('website.update');
        Route::get('/email', [SettingController::class, 'email'])->name('email');
        Route::post('/email', [SettingController::class, 'updateEmail'])->name('email.update');
        
        // Email settings routes mein add karo
        Route::post('/settings/email/test-connection', [SettingController::class, 'testEmailConnection'])->name('email.test-connection');
        Route::post('/settings/email/send-test', [SettingController::class, 'sendTestEmail'])->name('email.send-test');

        // White / blue logo per spot (Administrators only — path maps to no module)
        Route::post('/logo-spot', [SettingController::class, 'logoSpot'])->name('logo-spot');

        // Database updates (Administrators only — path maps to no module)
        Route::post('/updates/migrate',   [SystemUpdateController::class, 'migrate'])->name('updates.migrate');
        Route::post('/updates/mark-done', [SystemUpdateController::class, 'markDone'])->name('updates.mark-done');
        Route::post('/updates/seed',      [SystemUpdateController::class, 'seed'])->name('updates.seed');
    });

    // ── Team users & roles (module "users" — see config/admin_modules.php) ──
    Route::post('users/{user}/status', [UserController::class, 'toggleStatus'])->name('admin.users.status');
    Route::resource('users', UserController::class)->except(['show'])->names('admin.users');
    Route::resource('roles', RoleController::class)->except(['show'])->names('admin.roles');
});

// Blog & Category routes — accessible to admin, agent, AND blog_editor
Route::middleware(['auth', 'blog.access'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::prefix('content')->name('admin.content.')->group(function () {

        Route::prefix('blog')->name('blog.')->group(function () {
            Route::get('/', [BlogController::class, 'index'])->name('index');
            Route::get('/create', [BlogController::class, 'create'])->name('create');
            Route::post('/', [BlogController::class, 'store'])->name('store');
            Route::post('/upload-image', [BlogController::class, 'uploadImage'])->name('upload-image');
            Route::get('/{post}', [BlogController::class, 'show'])->name('show');
            Route::get('/{post}/edit', [BlogController::class, 'edit'])->name('edit');
            Route::patch('/{post}', [BlogController::class, 'update'])->name('update');
            Route::delete('/{post}', [BlogController::class, 'destroy'])->name('destroy');
            Route::post('/{post}/publish', [BlogController::class, 'publish'])->name('publish');
            Route::post('/{post}/cancel-schedule', [BlogController::class, 'cancelSchedule'])->name('cancel-schedule');
            Route::post('/{post}/duplicate', [BlogController::class, 'duplicate'])->name('duplicate');
        });

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [BlogController::class, 'getCategories'])->name('index');
            Route::post('/', [BlogController::class, 'storeCategory'])->name('store');
            Route::post('/update-order', [BlogController::class, 'updateCategoryOrder'])->name('update-order');
            Route::get('/{category}', [BlogController::class, 'getCategory'])->name('show');
            Route::put('/{category}', [BlogController::class, 'updateCategory'])->name('update');
            Route::delete('/{category}', [BlogController::class, 'deleteCategory'])->name('destroy');
            Route::post('/{category}/toggle-status', [BlogController::class, 'toggleCategoryStatus'])->name('toggle-status');
        });

    });
});