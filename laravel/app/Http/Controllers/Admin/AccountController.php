<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(): View
    {
        return view('admin.account');
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validate([
            // Phải tên là `current_password`: Laravel không ghi ô này vào session khi báo lỗi.
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:10', 'max:200', 'confirmed'],
        ], ['confirmed' => 'Hai lần nhập mật khẩu mới chưa giống nhau.'], ['current_password' => 'Mật khẩu hiện tại', 'password' => 'Mật khẩu mới']);
        $user = $request->user();
        $user->update(['password' => $data['password']]);
        // Đăng xuất các thiết bị khác, giữ phiên hiện tại.
        DB::table('sessions')->where('user_id', $user->id)->where('id', '<>', $request->session()->getId())->delete();

        return back()->with('status', 'Đã đổi mật khẩu. Các thiết bị khác đã bị đăng xuất.');
    }
}
