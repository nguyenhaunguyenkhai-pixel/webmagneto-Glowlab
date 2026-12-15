#!/usr/bin/env bash
# Xuất dữ liệu danh mục của GlowLab thành một tệp SQL, KHÔNG có khách hàng, đơn hàng, đánh giá, quản trị viên, khóa và mật khẩu.
# Chạy trong ~/Sites/magento (docker-magento):  bash glowlab/export-du-lieu.sh  [thư mục lưu]
set -euo pipefail
DB=magento
OUT="${1:-.}"
dump() { docker exec -i magento-db-1 sh -c 'exec mariadb-dump -uroot -p"$MYSQL_ROOT_PASSWORD" "$@"' sh "$@"; }
OPT=(--single-transaction --skip-comments --skip-add-locks --no-tablespaces --default-character-set=utf8mb4 --skip-extended-insert --complete-insert --skip-triggers)

# Giữ cấu trúc nhưng bỏ dữ liệu: người dùng, đơn hàng, đánh giá, phiên, khóa, chỉ mục và nhật ký thay đổi (dựng lại bằng indexer:reindex)
SKIP=$(bin/mysql -N -e "select table_name from information_schema.tables where table_schema='$DB' and table_type='BASE TABLE' and (
 table_name like 'customer\_%' or table_name like 'sales\_%' or table_name like 'quote%' or table_name like 'admin\_%' or table_name like 'oauth\_%'
 or table_name like 'review%' or table_name like 'rating\_option\_vote%' or table_name like 'glowlab\_points' or table_name like 'glowlab\_reminder'
 or table_name like 'glowlab\_cart\_mail' or table_name like 'glowlab\_review\_%' or table_name like 'glowlab\_assistant\_usage'
 or table_name like 'newsletter\_%' or table_name like 'report\_%' or table_name like 'persistent\_%' or table_name like 'login\_as\_customer%'
 or table_name like 'wishlist%' or table_name like 'product\_alert%' or table_name like 'email\_%' or table_name like 'jwt\_%'
 or table_name like 'ui\_bookmark' or table_name like 'search\_query' or table_name like 'cron\_schedule' or table_name like 'queue\_%'
 or table_name like 'inventory\_reservation' or table_name like 'tfa\_%' or table_name like 'passwordless%' or table_name like 'vault\_%'
 or table_name like 'paypal\_%' or table_name like 'braintree%' or table_name like 'adobe\_%' or table_name like 'analytics\_%'
 or table_name in ('core_config_data','session','cache','cache_tag','flag','magento_bulk','magento_operation','magento_acknowledged_bulk','integration')
 or table_name like 'sequence\_%' or table_name like 'catalog\_compare%' or table_name like 'sendfriend%' or table_name like 'security\_%'
 or table_name like '%\_cl' or table_name like '%\_replica' or table_name like '%\_idx' or table_name like '%\_tmp'
 or table_name like 'catalog\_product\_index\_%' or table_name like 'catalog\_category\_product\_index%' or table_name like 'catalogsearch\_fulltext%'
 or table_name like 'cataloginventory\_stock\_status%' or table_name like 'inventory\_stock\_%' or table_name like 'catalogrule\_product%'
 or table_name like 'salesrule\_coupon\_usage' or table_name like 'mview\_state')" | tr -d '\r')
IGN=()
for t in $SKIP; do IGN+=("--ignore-table=$DB.$t"); done

{
  echo "SET NAMES utf8mb4; SET FOREIGN_KEY_CHECKS=0; SET UNIQUE_CHECKS=0; SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';"
  dump "${OPT[@]}" --no-data "$DB"
  dump "${OPT[@]}" --no-create-info "${IGN[@]}" "$DB"
  # Cài đặt cửa hàng: bỏ mọi dòng có khóa, mật khẩu, mã bí mật, email người gửi
  dump "${OPT[@]}" --no-create-info "$DB" core_config_data \
    "--where=path NOT RLIKE '(key|password|secret|signature|token|api_username|license|merchant_id|trans_email|ftp_|passwd|pwd|private)' AND path NOT LIKE 'currency/%api%' AND path NOT LIKE 'crontab/%'"
  echo "SET FOREIGN_KEY_CHECKS=1;"
} | gzip -9 > "$OUT/glowlab-du-lieu.sql.gz"
echo "Đã tạo $OUT/glowlab-du-lieu.sql.gz"
