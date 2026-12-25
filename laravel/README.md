# Ngân Hà EC — Laravel + SQLite

Website động cho PHP 8.5 (alt-php85). Laravel 13, database là một file SQLite (`storage/db/nganha.sqlite`), giao diện Blade dùng nguyên CSS/JS của bản tĩnh (`public/assets`), không cần Node hay bước build frontend.

- Trang công khai: `/`, `/gioi-thieu`, `/dich-vu`, `/cong-nghe`, `/du-an`, `/tin-tuc`, `/lien-he`, `/thiet-bi`. Mọi chữ, ảnh và danh sách trên trang sửa được trong quản trị; khung chung (menu, nhãn form, nút VI/EN và đổi giao diện) nằm trong code.
- Song ngữ Việt – Anh (dịch sẵn, không dịch trực tiếp): tiếng Việt ở đường dẫn gốc, tiếng Anh dưới `/en/...` (cùng đường dẫn, ví dụ `/en/dich-vu`); nút VI/EN ở thanh trên cùng chuyển sang đúng trang ở ngôn ngữ kia. Chữ cố định nằm trong `lang/en.json` (khóa là câu tiếng Việt gốc, thiếu bản dịch thì hiện câu tiếng Việt; test `TranslationTest` báo câu nào còn thiếu). Nội dung nhập trong quản trị có thêm ô English; bỏ trống thì trang tiếng Anh dùng bản tiếng Việt. Bản dịch tiếng Anh mẫu cần công ty rà soát.
- Form liên hệ lưu vào database. Xem tại `/admin/inquiries`.
- Quản trị: `/admin`.
- URL `.html` của bản tĩnh và URL của website nganhaec.com cũ được chuyển hướng 301 sang trang mới.

## Phân quyền

| Vai trò | Nội dung (trang, danh sách, dịch vụ, dự án, bài viết…) | Yêu cầu tư vấn | Thông tin công ty | Người dùng |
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
cp .env.example .env   # lần đầu; đặt ADMIN_EMAIL, ADMIN_PASSWORD
docker compose up -d --build
docker compose exec app composer install          # lần đầu, nếu chưa có vendor/
docker compose exec app php artisan key:generate  # lần đầu, nếu APP_KEY còn trống
docker compose exec app php artisan migrate --seed
```

Mở http://localhost:30001 (admin: `/admin`). Chạy test (database riêng trong bộ nhớ, không đụng dữ liệu thật): `docker compose exec app php artisan test`.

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
- **Sao lưu**: dữ liệu nằm trong hai volume `nganha_db` (database) và `nganha_uploads` (ảnh tải lên). Chưa có sao lưu tự động. Chép database khi web đang chạy: `sudo docker compose exec app php -r '(new PDO("sqlite:storage/db/nganha.sqlite"))->exec("vacuum into \"storage/db/sao-luu.sqlite\"");'`, rồi lấy file `sao-luu.sqlite` ra (`docker compose cp`) và xóa nó trong container. Không chép thẳng `nganha.sqlite` vì phần mới ghi nằm ở file `-wal`.

Cấu hình: [Dockerfile](Dockerfile) (image production), [compose.prod.yml](compose.prod.yml) (app). `docker-compose.yml` và `docker/Dockerfile` chỉ để chạy thử trên máy.

## Đưa lên hosting cPanel (alt-php85)

1. **PHP**: trong *Select PHP Version*, chọn 8.5 và bật `pdo_sqlite`, `mbstring`, `fileinfo`, `openssl`, `tokenizer`, `ctype`, `xml`, `dom`.
2. **Database**: không cần tạo. File `storage/db/nganha.sqlite` tự sinh ra ở bước 6.
3. **Upload code**: đặt cả thư mục `laravel/` ngoài `public_html`, ví dụ `~/nganha`. Không có SSH thì chạy `composer install --no-dev --optimize-autoloader` trên máy rồi upload kèm thư mục `vendor/`.
4. **Document root**: trỏ domain về `~/nganha/public`, trong *Domains* → *Document Root*. Nếu hosting không cho đổi, xem mục cuối.
5. **.env** trên server:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://ten-mien`
   - `DB_CONNECTION=sqlite`
   - `ADMIN_EMAIL` và `ADMIN_PASSWORD`
   - `SESSION_SECURE_COOKIE=true` (khi đã có HTTPS)
6. **Có SSH**:

   ```bash
   php artisan key:generate --force
   php artisan migrate --seed --force
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```

   Không có SSH: chạy `migrate --seed` trên máy rồi chép file `nganha.sqlite` lên `storage/db/`. Tạo `APP_KEY` trên máy bằng `php artisan key:generate --show`.
7. **Quyền ghi**: `storage/`, `bootstrap/cache/` và `public/uploads/` phải ghi được (755, hoặc 775 nếu cần).
8. **Bảo mật sau khi xong**: đăng nhập `/admin`, đổi mật khẩu ở *Tài khoản của tôi*, rồi xóa `ADMIN_PASSWORD` khỏi `.env`.

Nếu không đổi được document root: đặt nội dung `public/` vào `public_html`, sửa hai đường dẫn `__DIR__.'/../…'` trong `public_html/index.php` thành `~/nganha/…`. Không bao giờ đặt `.env` hoặc `vendor/` trong `public_html`.

## Trợ lý trong trang quản trị

Nút tròn ở góc trang quản trị: gõ yêu cầu bằng tiếng Việt, trợ lý tra cứu và soạn thay đổi, bấm *Đồng ý* thì mới lưu. Trợ lý có đúng quyền của tài khoản đang đăng nhập và không đụng được tới người dùng, mật khẩu, đăng nhập.

