<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/admin.php';

Route::get('/clear', function () {
    Auth::logout();
    session()->flush();
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    return "Cleared!";
});

Route::fallback(function () {
    return redirect('/');
});

// Only login/logout are enabled — register, password reset,
// email verification and password confirm are disabled.
Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => false,
    'confirm' => false,
]);

Route::get('/', [FrontendController::class, 'index'])->name('frontend.home');

Route::get('/menu', [FrontendController::class, 'menu'])->name('frontend.menu');
Route::get('/menu/{menuItem:slug}', [FrontendController::class, 'menuItem'])->name('frontend.menu.show');
Route::get('/shop', fn () => redirect()->route('frontend.menu'));

Route::get('/locations', [FrontendController::class, 'locations'])->name('frontend.locations');
Route::get('/locations/{location:slug}', [FrontendController::class, 'location'])->name('frontend.location.show');

Route::get('/about', [FrontendController::class, 'about'])->name('frontend.about');
Route::get('/offers', [FrontendController::class, 'offers'])->name('frontend.offers');
Route::get('/franchising', [FrontendController::class, 'franchising'])->name('frontend.franchising');

Route::get('/contact', [FrontendController::class, 'contact'])->name('frontend.contact');
Route::post('/contact', [FrontendController::class, 'contactStore'])->name('frontend.contact.store');
Route::post('/newsletter', [FrontendController::class, 'newsletterStore'])->name('frontend.newsletter.store');

Route::get('/privacy-policy', [FrontendController::class, 'privacy'])->name('frontend.privacy');
Route::get('/terms', [FrontendController::class, 'terms'])->name('frontend.terms');

Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

Route::group(['prefix' => 'user/', 'middleware' => ['auth', 'is_user']], function () {
    Route::get('/dashboard', [HomeController::class, 'userHome'])->name('user.dashboard');
});
