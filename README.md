# Ngân Hà EC

Website công ty Ngân Hà EC (xử lý nước thải, khí thải, hồ sơ môi trường). Mã nguồn nằm trong [laravel/](laravel/): Laravel 13 + MySQL, giao diện Blade, không cần Node hay bước build frontend.

## Chạy trên máy

Cần Docker Desktop. Không cần cài PHP hay MySQL. Chạy trong thư mục `laravel`, không phải thư mục gốc:

```powershell
cd laravel
copy .env.example .env      # lần đầu; đặt DB_HOST=db, DB_PASSWORD, ADMIN_EMAIL, ADMIN_PASSWORD
docker compose up -d --build
docker compose exec app composer install                 # lần đầu, nếu chưa có thư mục vendor
docker compose exec app php artisan key:generate         # lần đầu, nếu APP_KEY trong .env còn trống
docker compose exec app php artisan migrate --seed
```

Mở http://localhost:30001. Trang quản trị: http://localhost:30001/admin, đăng nhập bằng `ADMIN_EMAIL` và `ADMIN_PASSWORD` trong `.env`.

- **"Connection refused" khi `migrate`:** MySQL lần đầu khởi tạo có thể mất vài phút. Chờ đến khi `docker compose logs db --tail 3` hiện "ready for connections" rồi chạy lại.
- **Cổng:** web dùng 30001, MySQL của dự án ra máy ở cổng 3307, không đụng MySQL 3306 có sẵn trên máy.
- **Nạp lại nội dung từ đầu:** `docker compose exec app php artisan migrate:fresh --seed` (xóa toàn bộ dữ liệu, gồm yêu cầu tư vấn và tài khoản).
- **Chạy test:** `docker compose exec app php artisan test` (SQLite trong bộ nhớ, không cần MySQL).
- **Dừng:** `docker compose down` (giữ dữ liệu); thêm `-v` để xóa cả database.

Cách đưa lên server (AWS EC2 bằng Docker, hoặc hosting PHP có SSH), phân quyền và cách sửa nội dung: xem [laravel/README.md](laravel/README.md).

## Thư mục

- `laravel/`: toàn bộ website.
- `mockup/index.html`: bản mẫu thiết kế đã duyệt, mở bằng trình duyệt để xem.
- Các file logo và hồ sơ năng lực (`.ai`, `.pdf`, `.png`) là tài liệu gốc, không dùng khi chạy.
