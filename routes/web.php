<?php

use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\Admin\LeaderController;
use App\Http\Controllers\Admin\TeacherController;



Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita/{slug}', [HomeController::class, 'showNews'])->name('news.show');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery.public');

Route::get('/pimpinan-madrasah', [HomeController::class, 'leaders'])->name('leaders.public');
Route::get('/dewan-guru', [HomeController::class, 'teachers'])->name('teachers.public');

Route::get('/pimpinan', [HomeController::class, 'leaders'])
    ->name('leaders.public');


//
// 👇 TAMBAHKAN INI
//
Route::get('/dashboard', function () {
    // setelah login, arahkan ke dashboard admin
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');
//
// 👆 SAMPAI SINI
//

// Route::middleware(['auth', 'admin'])
//     ->prefix('admin')
//     ->name('admin.')
//     ->group(function () {
//         Route::view('/', 'admin.dashboard')->name('dashboard');

//         Route::resource('news', NewsController::class)->except(['show']);
//         Route::resource('gallery', GalleryController::class)->except(['show']);

//         Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
//         Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');

//         Route::resource('users', UserController::class)->except(['show']);
//     });

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard bisa diakses semua user yang login
        Route::view('/', 'admin.dashboard')->name('dashboard');

        // NEWS & GALLERY → boleh untuk semua user login (kontributor + admin)
        Route::resource('news', NewsController::class)->except(['show']);
        Route::resource('gallery', GalleryController::class)->except(['show']);

        // ROUTE KHUSUS ADMIN SAJA
        Route::middleware('admin')->group(function () {
            Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');

            Route::resource('users', UserController::class)->except(['show']);

            Route::resource('leaders', LeaderController::class)->except(['show']);
            Route::resource('teachers', TeacherController::class)->except(['show']);
        });
    });



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


require __DIR__.'/auth.php';
