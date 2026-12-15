<?php

use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CompanyDetailsController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\PageSeoController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/', 'middleware' => ['auth', 'is_admin']], function () {

    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'adminHome'])->name('admin.dashboard');

    Route::get('/profile', [AdminProfileController::class, 'index'])->name('admin.profile');
    Route::post('/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');

    // Category crud
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/parent-categories', [CategoryController::class, 'parentCategories'])->name('parent.categories');
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])->name('category.edit');
    Route::post('/category-update', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category/{id}', [CategoryController::class, 'delete'])->name('category.delete');
    Route::post('/category-status', [CategoryController::class, 'toggleStatus'])->name('category.toggleStatus');

    // Company Details
    Route::get('/company-details', [CompanyDetailsController::class, 'index'])->name('companyDetails');
    Route::post('/company-details', [CompanyDetailsController::class, 'update'])->name('companyDetails.update');

    // Page SEO
    Route::get('/page-seo', [PageSeoController::class, 'index'])->name('page-seo.index');
    Route::post('/page-seo/update', [PageSeoController::class, 'update'])->name('page-seo.update');
    Route::get('/page-seo/{id}/edit', [PageSeoController::class, 'edit'])->name('page-seo.edit');

    // Locations CRUD
    Route::get('/location', [LocationController::class, 'index'])->name('location.index');
    Route::post('/location', [LocationController::class, 'store'])->name('location.store');
    Route::get('/location/{id}/edit', [LocationController::class, 'edit'])->name('location.edit');
    Route::post('/location-update', [LocationController::class, 'update'])->name('location.update');
    Route::delete('/location/{id}', [LocationController::class, 'delete'])->name('location.delete');
    Route::post('/location-status', [LocationController::class, 'toggleStatus'])->name('location.toggleStatus');

    // Menu Items CRUD
    Route::get('/menu-item', [MenuItemController::class, 'index'])->name('menuItem.index');
    Route::post('/menu-item', [MenuItemController::class, 'store'])->name('menuItem.store');
    Route::get('/menu-item/{id}/edit', [MenuItemController::class, 'edit'])->name('menuItem.edit');
    Route::post('/menu-item-update', [MenuItemController::class, 'update'])->name('menuItem.update');
    Route::delete('/menu-item/{id}', [MenuItemController::class, 'delete'])->name('menuItem.delete');
    Route::post('/menu-item-status', [MenuItemController::class, 'toggleStatus'])->name('menuItem.toggleStatus');

    // Offers CRUD
    Route::get('/offer', [OfferController::class, 'index'])->name('offer.index');
    Route::post('/offer', [OfferController::class, 'store'])->name('offer.store');
    Route::get('/offer/{id}/edit', [OfferController::class, 'edit'])->name('offer.edit');
    Route::post('/offer-update', [OfferController::class, 'update'])->name('offer.update');
    Route::delete('/offer/{id}', [OfferController::class, 'delete'])->name('offer.delete');
    Route::post('/offer-status', [OfferController::class, 'toggleStatus'])->name('offer.toggleStatus');

    // Testimonials CRUD
    Route::get('/testimonial', [TestimonialController::class, 'index'])->name('testimonial.index');
    Route::post('/testimonial', [TestimonialController::class, 'store'])->name('testimonial.store');
    Route::get('/testimonial/{id}/edit', [TestimonialController::class, 'edit'])->name('testimonial.edit');
    Route::post('/testimonial-update', [TestimonialController::class, 'update'])->name('testimonial.update');
    Route::delete('/testimonial/{id}', [TestimonialController::class, 'delete'])->name('testimonial.delete');
    Route::post('/testimonial-status', [TestimonialController::class, 'toggleStatus'])->name('testimonial.toggleStatus');

    // Newsletter Subscribers
    Route::get('/subscriber', [SubscriberController::class, 'index'])->name('subscriber.index');
    Route::get('/subscriber/{id}/edit', [SubscriberController::class, 'edit'])->name('subscriber.edit');
    Route::post('/subscriber-update', [SubscriberController::class, 'update'])->name('subscriber.update');
    Route::delete('/subscriber/{id}', [SubscriberController::class, 'delete'])->name('subscriber.delete');
    Route::post('/subscriber-status', [SubscriberController::class, 'toggleStatus'])->name('subscriber.toggleStatus');

    // Contact Messages
    Route::get('/contact-message', [ContactMessageController::class, 'index'])->name('contactMessage.index');
    Route::get('/contact-message/{id}/edit', [ContactMessageController::class, 'edit'])->name('contactMessage.edit');
    Route::delete('/contact-message/{id}', [ContactMessageController::class, 'delete'])->name('contactMessage.delete');
    Route::post('/contact-message-status', [ContactMessageController::class, 'toggleStatus'])->name('contactMessage.toggleStatus');
});