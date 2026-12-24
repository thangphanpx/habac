@extends('layouts.admin')
@section('title', 'Tài khoản của tôi')

@section('head')
<x-admin.head title="Tài khoản của tôi" lead="Tên, email và mật khẩu dùng để đăng nhập trang quản trị." />
@endsection

@section('content')
@php($user = auth()->user())
<div class="split">
<section class="block"><div class="block-head"><h2>Thông tin</h2></div><dl class="facts"><dt>Họ tên</dt><dd>{{ $user->name }}</dd><dt>Email</dt><dd>{{ $user->email }}</dd><dt>Quyền</dt><dd>{{ \App\Support\Roles::label($user->role) }}</dd></dl></section>
<section class="block"><div class="block-head"><h2>Đổi mật khẩu</h2></div>
<form class="fields" method="post" action="/admin/account/password">
@csrf @method('PUT')
<x-admin.field name="current_password" type="password" label="Mật khẩu hiện tại" required autocomplete="current-password" />
<x-admin.field name="password" type="password" label="Mật khẩu mới" required minlength="10" maxlength="200" autocomplete="new-password" hint="Ít nhất 10 ký tự. Các máy khác đang đăng nhập sẽ bị thoát." />
<x-admin.field name="password_confirmation" type="password" label="Nhập lại mật khẩu mới" required minlength="10" maxlength="200" autocomplete="new-password" />
<div class="actions"><button class="btn">Đổi mật khẩu</button></div>
</form></section>
</div>
@endsection
