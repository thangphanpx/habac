<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 10;

    private const LOCK_SECONDS = 900;

    public function show(): View
    {
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => ['required', 'string', 'max:160'], 'password' => ['required', 'string', 'max:200']]);
        $email = strtolower($credentials['email']);
        $key = "login|{$email}|{$request->ip()}";

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);

            return back()->onlyInput('email')->withErrors(['email' => "Đăng nhập sai quá nhiều lần, thử lại sau {$minutes} phút."]);
        }
        if (! Auth::attempt(['email' => $email, 'password' => $credentials['password'], 'active' => true])) {
            RateLimiter::hit($key, self::LOCK_SECONDS);

            return back()->onlyInput('email')->withErrors(['email' => 'Email hoặc mật khẩu không đúng.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
