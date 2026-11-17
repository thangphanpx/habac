<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Đăng nhập | Quản trị Ngân Hà EC</title>
<link rel="stylesheet" href="/assets/admin.css">
</head>
<body>
<div class="login">
<form class="card form-grid" method="post" action="/admin/login">
@csrf
<h1>Đăng nhập quản trị</h1>
<label class="field">Email<input name="email" type="email" autocomplete="username" required value="{{ old('email') }}"></label>
<label class="field">Mật khẩu<input name="password" type="password" autocomplete="current-password" required></label>
<button class="btn">Đăng nhập</button>
@error('email')<p class="error" role="alert">{{ $message }}</p>@enderror
</form>
</div>
</body>
</html>
