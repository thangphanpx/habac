<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\SiteController;
use App\Support\ContentTypes;
use Illuminate\Support\Facades\Route;

// Tiếng Việt ở gốc, tiếng Anh dưới /en với cùng đường dẫn (SetLocale chọn ngôn ngữ theo tiền tố).
foreach (['', 'en'] as $prefix) {
    Route::prefix($prefix)->controller(SiteController::class)->group(function () use ($prefix) {
        Route::get('/', 'home');
        Route::get('/gioi-thieu', 'about');
        Route::get('/dich-vu', 'services');
        // Hai dịch vụ của bản cũ nay nằm trong trang Công nghệ xử lý.
        Route::permanentRedirect('/dich-vu/xu-ly-nuoc-thai-sinh-hoat', "$prefix/cong-nghe");
        Route::permanentRedirect('/dich-vu/xu-ly-nuoc-thai-cong-nghiep', "$prefix/cong-nghe");
        Route::get('/dich-vu/{slug}', 'service')->where('slug', '[a-z0-9-]+');
        Route::get('/thiet-bi', 'products');
        Route::get('/thiet-bi/{slug}', 'product')->where('slug', '[a-z0-9-]+');
        Route::get('/cong-nghe', 'technology');
        Route::get('/du-an', 'projects');
        Route::get('/tin-tuc', 'posts');
        Route::get('/tin-tuc/{slug}', 'post')->where('slug', '[a-z0-9-]+');
        Route::get('/lien-he', 'contact');
        Route::post('/lien-he', 'storeInquiry')->middleware('throttle:contact');
    });
}

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'show'])->name('login')->middleware('guest');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('guest');
    Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'active'])->group(function () {
        Route::get('/', Admin\HomeController::class)->name('home');

        Route::middleware('can:inquiries')->controller(Admin\InquiryController::class)->group(function () {
            Route::get('inquiries', 'index')->name('inquiries');
            Route::put('inquiries/{inquiry}', 'update');
            Route::delete('inquiries/{inquiry}', 'destroy');
        });

        Route::middleware('can:content')->controller(Admin\PageController::class)->group(function () {
            Route::get('pages', 'index')->name('pages');
            Route::get('pages/{page}', 'edit');
            Route::put('pages/{page}', 'update');
        });

        // Lượt chờ đồng ý thuộc về lệnh đã tính, nên chỉ đếm lệnh mới.
        Route::prefix('assistant')->controller(Admin\AssistantController::class)->group(function () {
            Route::get('/', 'show');
            Route::post('/', 'send')->middleware('throttle:assistant');
            Route::post('decide', 'decide');
            Route::delete('/', 'destroy');
            Route::get('photos/{photo}', 'photo');
        });

        Route::get('lists', Admin\ListController::class)->middleware('can:content')->name('lists');

        Route::middleware('can:content')->controller(Admin\ContentController::class)
            ->whereIn('type', ContentTypes::slugs())->group(function () {
                Route::get('{type}', 'index')->name('content');
                Route::get('{type}/create', 'create');
                Route::post('{type}', 'store');
                Route::put('{type}/order', 'order');
                Route::get('{type}/{id}/edit', 'edit')->whereNumber('id');
                Route::put('{type}/{id}', 'update')->whereNumber('id');
                Route::put('{type}/{id}/published', 'publish')->whereNumber('id');
                Route::delete('{type}/{id}', 'destroy')->whereNumber('id');
            });

        Route::middleware('can:settings')->controller(Admin\SettingController::class)->group(function () {
            Route::get('settings', 'edit')->name('settings');
            Route::put('settings', 'update');
        });

        Route::middleware('can:users')->controller(Admin\UserController::class)->group(function () {
            Route::get('users', 'index')->name('users');
            Route::post('users', 'store');
            Route::put('users/{user}', 'update');
            Route::delete('users/{user}', 'destroy');
        });

        Route::get('account', [Admin\AccountController::class, 'edit'])->name('account');
        Route::put('account/password', [Admin\AccountController::class, 'password']);
    });
});

Route::fallback([SiteController::class, 'fallback']);
