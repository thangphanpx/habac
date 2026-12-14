<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Đường dẫn bắt đầu bằng /en là bản tiếng Anh; mọi đường dẫn khác là tiếng Việt. Đặt cả hai vế để locale không dính lại từ request trước. */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($request->is('en', 'en/*') ? 'en' : 'vi');

        return $next($request);
    }
}
