@php
    $user = auth()->user();
    $link = fn (string $path, string $label) => sprintf('<a href="%s"%s>%s</a>', $path, request()->is(ltrim($path, '/'), ltrim($path, '/').'/*') ? ' aria-current="page"' : '', e($label));
@endphp
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>@yield('title') | Quản trị Ngân Hà EC</title>
<link rel="icon" href="/assets/images/logo.png">
<link rel="stylesheet" href="/assets/admin.css">
</head>
<body>
<div class="shell">
<nav class="sidebar" aria-label="Quản trị">
<div class="brand">Ngân Hà · Quản trị</div>
@can('inquiries'){!! $link('/admin/inquiries', 'Yêu cầu tư vấn') !!}@endcan
@can('content'){!! $link('/admin/services', 'Dịch vụ') !!}{!! $link('/admin/products', 'Thiết bị') !!}{!! $link('/admin/projects', 'Dự án') !!}{!! $link('/admin/posts', 'Tin tức') !!}@endcan
@can('settings'){!! $link('/admin/settings', 'Thông tin công ty') !!}@endcan
@can('users'){!! $link('/admin/users', 'Người dùng') !!}@endcan
{!! $link('/admin/account', 'Tài khoản của tôi') !!}
<a href="/" target="_blank" rel="noopener noreferrer">Xem website ↗</a>
<div class="who">
<strong>{{ $user->name }}</strong>{{ \App\Support\Roles::label($user->role) }}
<form method="post" action="/admin/logout">@csrf<button class="btn secondary small">Đăng xuất</button></form>
</div>
</nav>
<main class="content">
@if (session('status'))<p class="card success" role="status">{{ session('status') }}</p>@endif
@if ($errors->any())<div class="card error" role="alert">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
@yield('content')
</main>
</div>
</body>
</html>
