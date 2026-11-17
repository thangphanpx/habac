# Ngân Hà EC — Laravel + MySQL

Website động cho PHP 8.5 (alt-php85) và MySQL/MariaDB. Laravel 13, giao diện Blade dùng nguyên CSS/JS của bản tĩnh (`public/assets`), không cần Node hay bước build frontend.

- Trang công khai: `/`, `/gioi-thieu`, `/dich-vu`, `/thiet-bi`, `/du-an`, `/lien-he`. Nội dung lấy từ database.
- Form liên hệ lưu vào database. Xem tại `/admin/inquiries`.
- Quản trị: `/admin`.
- URL `.html` của bản tĩnh và URL của website nganhaec.com cũ được chuyển hướng 301 sang trang mới.

## Phân quyền

| Vai trò | Dịch vụ / Thiết bị / Công trình / Ảnh | Yêu cầu tư vấn | Thông tin công ty | Người dùng |
|---|:-:|:-:|:-:|:-:|
| Quản trị viên (`admin`) | ✓ | ✓ | ✓ | ✓ |
| Biên tập nội dung (`editor`) | ✓ | | | |
| Chăm sóc khách hàng (`support`) | | ✓ | | |

- Quyền được kiểm tra ở server bằng Gate (`app/Support/Roles.php`, `routes/web.php`).
- Đổi vai trò hoặc khóa tài khoản có hiệu lực ngay ở request kế tiếp.
- Quản trị viên không thể tự hạ quyền, khóa hoặc xóa chính mình.

## Chạy trên máy (Docker, không cần cài PHP)

```bash
cd laravel
cp .env.example .env   # đặt DB_HOST=db, DB_PASSWORD, ADMIN_EMAIL, ADMIN_PASSWORD
docker compose --env-file .env up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

Mở http://localhost:30001 (admin: `/admin`). Chạy test (SQLite in-memory, không cần MySQL): `docker compose exec app php artisan test`.

## Đưa lên hosting cPanel (alt-php85)

1. **PHP**: trong *Select PHP Version*, chọn 8.5 và bật `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `tokenizer`, `ctype`, `xml`, `dom`.
2. **Database**: tạo database MySQL + user trong cPanel và cấp toàn quyền cho user trên database đó.
3. **Upload code**: đặt cả thư mục `laravel/` ngoài `public_html`, ví dụ `~/nganha`. Không có SSH thì chạy `composer install --no-dev --optimize-autoloader` trên máy rồi upload kèm thư mục `vendor/`.
4. **Document root**: trỏ domain về `~/nganha/public`, trong *Domains* → *Document Root*. Nếu hosting không cho đổi, xem mục cuối.
5. **.env** trên server:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://ten-mien`
   - `DB_HOST=localhost` và các thông tin `DB_*` khác
   - `ADMIN_EMAIL` và `ADMIN_PASSWORD`
   - `SESSION_SECURE_COOKIE=true` (khi đã có HTTPS)
6. **Có SSH**:

   ```bash
   php artisan key:generate --force
   php artisan migrate --seed --force
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```

   Không có SSH: chạy `migrate --seed` trên máy rồi xuất database (`mysqldump`) và import bằng phpMyAdmin. Tạo `APP_KEY` trên máy bằng `php artisan key:generate --show`.
7. **Quyền ghi**: `storage/`, `bootstrap/cache/` và `public/uploads/` phải ghi được (755, hoặc 775 nếu cần).
8. **Bảo mật sau khi xong**: đăng nhập `/admin`, đổi mật khẩu ở *Tài khoản của tôi*, rồi xóa `ADMIN_PASSWORD` khỏi `.env`.

Nếu không đổi được document root: đặt nội dung `public/` vào `public_html`, sửa hai đường dẫn `__DIR__.'/../…'` trong `public_html/index.php` thành `~/nganha/…`. Không bao giờ đặt `.env` hoặc `vendor/` trong `public_html`.

## Cấu trúc

- `routes/web.php`: toàn bộ route và quyền truy cập.
- `app/Http/Controllers/SiteController.php`: trang công khai, form liên hệ, chuyển hướng URL cũ.
- `app/Http/Controllers/Admin/*`: quản trị. `ContentController` dùng chung cho 3 loại nội dung, cấu hình ở `app/Support/ContentTypes.php`.
- `database/migrations`, `database/seeders/DatabaseSeeder.php`: schema và nội dung ban đầu (chạy lại an toàn).
- `resources/views/site/*`, `resources/views/admin/*`: giao diện.
- `public/uploads/`: ảnh tải lên. Có `.htaccess` chặn thực thi script.

## Giới hạn đã biết

- Ảnh bị thay hoặc xóa không tự dọn khỏi `public/uploads`.
- Văn bản trang chủ, giới thiệu, quy trình và FAQ vẫn nằm trong Blade (`resources/views/site`, `resources/views/partials`), chưa sửa được ở admin.
- Chưa gửi email khi có yêu cầu tư vấn mới. Xem trong admin.
