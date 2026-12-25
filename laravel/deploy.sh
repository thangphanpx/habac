#!/usr/bin/env bash
# Build image trên máy rồi đẩy sang server (server 1 GB RAM không build nổi), sau đó khởi động lại bằng Docker Compose.
# Dùng: ./deploy.sh ubuntu@IP-server        (khóa SSH khác: SSH_KEY=duong-dan ./deploy.sh ...)
# Lần đầu trên server trống: tự cài Docker, tạo .env với bí mật ngẫu nhiên và nạp nội dung ban đầu.
set -euo pipefail
host=${1:?Dùng: ./deploy.sh user@host}
ssh=(ssh -i "${SSH_KEY:-$HOME/.ssh/web-server-key.pem}" -o StrictHostKeyChecking=accept-new)
cd "$(dirname "$0")"

# Bản cũ dùng MySQL: phải chép dữ liệu sang SQLite trước, nếu không website sẽ mở lên với database trống.
"${ssh[@]}" "$host" 'if sudo docker volume inspect nganha_mysqldata >/dev/null 2>&1 && ! sudo docker volume inspect nganha_db >/dev/null 2>&1; then echo "Server còn dữ liệu MySQL chưa chép sang SQLite. Dừng lại." >&2; exit 1; fi'

docker build -t nganha-app .

"${ssh[@]}" "$host" bash -s -- "${host#*@}" <<'REMOTE'
set -euo pipefail
command -v docker >/dev/null || { sudo apt-get update -q && sudo apt-get install -yq docker.io docker-compose-v2; }
mkdir -p ~/nganha && cd ~/nganha
if [ ! -f .env ]; then
  umask 077
  cat > .env <<EOF
APP_KEY=base64:$(openssl rand -base64 32)
APP_URL=http://$1
ADMIN_EMAIL=admin@nganhaec.local
ADMIN_PASSWORD=$(openssl rand -hex 12)
EOF
fi
REMOTE

docker save nganha-app | gzip | "${ssh[@]}" "$host" 'gunzip | sudo docker load'
"${ssh[@]}" "$host" 'cat > ~/nganha/compose.yml' < compose.prod.yml

"${ssh[@]}" "$host" bash -s <<'REMOTE'
set -euo pipefail
cd ~/nganha
sudo docker compose up -d --wait --remove-orphans
# Chỉ nạp nội dung ban đầu một lần: chạy lại sẽ thêm lại các mục mà quản trị viên đã cố ý xóa hết.
[ -f .seeded ] || { sudo docker compose exec -T app php artisan db:seed --force && touch .seeded; }
sudo docker image prune -f >/dev/null
sudo docker compose ps
REMOTE
