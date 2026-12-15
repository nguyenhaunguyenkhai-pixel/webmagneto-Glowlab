# Kế hoạch: GlowLab hướng B

Thiết kế: `../specs/2026-12-03-glowlab-huong-b-design.md`. Làm trực tiếp trong phiên. Không dùng git.
Sao lưu: `~/Sites/magento-backups/2026-12-03-B/` (db.sql, composer, config.php, mã).

1. Cài `community-engineering/language-vi_vn:0.0.10`; `general/locale/code=vi_VN` (stores/default); lời chào mới.
2. Lệnh `glowlab:vietnamize` (`Console/Command/VietnamizeCommand.php`, khai báo trong `etc/di.xml`): tên danh mục, nhãn và giá trị thuộc tính theo store view; mô tả ngắn; sản phẩm liên quan = bước kế tiếp. Chạy hai lần cho cùng kết quả, `glowlab:seed` vẫn chạy được.
3. Theme: `i18n/vi_VN.csv`; bước routine trên trang sản phẩm; CSS giỏ hàng và nút tiếp tục mua sắm; chân trang 4 cột; ẩn cột phụ ở trang tìm kiếm; font tiêu đề nếu dấu xấu.
4. Kiểm tra máy tính và điện thoại: trang chủ, danh mục, tìm kiếm, sản phẩm, giỏ, thanh toán (không đặt hàng), đăng nhập, đăng ký, Routine Finder; log.
5. Chép module và theme về `WEB MAGNETO2/GlowLab/`.

Cần để ý: câu dịch lệch `%1`; dịch trong JavaScript (xóa `js-translation.json`); chữ dài làm vỡ bố cục điện thoại; sản phẩm configurable thiếu mô tả.
