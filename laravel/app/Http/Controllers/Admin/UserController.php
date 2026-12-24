<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Roles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users', ['users' => User::orderBy('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => strtolower((string) $request->input('email'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users')],
            'password' => ['required', 'string', 'min:10', 'max:200'],
            'role' => ['required', Rule::in(array_keys(Roles::ROLES))],
        ]);
        User::create($data);

        return back()->with('status', "Đã tạo tài khoản {$data['email']}.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'role' => ['required', Rule::in(array_keys(Roles::ROLES))],
            'password' => ['nullable', 'string', 'min:10', 'max:200'],
        ]);
        $data['active'] = $request->boolean('active');

        // Không tự hạ quyền/khóa chính mình => hệ thống luôn còn ít nhất một quản trị viên.
        // Mật khẩu của mình đổi ở "Tài khoản của tôi", nơi hỏi lại mật khẩu hiện tại.
        if ($user->is($request->user()) && ($data['role'] !== $user->role || ! $data['active'] || $request->filled('password'))) {
            return back()->withErrors(['user' => 'Không thể đổi quyền, khóa hoặc đặt lại mật khẩu của chính bạn ở đây.']);
        }
        $user->update(array_filter($data, fn ($value) => $value !== null));

        if ($request->filled('password') || ! $data['active']) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        return back()->with('status', "Đã lưu tài khoản {$user->email}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'Không thể xóa chính tài khoản của bạn.']);
        }
        $user->delete();

        return back()->with('status', "Đã xóa tài khoản {$user->email}.");
    }
}
