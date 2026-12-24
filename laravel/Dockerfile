# Image production: FrankenPHP (web server + PHP 8.5 trong một tiến trình).
# Build trên máy rồi đẩy lên server bằng deploy.sh. Chạy thử trên máy vẫn dùng docker/Dockerfile.
FROM dunglas/frankenphp:php8.5

# Admin nhận ảnh tới 5 MB (ImageUpload). PHP để giới hạn cao hơn hẳn để ảnh quá cỡ vẫn tới được Laravel và báo lỗi tiếng Việt.
RUN install-php-extensions pdo_mysql \
 && apt-get update && apt-get install -y --no-install-recommends unzip \
 && rm -rf /var/lib/apt/lists/* \
 && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && printf 'upload_max_filesize=30M\npost_max_size=32M\nexpose_php=Off\n' > "$PHP_INI_DIR/conf.d/app.ini"
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY . .
# setcap để mở cổng 80/443 mà không cần chạy bằng root.
RUN composer dump-autoload --no-dev --optimize \
 && setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
 && chown -R www-data:www-data storage bootstrap/cache public/uploads /data/caddy /config/caddy
USER www-data

# migrate và cache cấu hình cần biến môi trường lúc chạy, nên không làm lúc build.
CMD ["sh", "-c", "php artisan migrate --force && php artisan optimize && exec frankenphp run --config /etc/frankenphp/Caddyfile"]
