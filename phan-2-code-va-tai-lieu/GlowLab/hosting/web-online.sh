#!/usr/bin/env bash
# Bật web: mở GlowLab ra internet qua đường hầm Cloudflare.
set -euo pipefail
export LC_ALL=en_US.UTF-8
cd "$(dirname "$0")/.."

# Không cho hai lần Bật/Tắt chạy chồng lên nhau.
LOCK=glowlab/run.pid
if [ -f "$LOCK" ] && kill -0 "$(cat "$LOCK")" 2>/dev/null; then
  echo "Đang có một lần Bật/Tắt web khác chạy. Chờ nó xong rồi bấm lại."; exit 1
fi
echo $$ > "$LOCK"
trap 'rm -f "$LOCK"' EXIT

say() { printf '\n==> %s\n' "$*"; }
fail() { echo; echo "Bật web thất bại. Chạy tệp \"Tắt web\" để trả web về như cũ."; }
trap fail ERR

docker info >/dev/null 2>&1 || { echo "Hãy mở Docker Desktop rồi chạy lại."; exit 1; }

say "Khởi động web"
bin/docker-compose up -d >/dev/null

say "Mở đường hầm"
bin/docker-compose --profile public up -d --force-recreate --no-deps tunnel >/dev/null
URL=""
for _ in $(seq 1 60); do
  URL=$(bin/docker-compose --profile public logs tunnel 2>&1 | grep -Eo 'https://[a-z0-9]+(-[a-z0-9]+)+\.trycloudflare\.com' | head -1 || true)
  [ -n "$URL" ] && break
  sleep 2
done
[ -n "$URL" ] || { echo "Không lấy được đường dẫn từ Cloudflare (kiểm tra mạng)."; fail; exit 1; }

say "Đổi địa chỉ web (trang quản trị vẫn ở https://magento.test/admin)"
# Đặt ở cấp website, cấp mặc định (dùng cho quản trị) giữ magento.test.
for p in web/unsecure/base_url web/secure/base_url; do
  bin/magento config:set --scope=websites --scope-code=base "$p" "$URL/" >/dev/null
done
bin/magento config:set --scope=websites --scope-code=base design/search_engine_robots/default_robots "NOINDEX,NOFOLLOW" >/dev/null
bin/mysql -e "INSERT INTO core_config_data (scope, scope_id, path, value) VALUES ('default', 0, 'glowlab/public/notice', '1') ON DUPLICATE KEY UPDATE value='1'"

say "Chuyển sang chế độ chạy thật (mất vài phút)"
bin/magento deploy:mode:set production
# 2.4.9 gọi chế độ bảo trì lồng nhau nên có lúc không tự tắt, web sẽ trả 503.
bin/magento maintenance:disable >/dev/null
bin/magento cache:flush >/dev/null

# Giữ máy không ngủ trong lúc web đang mở.
[ -f glowlab/caffeinate.pid ] && kill "$(cat glowlab/caffeinate.pid)" 2>/dev/null || true
nohup caffeinate -ims >/dev/null 2>&1 &
echo $! > glowlab/caffeinate.pid

echo "$URL" > glowlab/public-url.txt
printf '%s' "$URL" | pbcopy 2>/dev/null || true
say "Chờ đường dẫn hoạt động"
CODE=""
for _ in $(seq 1 24); do
  CODE=$(curl -s -m 20 -o /dev/null -w '%{http_code}' "$URL/" || true)
  [ "$CODE" = 200 ] && break
  sleep 5
done
[ "$CODE" = 200 ] || { echo "Đường dẫn chưa vào được (mã $CODE)."; fail; exit 1; }

say "Web đã mở. Gửi đường dẫn này (đã chép sẵn vào bộ nhớ tạm):"
echo
echo "    $URL/"
echo
echo "Xong thì chạy \"Tắt web\"."
