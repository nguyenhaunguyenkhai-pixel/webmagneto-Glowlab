# GlowLab, cửa hàng mỹ phẩm trên Magento 2.4.9

Bài làm môn "Phát triển ứng dụng mã nguồn mở" (UEF).

| Thư mục | Nội dung |
|---|---|
| `GlowLab/Beauty` | Module `GlowLab_Beauty`: quy trình dưỡng da, quà tặng và mẫu thử, mốc quà 3 triệu, điểm thưởng, email nhắc, đánh giá, chế độ Tết, PayPal Sandbox, trợ lý AI |
| `GlowLab/theme-beauty` | Giao diện `GlowLab/beauty` (kế thừa Luma), 4 ngôn ngữ: Việt, Anh, Trung, Pháp |
| `GlowLab/hosting` | Tệp cấu hình mở web ra internet tạm thời (Cloudflare) |
| `docs` | Tài liệu thiết kế từng đợt (`docs/superpowers/specs`), hướng dẫn dùng, danh sách dữ liệu tự đặt cần thay |

## Cài đặt
Chạy trên [docker-magento](https://github.com/markshust/docker-magento) với Magento 2.4.9.

```bash
composer require anthropic-ai/sdk:^1.16
cp -R GlowLab/Beauty  <magento>/app/code/GlowLab/Beauty
cp -R GlowLab/theme-beauty <magento>/app/design/frontend/GlowLab/beauty
bin/magento setup:upgrade
bin/magento glowlab:seed
bin/magento glowlab:vietnamize
bin/magento glowlab:coursework
bin/magento glowlab:tet
bin/magento glowlab:images
bin/magento cache:flush
```

Biến thể sản phẩm, combo, giảm giá và các dữ liệu nhập trong trang quản trị nằm trong `docs/du-lieu/glowlab-du-lieu.sql.gz` (không có khách, đơn hàng, khóa). Cách nạp: `docs/huong-dan-khoi-phuc-du-lieu.md`.

## Lưu ý
- Không có khóa API, mật khẩu hay tệp cấu hình máy trong kho mã. Khóa PayPal và Claude do người dùng tự nhập trong trang quản trị.
- Nhiều số liệu (giá, địa chỉ, số điện thoại, email, điểm thưởng) là dữ liệu tự đặt, xem `docs/du-lieu-tu-dat-can-thay.md`.
