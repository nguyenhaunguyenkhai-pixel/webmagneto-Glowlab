#!/usr/bin/env bash
# Tắt web: đóng đường hầm và trả mọi thứ về https://magento.test/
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
docker info >/dev/null 2>&1 || { echo "Docker đang tắt nên web không mở ra ngoài. Muốn trả cấu hình về cũ thì mở Docker rồi chạy lại."; exit 1; }

say "Đóng đường hầm"
bin/docker-compose --profile public rm -sf tunnel >/dev/null
rm -f glowlab/public-url.txt
[ -f glowlab/caffeinate.pid ] && kill "$(cat glowlab/caffeinate.pid)" 2>/dev/null || true
rm -f glowlab/caffeinate.pid

say "Trả địa chỉ magento.test"
bin/docker-compose up -d >/dev/null
bin/mysql -e "DELETE FROM core_config_data WHERE (scope='websites' AND path IN ('web/unsecure/base_url','web/secure/base_url','design/search_engine_robots/default_robots')) OR path='glowlab/public/notice'"

say "Trả chế độ developer"
bin/magento deploy:mode:set developer
bin/magento cache:flush >/dev/null
say "Đã tắt. Web chạy ở https://magento.test/ như trước."
