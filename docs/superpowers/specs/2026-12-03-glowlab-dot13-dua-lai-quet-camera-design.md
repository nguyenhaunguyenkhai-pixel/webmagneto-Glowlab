# Đợt 13: đưa lại quét da bằng camera

Trạng thái: **đã làm ngày 2026-12-03** (người dùng yêu cầu khôi phục)

## Đã làm
- Trang **Quét da** trở lại như đợt 8: camera hoặc chọn ảnh, ba chỉ số, hai câu hỏi, gợi ý loại da,
  sang Routine Finder. Ảnh không rời trình duyệt.
- Đây là ước lượng bằng màu và độ sáng, **không phải AI**.
- Trợ lý AI của đợt 11 giữ nguyên. Khi lưu khóa API, trang Quét da có thêm nút mở trợ lý.
- Khôi phục từ `~/Sites/magento-backups/2026-12-03-dot11/`; sao lưu trước khi sửa:
  `~/Sites/magento-backups/2026-12-03-dot14/`.

## Đã thử
Bài kiểm tra Node của phần đo; chọn một ảnh vẽ một màu trên trình duyệt máy tính (VI): ra ba chỉ số,
gợi ý loại da và đường dẫn quy trình.

## Hạn chế đã biết
Người dùng từng báo kết quả không đúng. Ngưỡng đo trong `skin.js` đặt theo ảnh vẽ và **chưa được chỉnh**.

## Chưa kiểm tra
Camera và khuôn mặt thật, điện thoại, nền tối, EN / 中文 / FR trên trình duyệt, trang khi có khóa API.

## Thêm sau đó: nút nổi "Quét da"
- Nút ở mép phải (điện thoại: góc dưới bên phải), bấm để sang trang Quét da. Không hiện ở trang Quét da,
  giỏ hàng, thanh toán, và ẩn khi trợ lý AI đã có nút riêng (đã lưu khóa).
- Mã: `templates/scan-button.phtml`, layout, vài dòng cuối `glowlab-theme.css`.
- Đã xem trang chủ trên máy tính và điện thoại (VI, nền sáng). Sao lưu: `~/Sites/magento-backups/2026-12-03-dot15/`.
