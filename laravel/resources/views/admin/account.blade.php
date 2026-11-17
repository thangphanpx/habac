@extends('layouts.admin')
@section('title', 'Tài khoản của tôi')

@section('content')
@php($user = auth()->user())
<h1>Tài khoản của tôi</h1>
<div class="card"><p><strong>{{ $user->name }}</strong> · {{ $user->email }}</p><p class="muted">Vai trò: {{ \App\Support\Roles::label($user->role) }}</p></div>
<form class="card form-grid" method="post" action="/admin/account/password">
@csrf @method('PUT')
<h2>Đổi mật khẩu</h2>
<label class="field">Mật khẩu hiện tại<input name="current" type="password" autocomplete="current-password" required></label>
<label class="field">Mật khẩu mới<input name="password" type="password" autocomplete="new-password" minlength="10" required><small>Ít nhất 10 ký tự.</small></label>
<label class="field">Nhập lại mật khẩu mới<input name="password_confirmation" type="password" autocomplete="new-password" minlength="10" required></label>
<div class="actions"><button class="btn">Đổi mật khẩu</button></div>
</form>
@endsection
