@extends('layouts.admin')
@section('title', 'Người dùng')

@section('content')
@php($roles = \App\Support\Roles::ROLES)
<h1>Người dùng &amp; phân quyền</h1>
<div class="card"><table>
<thead><tr><th>Người dùng</th><th>Vai trò</th><th>Trạng thái</th><th>Đặt lại mật khẩu</th><th></th></tr></thead>
<tbody>
@foreach ($users as $account)
@php($isSelf = $account->is(auth()->user()))
<tr>
<td colspan="4">
<form class="actions" method="post" action="/admin/users/{{ $account->id }}" id="user-{{ $account->id }}">
@csrf @method('PUT')
<span><input name="name" value="{{ $account->name }}" aria-label="Họ tên" required maxlength="100"><div class="muted">{{ $account->email }}</div></span>
<select name="role" aria-label="Vai trò" @disabled($isSelf)>@foreach ($roles as $key => $role)<option value="{{ $key }}" @selected($account->role === $key)>{{ $role['label'] }}</option>@endforeach</select>
@if ($isSelf)<input type="hidden" name="role" value="{{ $account->role }}"><input type="hidden" name="active" value="1">@endif
<label class="field inline"><input type="checkbox" name="active" value="1" @checked($account->active) @disabled($isSelf)>Hoạt động</label>
<input type="password" name="password" placeholder="Mật khẩu mới (tùy chọn)" minlength="10" autocomplete="new-password" aria-label="Mật khẩu mới">
<button class="btn small">Lưu</button>
</form>
</td>
<td>@unless ($isSelf)<form method="post" action="/admin/users/{{ $account->id }}" onsubmit="return confirm('Xóa tài khoản {{ $account->email }}?')">@csrf @method('DELETE')<button class="btn danger small">Xóa</button></form>@endunless</td>
</tr>
@endforeach
</tbody>
</table></div>

<form class="card form-grid" method="post" action="/admin/users">
@csrf
<h2>Thêm người dùng</h2>
<label class="field">Họ tên<input name="name" required maxlength="100" value="{{ old('name') }}"></label>
<label class="field">Email<input name="email" type="email" required autocomplete="off" value="{{ old('email') }}"></label>
<label class="field">Mật khẩu ban đầu<input name="password" type="password" minlength="10" required autocomplete="new-password"><small>Ít nhất 10 ký tự. Người dùng nên đổi sau khi đăng nhập.</small></label>
<label class="field">Vai trò<select name="role">@foreach ($roles as $key => $role)<option value="{{ $key }}" @selected(old('role', 'editor') === $key)>{{ $role['label'] }}</option>@endforeach</select></label>
<p class="muted">Quản trị viên: toàn quyền. Biên tập nội dung: dịch vụ, thiết bị, công trình, ảnh. Chăm sóc khách hàng: yêu cầu tư vấn.</p>
<div class="actions"><button class="btn">Tạo tài khoản</button></div>
</form>
@endsection
