<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\User;
use App\Support\Roles;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        foreach (Roles::PERMISSIONS as $permission) {
            Gate::define($permission, fn (User $user) => $user->hasPermission($permission));
        }

        RateLimiter::for('contact', fn (Request $request) => Limit::perMinutes(10, 5)->by($request->ip())
            ->response(fn () => redirect(lurl('/lien-he').'#lien-he-form')->withInput()
                ->withErrors(['form' => __('Bạn gửi quá nhanh, vui lòng thử lại sau ít phút hoặc gọi điện trực tiếp.')])));

        RateLimiter::for('assistant', fn (Request $request) => Limit::perDay(config('services.assistant.daily_limit'))->by($request->user()->id)
            ->response(fn () => response()->json(['message' => 'Bạn đã dùng hết số lệnh cho trợ lý trong 24 giờ. Hãy quay lại sau.'], 429)));

        // Thông tin công ty dùng ở header/footer và vài trang; chỉ truy vấn một lần mỗi request.
        View::composer(['layouts.site', 'site.*', 'errors::404'], function ($view) {
            $site = per_request('settings', fn () => Setting::values());
            if (app()->getLocale() === 'en') {
                foreach (['company', 'address'] as $key) {
                    $site[$key] = $site["{$key}_en"] ?: $site[$key];
                }
            }
            $view->with('site', $site);
        });
    }
}
