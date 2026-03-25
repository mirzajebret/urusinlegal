<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Models\Post;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ServicePageController;
use App\Http\Controllers\Admin\ServicePlanController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Middleware\EnsureUserIsAdmin;

Route::get('/', [PageController::class, 'landing'])->name('landing');

// TESTING
Route::get('/testing', function () {
    return view('testing'); // akan memanggil resources/views/testing.blade.php
});

Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');

Route::get('/layanan', [PageController::class, 'services'])->name('services.index');
// Route::get('/layanan/{servicePage:slug}', [PageController::class, 'serviceDetail'])->name('services.show');

// Static Service Pages (Temporary)
Route::prefix('layanan')->as('services.')->group(function () {
    Route::view('/pendirian-perusahaan', 'layanan.pendirian-perusahaan')->name('pendirian-perusahaan');
    Route::view('/pt', 'layanan.pt')->name('pt');
    Route::view('/pt-perorangan', 'layanan.pt-perorangan')->name('pt-perorangan');
    Route::view('/pt-persekutuan-modal', 'layanan.pt-persekutuan-modal')->name('pt-persekutuan-modal');
    Route::view('/cv', 'layanan.cv')->name('cv');
    Route::view('/firma', 'layanan.firma')->name('firma');
    Route::view('/persekutuan-perdata', 'layanan.persekutuan-perdata')->name('persekutuan-perdata');
    Route::view('/yayasan', 'layanan.yayasan')->name('yayasan');
    Route::view('/koperasi', 'layanan.koperasi')->name('koperasi');
    Route::view('/perkumpulan', 'layanan.perkumpulan')->name('perkumpulan');
    Route::view('/haki', 'layanan.haki')->name('haki');
    Route::view('/sertifikasi', 'layanan.sertifikasi')->name('sertifikasi');
});

Route::get('/artikel', [PostController::class, 'index'])->name('posts.index');
Route::get('/artikel/{post:slug}', [PostController::class, 'show'])->name('posts.show');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Admin Routes
Route::prefix('admin')
    ->middleware(['auth', EnsureUserIsAdmin::class])
    ->as('admin.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::resource('/users', UserController::class);
        Route::resource('/posts', \App\Http\Controllers\Admin\PostController::class);
        Route::resource('/categories', \App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('/services', ServicePageController::class);
        Route::resource('services.plans', ServicePlanController::class)->shallow();
        
        // Settings routes
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/settings/export', [SettingController::class, 'exportContent'])->name('settings.export');
        Route::post('/settings/import', [SettingController::class, 'importContent'])->name('settings.import');
        Route::post('/settings/reset', [SettingController::class, 'resetToDefault'])->name('settings.reset');
    });

Route::get('/sitemap.xml', function () {
    $sitemap = Sitemap::create()
        ->add(Url::create(route('landing'))->setPriority(1.0)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
        ->add(Url::create(route('services.index'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
        ->add(Url::create(route('about'))->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
        ->add(Url::create(route('posts.index'))->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY));
        
    // Add all specific service routes to sitemap
    $serviceRoutes = [
        'services.pendirian-perusahaan', 'services.pt', 'services.pt-perorangan', 
        'services.pt-persekutuan-modal', 'services.cv', 'services.firma', 
        'services.persekutuan-perdata', 'services.yayasan', 'services.koperasi', 
        'services.perkumpulan', 'services.haki'
    ];

    foreach ($serviceRoutes as $routeName) {
        if (Route::has($routeName)) {
            $sitemap->add(Url::create(route($routeName))->setPriority(0.7)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY));
        }
    }

    Post::whereNotNull('published_at')->get()->each(function (Post $post) use ($sitemap) {
        $sitemap->add(
            Url::create(route('posts.show', $post))
                ->setLastModificationDate($post->updated_at)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_YEARLY)
                ->setPriority(0.6)
        );
    });

    return $sitemap;
});

require __DIR__.'/auth.php';
