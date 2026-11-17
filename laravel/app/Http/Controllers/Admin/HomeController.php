<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Chuyển tới mục đầu tiên mà vai trò hiện tại được phép dùng. */
class HomeController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user->hasPermission('inquiries')) {
            return redirect()->route('admin.inquiries');
        }
        if ($user->hasPermission('content')) {
            return redirect('/admin/services');
        }

        return redirect()->route('admin.account');
    }
}
