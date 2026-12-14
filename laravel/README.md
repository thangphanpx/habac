# Ngân Hà EC — Laravel + MySQL

Website động cho PHP 8.5 (alt-php85) và MySQL/MariaDB. Laravel 13, giao diện Blade dùng nguyên CSS/JS của bản tĩnh (`public/assets`), không cần Node hay bước build frontend.

- Trang công khai: `/`, `/gioi-thieu`, `/dich-vu`, `/cong-nghe`, `/du-an`, `/tin-tuc`, `/lien-he`, `/thiet-bi`. Dịch vụ, dự án, bài viết và thiết bị lấy từ database.
- Song ngữ Việt – Anh (dịch sẵn, không dịch trực tiếp): tiếng Việt ở đường dẫn gốc, tiếng Anh dưới `/en/...` (cùng đường dẫn, ví dụ `/en/dich-vu`); nút VI/EN ở thanh trên cùng chuyển sang đúng trang ở ngôn ngữ kia. Chữ cố định nằm trong `lang/en.json` (khóa là câu tiếng Việt gốc, thiếu bản dịch thì hiện câu tiếng Việt; test `TranslationTest` báo câu nào còn thiếu). Nội dung nhập trong quản trị có thêm ô "(English)" cho dịch vụ, thiết bị, dự án, bài viết, cùng tên và địa chỉ công ty; bỏ trống thì trang tiếng Anh dùng bản tiếng Việt. Bản dịch tiếng Anh mẫu cần công ty rà soát.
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

Chạy trong thư mục `laravel`:

```bash
cp .env.example .env   # lần đầu; đặt DB_HOST=db, DB_PASSWORD, ADMIN_EMAIL, ADMIN_PASSWORD
docker compose up -d --build
docker compose exec app composer install          # lần đầu, nếu chưa có vendor/
docker compose exec app php artisan key:generate  # lần đầu, nếu APP_KEY còn trống
docker compose exec app php artisan migrate --seed
```

Mở http://localhost:30001 (admin: `/admin`). MySQL lần đầu khởi tạo có thể mất vài phút: nếu `migrate` báo "Connection refused", chờ đến khi `docker compose logs db --tail 3` hiện "ready for connections" rồi chạy lại. MySQL của dự án ra máy ở cổng 3307 nên không đụng MySQL 3306 có sẵn. Chạy test (SQLite in-memory, không cần MySQL): `docker compose exec app php artisan test`.

## Đưa lên server riêng bằng Docker (AWS EC2)

Dùng cho server Linux có quyền `sudo` (đã chạy trên EC2 Ubuntu 24.04, 1 GB RAM). Máy của bạn cần Docker và khóa SSH của server.

```bash
cd laravel
./deploy.sh ubuntu@IP-server
```

Lệnh này build image trên máy, tải sang server và khởi động lại website. Chạy lại mỗi khi có code mới. Lần đầu trên server trống, nó còn cài Docker, tạo `~/nganha/.env` với bí mật ngẫu nhiên và nạp nội dung ban đầu.

- **Mật khẩu quản trị lần đầu**: `ssh ubuntu@IP-server 'grep ADMIN_ ~/nganha/.env'`. Đăng nhập `/admin`, đổi mật khẩu ở *Tài khoản của tôi*, rồi xóa dòng `ADMIN_PASSWORD` khỏi file đó.
- **Bật HTTPS khi có tên miền**: trỏ bản ghi A về IP server, thêm `SERVER_NAME=ten-mien` và sửa `APP_URL=https://ten-mien` trong `~/nganha/.env`, rồi chạy `cd ~/nganha && sudo docker compose up -d`. Chứng chỉ được cấp và gia hạn tự động.
- **Xem log**: `cd ~/nganha && sudo docker compose logs -f app`.
- **Sao lưu**: dữ liệu nằm trong hai volume `nganha_mysqldata` (database) và `nganha_uploads` (ảnh tải lên). Chưa có sao lưu tự động.

Cấu hình: [Dockerfile](Dockerfile) (image production), [compose.prod.yml](compose.prod.yml) (app + MySQL). `docker-compose.yml` và `docker/Dockerfile` chỉ để chạy thử trên máy.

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
- `app/Http/Controllers/Admin/*`: quản trị. `ContentController` dùng chung cho 4 loại nội dung (dịch vụ, thiết bị, dự án, bài viết), cấu hình ở `app/Support/ContentTypes.php`.
- `config/technologies.php`: nội dung mục Công nghệ xử lý (trang chủ và `/cong-nghe`).
- `database/migrations`, `database/seeders/DatabaseSeeder.php`: schema và nội dung ban đầu (chạy lại an toàn).
- `resources/views/site/*`, `resources/views/admin/*`: giao diện.
- `public/uploads/`: ảnh tải lên. Có `.htaccess` chặn thực thi script.

## Giới hạn đã biết

- Ảnh bị thay hoặc xóa không tự dọn khỏi `public/uploads`.
- Văn bản trang chủ, giới thiệu, năng lực, quy trình và FAQ vẫn nằm trong Blade (`resources/views/site`, `resources/views/partials`); công nghệ xử lý nằm trong `config/technologies.php`. Các phần này chưa sửa được ở admin.
- Seeder chỉ nạp nội dung khi bảng còn trống. Database đã có nội dung của giao diện cũ (3 dịch vụ, 12 ảnh công trình) sẽ không tự đổi sang nội dung mới: chạy `php artisan migrate:fresh --seed` (xóa toàn bộ dữ liệu, kể cả yêu cầu tư vấn và tài khoản) hoặc nhập lại trong admin.
- Ba bài viết mẫu trong seeder cần công ty rà soát nội dung pháp lý trước khi công bố.
- Chưa gửi email khi có yêu cầu tư vấn mới. Xem trong admin.
