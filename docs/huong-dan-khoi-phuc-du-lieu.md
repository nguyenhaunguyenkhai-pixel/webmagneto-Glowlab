# Khôi phục dữ liệu danh mục của GlowLab

Tệp `docs/du-lieu/glowlab-du-lieu.sql.gz` chứa **toàn bộ phần nhập trong trang quản trị mà các lệnh `glowlab:*` không tạo lại**:
sản phẩm cùng biến thể, combo (bundle), sản phẩm nhóm, danh mục, giảm giá theo sản phẩm, liên kết bán kèm, trang và khối nội dung,
luật giảm giá giỏ hàng, cửa hàng và ngôn ngữ, cùng cài đặt cửa hàng (địa chỉ, múi giờ, tiền tệ, Tết, PayPal ở chế độ Sandbox...).

## Không có trong tệp (cố ý)
Khách hàng, đơn hàng, giỏ hàng, đánh giá, điểm thưởng, tài khoản quản trị, phiên đăng nhập, khóa API, mật khẩu, email người gửi,
bảng chỉ mục (dựng lại bằng `indexer:reindex`). Tệp được kiểm tra: không có địa chỉ email thật, khóa hay mật khẩu.

## Cách khôi phục
Dùng trên bản Magento 2.4.9 cài bằng docker-magento, đã chép module và giao diện của repo này.

1. Cài module: chép `GlowLab/Beauty` và `GlowLab/theme-beauty` vào `app/code/GlowLab/Beauty` và `app/design/frontend/GlowLab/beauty`, chạy `composer require anthropic-ai/sdk:^1.16`, rồi `bin/magento setup:upgrade`.
2. **Nạp dữ liệu. Thao tác này ghi đè toàn bộ cơ sở dữ liệu hiện tại**, nên chỉ làm trên bản cài mới:
   ```bash
   gzip -dc glowlab-du-lieu.sql.gz | bin/mysql
   ```
3. Tạo lại quản trị viên (tài khoản cũ không nằm trong tệp):
   ```bash
   bin/magento admin:user:create --admin-user=admin --admin-password='<mật-khẩu-của-bạn>' --admin-email=<email-của-bạn> --admin-firstname=Admin --admin-lastname=GlowLab
   ```
4. Dựng lại chỉ mục, ảnh và bộ nhớ đệm:
   ```bash
   bin/magento setup:upgrade
   bin/magento glowlab:images --replace
   bin/magento indexer:reindex
   bin/magento cache:flush
   ```
5. Nhập lại những thứ không có trong tệp: email người gửi (Stores > Configuration > General > Store Email Addresses), khóa PayPal và Claude trong trang quản trị (xem `huong-dan-paypal.md`).

Tệp này tương thích với bản Magento và module đúng như lúc xuất (2026-12-15). Với bản khác, nên chạy `glowlab:seed`, `glowlab:coursework` rồi nhập tay phần còn lại.

## Xuất lại khi dữ liệu thay đổi
```bash
cd ~/Sites/magento
bash glowlab/export-du-lieu.sh "<thư mục WEB MAGNETO2>/docs/du-lieu"
```
(Tệp lệnh ở `GlowLab/hosting/export-du-lieu.sh`.)
