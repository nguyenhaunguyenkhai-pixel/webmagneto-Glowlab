# Email, điểm thưởng, nhắc mua lại (đợt 28)

## Xem thư thử
Web đang gửi thư vào hộp thư giả **Mailcatcher**, không ra ngoài: http://localhost:1080
Có sẵn: xác nhận đơn, hóa đơn, quên mật khẩu, tạo tài khoản, **nhắc giỏ hàng bỏ quên**, **nhắc mua lại**.

## Chạy tay khi demo
Chạy trong `~/Sites/magento` (cron của máy chưa chạy nên thư tự động chưa đi):

```bash
bin/magento glowlab:abandoned-cart --now
bin/magento glowlab:remind --now
```

Bỏ `--now` thì chỉ gửi khi đã đủ thời gian (giỏ hàng bỏ quên sau 24 giờ, nhắc mua lại sau 30 ngày).
Muốn tự chạy: `bin/cron start`, các lệnh này nằm trong công việc `glowlab_mailings` (mỗi giờ).

## Gửi thư ra ngoài thật
Magento 2.4 dùng chương trình `msmtp` trong container, đang trỏ vào Mailcatcher. Muốn gửi ra Gmail:
1. Bật xác minh 2 bước cho Gmail, tạo **mật khẩu ứng dụng**.
2. Tự sửa tệp `/etc/msmtprc` trong container (host `smtp.gmail.com`, cổng 587, `tls on`, `auth on`, user và password là của bạn).
3. Không gửi mật khẩu vào cuộc trò chuyện.
Thư còn mang địa chỉ người gửi ở Stores > Configuration > General > Store Email Addresses.

## Điểm thưởng
- 1 điểm cho mỗi 10.000 ₫ tiền hàng thực trả (sau giảm giá, không tính phí giao), cộng khi đơn **lập hóa đơn**. Hoàn tiền (Credit Memo) thì trừ lại.
- Hạng tính theo điểm đã tích (không giảm khi tiêu điểm): Bạc từ 200, Vàng từ 500. Vàng được chuyển vào nhóm VIP; không tự hạ nhóm.
- 100 điểm đổi 1 mã giảm 5%, dùng một lần, hạn 60 ngày. Khách xem ở Tài khoản > Điểm thưởng.
- Điểm có thể âm nếu khách đã tiêu rồi mới hoàn tiền; khi đó chưa đổi được cho đến khi tích đủ.
- Chỉ dành cho khách đã đăng nhập.
Mức điểm, hạng, ngày hạn sửa ở `Beauty/Model/Points/Policy.php`.

## Đánh giá
- Nhãn "Đã mua hàng": khách đăng nhập có đơn chứa sản phẩm đó (đơn chưa hủy). Khách vãng lai không có nhãn.
- Ảnh: JPG hoặc PNG đến 2 MB, được nén lại thành JPG, lưu ở `pub/media/glowlab/review`. Admin xem ảnh và loại da trong trang sửa đánh giá (Marketing > User Content > All Reviews) trước khi duyệt.

## Báo khi có hàng
Đã bật chức năng có sẵn của Magento. Thư báo gửi theo cron của Magento.
