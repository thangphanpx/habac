{{--
Khung trang quản trị. Màn hình con: @section('title'), @section('head') chứa <x-admin.head>, @section('content'); @section('main-class') nếu cần thêm lớp cho <main>.
Lỗi khi lưu tự hiện giữa head và content. Toàn màn hình, không menu: @extends('layouts.admin', ['full' => true]). File JS riêng: @push('scripts').
--}}
@php
    $full ??= false;
@endphp
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>@yield('title') | Quản trị Ngân Hà EC</title>
<link rel="icon" href="/assets/images/mark.png">
<link rel="stylesheet" href="{{ versioned_asset('admin.css') }}">
<script src="{{ versioned_asset('admin.js') }}" defer></script>
@unless ($full)
<link rel="stylesheet" href="{{ versioned_asset('assistant.css') }}">
<script src="{{ versioned_asset('assistant.js') }}" defer></script>
@endunless
@stack('scripts')
</head>
<body @class(['editor-body' => $full])>
@if ($full)
@yield('content')
@else
@php
    $user = auth()->user();
    $section = request()->segment(2) ?? '';
    if (isset(\App\Support\ContentTypes::lists()[$section])) {
        $section = 'lists';
    }
    $newInquiries = $user->hasPermission('inquiries') ? \App\Models\Inquiry::where('status', 'new')->count() : 0;
    // [phần đầu đường dẫn sau /admin/, biểu tượng, tên, quyền cần có]
    $menu = [
        '' => [['', 'home', 'Tổng quan', null], ['inquiries', 'inbox', 'Yêu cầu tư vấn', 'inquiries']],
        'Nội dung' => [['projects', 'hat', 'Dự án', 'content'], ['posts', 'news', 'Tin tức', 'content'], ['services', 'file', 'Dịch vụ', 'content'], ['products', 'wrench', 'Thiết bị', 'content'], ['technologies', 'drop', 'Công nghệ xử lý', 'content']],
        'Trang web' => [['pages', 'window', 'Chữ và ảnh trên trang', 'content'], ['lists', 'layers', 'Danh sách trên trang', 'content']],
        'Cài đặt' => [['settings', 'building', 'Thông tin công ty', 'settings'], ['users', 'users', 'Người dùng', 'users']],
    ];
@endphp
<a class="skip" href="#noi-dung">Đến nội dung chính</a>
<div class="shell">
<header class="topbar"><a href="/admin"><img src="/assets/images/logo.png" width="975" height="305" alt="Ngân Hà EC, về trang tổng quan"></a>
<button type="button" popovertarget="menu">{{ icon('menu') }}Menu @if ($newInquiries)<span class="badge-new">{{ $newInquiries }}<span class="sr"> yêu cầu mới</span></span>@endif</button></header>
<aside class="sidebar" id="menu" popover>
<a class="logo" href="/admin"><img src="/assets/images/logo.png" width="975" height="305" alt="Ngân Hà EC, về trang tổng quan"></a>
<nav class="nav" aria-label="Quản trị">
@foreach ($menu as $group => $items)
@continue(! $items = array_filter($items, fn (array $item) => $item[3] === null || $user->hasPermission($item[3])))
@if ($group)<h2>{{ $group }}</h2>@endif
@foreach ($items as [$path, $icon, $label])
<a href="{{ rtrim("/admin/{$path}", '/') }}" @if ($section === $path) aria-current="page" @endif>{{ icon($icon) }}{{ $label }}@if ($path === 'inquiries' && $newInquiries)<span class="badge-new">{{ $newInquiries }}<span class="sr"> yêu cầu mới</span></span>@endif</a>
@endforeach
@endforeach
</nav>
<div class="side-foot"><a href="/" target="_blank" rel="noopener">{{ icon('external') }}Xem website</a>
<div class="who"><b>{{ $user->name }}</b>{{ \App\Support\Roles::label($user->role) }}</div>
<a href="/admin/account" @if ($section === 'account') aria-current="page" @endif>{{ icon('user') }}Tài khoản của tôi</a>
<form method="post" action="/admin/logout">@csrf<button>{{ icon('logout') }}Đăng xuất</button></form></div>
</aside>
<main class="main @yield('main-class')" id="noi-dung">
@yield('head')
@if ($errors->any())
@php
    // Chỉ gắn link khi màn hình có ô id="f-{tên}" tương ứng (x-admin.field, x-admin.picture tự đặt id này).
    $fields = array_filter($errors->keys(), fn (string $key) => str_contains($__env->yieldContent('content'), 'id="f-'.e($key).'"'));
@endphp
<div class="notice bad" role="alert" tabindex="-1">{{ icon('alert') }}<div>
@if ($fields)<h2>Chưa lưu được, còn {{ count($fields) }} chỗ cần sửa</h2>@endif
<ul>
@foreach ($errors->getMessages() as $key => $messages)
@foreach ($messages as $message)
<li>@if (in_array((string) $key, $fields, true))<a href="#f-{{ $key }}">{{ $message }}</a>@else{{ $message }}@endif</li>
@endforeach
@endforeach
</ul></div></div>
@endif
@yield('content')
</main>
</div>
@include('admin.assistant')
@endif
@if (session('status'))
<div class="flash" role="status"><span>{{ session('status') }}@if (session('view_url')) <a href="{{ session('view_url') }}" target="_blank" rel="noopener">Xem trên website</a>@endif</span><button type="button" data-close=".flash" aria-label="Đóng thông báo">×</button></div>
@endif
@if ($full && $errors->any())
<div class="flash bad" role="alert"><span>{{ implode(' ', $errors->all()) }}</span><button type="button" data-close=".flash" aria-label="Đóng thông báo">×</button></div>
@endif
<dialog id="confirm" aria-labelledby="confirm-title"><h2 id="confirm-title"></h2><p></p><form method="dialog" class="actions"><button class="btn quiet" autofocus>Giữ lại</button><button class="btn danger" type="button" data-yes>Xóa</button></form></dialog>
</body>
</html>
