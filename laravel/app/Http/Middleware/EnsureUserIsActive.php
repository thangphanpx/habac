<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Tài khoản bị khóa sẽ bị đăng xuất ngay ở request kế tiếp. */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->active) {
            return $next($request);
        }
        Auth::logout();
        $request->session()->invalidate();

        return redirect()->route('admin.login')->withErrors(['email' => 'Tài khoản đã bị khóa.']);
    }
}
