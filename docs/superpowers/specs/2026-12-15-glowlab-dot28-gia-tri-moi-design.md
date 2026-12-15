# Đợt 28: Năm tính năng tạo giá trị mới

Trạng thái: **đã duyệt và đã làm** (2026-12-15). Hướng dẫn dùng: `docs/huong-dan-email-diem-thuong.md`.

## Mục tiêu
Khách mua nhiều hơn, quay lại mua và tin vào cửa hàng hơn. Làm theo thứ tự dưới đây, mỗi phần xong là chạy được.

## Đang có sẵn
- Thuộc tính bước quy trình và loại da (`gl_*`), Routine Finder, nhóm khách VIP giảm 10%.
- Đánh giá có kiểm duyệt, trả lời đánh giá, số sao trên thẻ sản phẩm.
- Hộp thư thử **Mailcatcher** đã chạy ở http://localhost:1080, chưa dùng.
- Cron của Magento chưa bật. Khách đã đăng ký: 1.

## Cách làm chung
Làm trong module GlowLab_Beauty, không cài extension ngoài. Bảng dữ liệu mới có tiền tố `glowlab_`.
Giao diện đủ 4 ngôn ngữ, sáng và tối, điện thoại.

## 1. Email thật (làm trước vì các phần sau dùng)
- Bật gửi email xác nhận đơn, quên mật khẩu, tạo tài khoản; nội dung tiếng Việt và 3 ngôn ngữ còn lại theo cửa hàng.
- Thêm **email nhắc giỏ hàng bỏ quên** (sau 24 giờ, cho khách đã đăng nhập hoặc đã nhập email lúc thanh toán).
- Xem thư thử ở Mailcatcher. Muốn gửi ra thật: bạn tự nhập tài khoản SMTP (ví dụ Gmail, mật khẩu ứng dụng) vào trang cấu hình; mình viết hướng dẫn, không hỏi mật khẩu trong chat.

## 2. Điểm thưởng và hạng thành viên
| Mục | Đề xuất (tự đặt, bạn sửa được) |
|---|---|
| Tích điểm | 1 điểm cho mỗi 10.000 ₫ tiền hàng thực trả, cộng khi đơn được lập hóa đơn |
| Hạng | Thành viên (0), **Bạc** từ 200 điểm tích lũy, **Vàng** từ 500 điểm; hạng Vàng vào nhóm VIP (giá giảm 10%) |
| Đổi điểm | 100 điểm đổi một mã giảm 5%, dùng một lần, gắn với khách đó |
| Hiển thị | Mục **Điểm thưởng** trong trang tài khoản: số điểm, hạng, lịch sử, nút đổi |
| Hủy đơn, hoàn tiền | Trừ lại điểm tương ứng |

## 3. Nhắc mua lại và báo có hàng
- **Nhắc mua lại:** 30 ngày sau khi giao (đơn đã lập hóa đơn), gửi email "Sản phẩm sắp hết" kèm nút mua lại. Mỗi sản phẩm nhắc một lần.
- **Báo khi có hàng:** bật chức năng có sẵn của Magento (nút "Báo cho tôi khi có hàng" ở sản phẩm hết hàng).
- Lệnh `glowlab:remind` chạy theo cron mỗi ngày; chạy tay được để thử.

## 4. Đánh giá đáng tin hơn
- Nhãn **Đã mua hàng** cho khách đăng nhập từng mua sản phẩm đó (khách vãng lai không xác minh được nên không có nhãn).
- Khi viết đánh giá, khách chọn **loại da**; trang Đánh giá có bộ lọc theo loại da.
- Cho đính kèm **một ảnh** (JPG hoặc PNG, tối đa 2 MB), chỉ hiện sau khi quản trị viên duyệt.

## 5. Gợi ý bước còn thiếu trong quy trình
Ở trang giỏ hàng: "Quy trình của bạn: ✓ Tẩy trang ✓ Sữa rửa mặt ○ Nước cân bằng ○ Tinh chất ○ Kem dưỡng" kèm liên kết đến từng bước còn thiếu, lọc theo loại da khách đã chọn nếu có.

## Ngoài phạm vi
Gửi SMS, thanh toán thật, đổi điểm thành tiền mặt, bảo mật và tốc độ (ý 6).

## Rủi ro
- Nhắc mua lại và giỏ hàng bỏ quên cần **cron chạy**; nếu không bật, dùng lệnh chạy tay.
- Ảnh do khách tải lên là rủi ro bảo mật: chỉ nhận đúng định dạng và dung lượng, đổi tên tệp, không chạy được mã.
- Điểm và hạng là dữ liệu tự đặt, ghi vào `du-lieu-tu-dat-can-thay.md`.

## Kiểm tra
Test PHP cho cách tính điểm, hạng, ngày nhắc; gửi thử từng loại email và xem ở Mailcatcher; đặt, hủy đơn thử; tải ảnh đánh giá hợp lệ và không hợp lệ; ảnh chụp giao diện.

## Kết quả kiểm tra (2026-12-15)
- Điểm: test PHP (16), hóa đơn cộng 325 điểm cho đơn 3,25 triệu, lập lại cùng hóa đơn không cộng lần hai, đổi điểm 3 lần rồi bị chặn khi hết điểm, mã giảm 5% áp được vào giỏ, hoàn tiền trừ 325 điểm.
- Email: nhắc giỏ hàng bỏ quên và nhắc mua lại đã gửi vào Mailcatcher; nhắc mua lại chỉ gửi khi đủ 30 ngày (hoặc `--now`).
- Đánh giá: gửi ảnh hợp lệ (lưu lại thành JPG), tệp giả mạo bị từ chối, ảnh lớn được thu nhỏ; nhãn Đã mua hàng, loại da, bộ lọc, khối admin đã chạy.
- Giỏ hàng: gợi ý bước còn thiếu; báo khi có hàng hiện ở sản phẩm hết hàng.
- Đã xóa mọi dữ liệu thử (tài khoản, đánh giá, điểm, mã).

## Chưa kiểm tra
Cron chạy thật, thư ra SMTP thật, xem trang admin đánh giá trên trình duyệt (chỉ dựng khối bằng mã), ảnh lớn hơn 2 MB, điện thoại, 3 ngôn ngữ còn lại trên các trang mới.