**Bật trợ lý**: đặt các biến sau trong `.env` trên máy và trong `~/nganha/.env` trên server (không đưa khóa vào Git). Trên máy có hiệu lực ngay, trên server phải chạy `cd ~/nganha && sudo docker compose up -d`.

| Biến | Ý nghĩa | Mặc định |
|---|---|---|
| `ASSISTANT_API_KEY` | Khóa của nhà cung cấp AI. Để trống thì trợ lý chưa hoạt động. | |
| `ASSISTANT_BASE_URL` | Địa chỉ dịch vụ theo chuẩn Chat Completions của OpenAI, không gồm `/chat/completions` | `https://api.zpro.io.vn/v1` |
| `ASSISTANT_MODEL` | Tên model | `gpt-6.2-sol` |
| `ASSISTANT_DAILY_LIMIT` | Số lệnh mỗi tài khoản trong 24 giờ | `100` |
| `ASSISTANT_BACKUP_API_KEY` | Khóa của nhà cung cấp dự phòng, chỉ dùng khi nhà cung cấp chính lỗi hoặc quá tải. Để trống thì không dùng. | |
| `ASSISTANT_BACKUP_BASE_URL` | Địa chỉ dịch vụ dự phòng | `https://platform.beeknoee.com/api/v1` |
| `ASSISTANT_BACKUP_MODEL` | Tên model ở dịch vụ dự phòng | `openai/gpt-6.2-sol` |

- Đổi nhà cung cấp chỉ cần đổi các biến trên, ví dụ `https://api.deepseek.com` hoặc `https://platform.beeknoee.com/api/v1`. Model phải gọi được công cụ (tool calling), và đọc được ảnh nếu muốn gửi ảnh.
- Nên đặt giới hạn chi tiêu hằng tháng ở trang của nhà cung cấp nếu có.
- **Dữ liệu gửi ra ngoài**: mọi thứ trợ lý đọc đều được gửi tới nhà cung cấp đang dùng (chính hoặc dự phòng), gồm câu nhắn, ảnh đính kèm, nội dung website, và cả tên, số điện thoại, email, lời nhắn của khách khi hỏi về yêu cầu tư vấn.
- Cuộc trò chuyện được giữ 2 giờ trong cache, ảnh đính kèm nằm trong `storage/app/private/assistant`. Bấm *Cuộc trò chuyện mới* để xóa cả hai.

## Cấu trúc

- `routes/web.php`: toàn bộ route và quyền truy cập.
- `app/Http/Controllers/SiteController.php`: trang công khai, form liên hệ, chuyển hướng URL cũ.
- `app/Http/Controllers/Admin/*`: quản trị. `ContentController` dùng chung cho dịch vụ, thiết bị, dự án, bài viết, công nghệ xử lý và các danh sách trên trang (số liệu, quy trình, hỏi đáp, nhu cầu tư vấn, nhóm ảnh công trình, chuyên mục tin tức…), cấu hình ở `app/Support/ContentTypes.php`. Nhóm ảnh hoặc chuyên mục còn ảnh, bài viết đang dùng thì không xóa được. Bài viết sắp xếp theo *Ngày đăng*, bỏ trống khi thêm mới là hôm nay. `PageController` sửa chữ và ảnh cố định của từng trang (`/admin/pages`). `/admin/lists` là lối vào các danh sách trên trang.
- `app/Support/Assistant/*`: trợ lý. `Harness` là vòng lặp và các giới hạn, `ChatClient` gọi dịch vụ AI, `Toolbox` là danh sách công cụ, `AdminApi` là danh sách route trợ lý được gọi.
- `app/Support/PageTexts.php`: tìm chữ và ảnh sửa được bằng cách quét `t('...')` và `page_image('...')` trong view; bảng `texts` chỉ chứa phần đã sửa. View mới có dùng hai hàm này phải thêm vào danh sách trong file đó. Chữ thuộc khung chung dùng `__()`.
- `database/seeders/page-content.php`: nội dung ban đầu của các danh sách và công nghệ xử lý, do migration nạp một lần.
- `database/migrations`, `database/seeders/DatabaseSeeder.php`: schema và nội dung ban đầu (chạy lại an toàn).
- `resources/views/site/*`, `resources/views/admin/*`: giao diện.
- `resources/views/components/admin/*`: thành phần dùng chung của trang quản trị (`<x-admin.field>`, `<x-admin.row>`…), cách dùng ghi ở đầu mỗi file. Script là `public/assets/admin.js`; không có nó mọi form vẫn gửi được.
- `public/uploads/`: ảnh tải lên. Có `.htaccess` chặn thực thi script.

## Giới hạn đã biết

- Ảnh bị thay hoặc xóa không tự dọn khỏi `public/uploads`.
- Bản sửa chữ gắn với câu gốc trong view: đổi câu gốc trong code thì bản đã sửa ở admin không còn áp dụng, phải nhập lại.
- Seeder chỉ nạp nội dung khi bảng còn trống. Database đã có nội dung của giao diện cũ (3 dịch vụ, 12 ảnh công trình) sẽ không tự đổi sang nội dung mới: chạy `php artisan migrate:fresh --seed` (xóa toàn bộ dữ liệu, kể cả yêu cầu tư vấn và tài khoản) hoặc nhập lại trong admin.
- Ba bài viết mẫu trong seeder cần công ty rà soát nội dung pháp lý trước khi công bố.
- Chưa gửi email khi có yêu cầu tư vấn mới. Xem trong admin.
