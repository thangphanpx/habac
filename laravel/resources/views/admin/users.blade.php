@extends('layouts.admin')
@section('title', 'Người dùng')

@section('head')
<x-admin.head title="Người dùng" lead="Những người đăng nhập được vào trang quản trị này. Khách xem website không thấy." />
@endsection

@section('content')
@php
    $can = ['admin' => 'làm được mọi việc', 'editor' => 'sửa nội dung website', 'support' => 'xử lý yêu cầu tư vấn'];
    $roles = [];
    foreach (\App\Support\Roles::ROLES as $key => $role) {
        $roles[$key] = "{$role['label']}: {$can[$key]}";
    }
@endphp
<div class="split has-form">
<section class="block"><div class="block-head"><h2>Tài khoản đang có</h2><span class="muted">{{ count($users) }} người</span></div>
@foreach ($users as $account)
@php
    $isSelf = $account->is(auth()->user());
    $sent = old('form') === "user-{$account->id}";
@endphp
<details class="user" @if ($sent) open @endif><summary><span><b>{{ $account->name }}</b>@if ($isSelf) <span class="tag">Bạn</span>@endif<br><small class="muted">{{ $account->email }}</small></span><span>{{ \App\Support\Roles::label($account->role) }}</span><span><span @class(['tag', 'done' => $account->active])>{{ $account->active ? 'Đang dùng' : 'Đã khóa' }}</span></span><span>Sửa</span></summary>
<div><form class="fields" method="post" action="/admin/users/{{ $account->id }}">
@csrf @method('PUT')<input type="hidden" name="form" value="user-{{ $account->id }}">
<div class="grid">
<x-admin.field name="name" label="Họ tên" :value="$account->name" required maxlength="100" :$sent />
@if ($isSelf)
<x-admin.field name="role" type="select" label="Quyền" :value="$account->role" :options="$roles" disabled hint="Không tự đổi quyền hoặc khóa tài khoản của mình được." :sent="false" />
@else
<x-admin.field name="role" type="select" label="Quyền" :value="$account->role" :options="$roles" :$sent />
<x-admin.field name="password" type="password" label="Mật khẩu mới" minlength="10" maxlength="200" autocomplete="new-password" hint="Chỉ nhập khi cần đặt lại. Ít nhất 10 ký tự." :$sent />
@endif
</div>
@if ($isSelf)
<input type="hidden" name="role" value="{{ $account->role }}"><input type="hidden" name="active" value="1">
<div class="actions"><button class="btn">Lưu</button><a class="btn quiet" href="/admin/account">Đổi mật khẩu của tôi</a></div>
@else
<label class="check"><input type="checkbox" name="active" value="1" @checked($sent ? old('active') : $account->active)>Cho phép đăng nhập</label>
<div class="actions"><button class="btn">Lưu</button><button class="btn quiet" form="xoa-{{ $account->id }}">{{ icon('trash') }}Xóa tài khoản</button></div>
@endif
</form>
@unless ($isSelf)
<form id="xoa-{{ $account->id }}" method="post" action="/admin/users/{{ $account->id }}" data-confirm="Xóa tài khoản của {{ $account->name }}?" data-confirm-text="Người này sẽ không đăng nhập được nữa. Nếu chỉ nghỉ tạm, hãy bỏ chọn “Cho phép đăng nhập”.">@csrf @method('DELETE')</form>
@endunless
</div></details>
@endforeach
</section>

@php
    $sent = old('form') === 'new';
@endphp
<section class="block"><div class="block-head"><h2>Thêm người dùng</h2></div>
<form class="fields" method="post" action="/admin/users">
@csrf <input type="hidden" name="form" value="new">
<div class="grid2">
<x-admin.field name="name" label="Họ tên" required maxlength="100" :$sent />
<x-admin.field name="email" type="email" label="Email" required maxlength="160" autocomplete="off" :$sent />
<x-admin.field name="password" type="password" label="Mật khẩu ban đầu" required minlength="10" maxlength="200" autocomplete="new-password" hint="Ít nhất 10 ký tự. Nhắc người dùng đổi sau khi đăng nhập." :$sent />
<x-admin.field name="role" type="select" label="Quyền" value="editor" :options="$roles" :$sent />
</div>
<div class="actions"><button class="btn">Tạo tài khoản</button></div>
</form></section>
</div>
@endsection
