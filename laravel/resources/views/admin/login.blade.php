<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Đăng nhập | Quản trị Ngân Hà EC</title>
<link rel="icon" href="/assets/images/mark.png">
<link rel="stylesheet" href="{{ versioned_asset('admin.css') }}">
<script src="{{ versioned_asset('admin.js') }}" defer></script>
</head>
<body>
<main class="login"><form method="post" action="/admin/login">
@csrf
<img src="/assets/images/logo.png" width="975" height="305" alt="Ngân Hà EC">
<h1>Đăng nhập quản trị website</h1>
@if ($errors->any())
<div class="notice bad" role="alert" tabindex="-1" style="margin: 0">{{ icon('alert') }}<p>{{ implode(' ', $errors->all()) }}</p></div>
@endif
<label class="field"><span>Email</span><input name="email" type="email" autocomplete="username" required value="{{ old('email') }}"></label>
<div class="field"><label for="password" class="legend">Mật khẩu</label><div class="with-toggle"><input id="password" name="password" type="password" autocomplete="current-password" required><button type="button" data-reveal aria-pressed="false" aria-label="Hiện mật khẩu">Hiện</button></div></div>
<button class="btn">Đăng nhập</button>
<p class="hint">Quên mật khẩu? Nhờ quản trị viên của công ty đặt lại giúp.</p>
</form></main>
</body>
</html>
