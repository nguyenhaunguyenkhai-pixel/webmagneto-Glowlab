# Đợt 25: Marketing (popup voucher, mốc quà 3 triệu, thanh tiến độ)

Trạng thái: **đã duyệt và đã làm** (2026-12-14).

## Mục tiêu
Khách vào web thấy ngay voucher; khách đang mua biết còn thiếu bao nhiêu để được quà, từ đó mua thêm.

## Yêu cầu của bạn
1. Vào web thì voucher hiện dạng popup.
2. Sự kiện mua hàng: đơn từ 3.000.000 ₫ được giảm giá hoặc quà tặng.
3. Chưa đủ 3.000.000 ₫ thì hiện thanh cho biết mua thêm bao nhiêu nữa.

## Đang có sẵn
- Mẫu thử từ 19 USD (khoảng 500.000 ₫), quà mini từ 38 USD (khoảng 1.000.000 ₫), chọn ở trang giỏ hàng.
- Mã GLOWTET 8% (đến 20/2/2027), GLOWTHANKS 5%, giá VIP 10%.
- Chưa có popup, chưa có mốc 3 triệu, chưa có thanh tiến độ.

## Cách làm
| Cách | Được | Mất |
|---|---|---|
| **A. Mở rộng phần quà của GlowLab (đề xuất)** | Khách tự chọn giảm giá hoặc quà, có thanh tiến độ, đủ 4 ngôn ngữ | Đổi mức tiền phải sửa mã |
| B. Chỉ dùng Cart Price Rules của Magento | Chỉnh trong trang quản trị | Không cho khách chọn, không có thanh tiến độ; bản 2.4.9 tính điều kiện tổng tiền không đúng |
| C. Cài extension ngoài | Nhiều tính năng | Thường trả phí, khó hợp giao diện hiện tại |

## Thiết kế (theo cách A)

### Popup voucher
- Hiện sau khi vào web vài giây, **mỗi ngày một lần**; đóng được bằng nút ✕, phím Esc, bấm ra ngoài.
- Không hiện ở trang giỏ hàng và thanh toán.
- Đang dịp Tết: mã GLOWTET 8%. Ngoài Tết: mã mới **GLOWNEW 5%**.
- Nút **Sao chép mã** và **Mua ngay**.

### Mốc quà 3.000.000 ₫
- Tính trên tổng tiền sản phẩm, trước mã giảm giá, không tính quà tặng và phí giao.
- Đạt mốc, khách **chọn một**: giảm **300.000 ₫**, hoặc **kem chống nắng 30 ml** (ảnh thật đang có).
- Dùng được cùng một mã voucher. Mẫu thử và quà mini vẫn giữ.
- Bớt hàng xuống dưới mốc thì ưu đãi tự mất; máy chủ kiểm tra lại lúc đặt hàng.

### Thanh tiến độ
Hiện ở giỏ hàng nhỏ (góc trên) và trang giỏ hàng:

```
Mua thêm 1.200.000 ₫ để nhận giảm 300.000 ₫ hoặc quà
[██████████████░░░░░░░░░░]
     500k        1tr                    3tr
   mẫu thử     quà mini           giảm giá / quà lớn
```

### Sự kiện
Thêm sự kiện "Đơn 3 triệu nhận quà" vào trang Sự kiện.

## Ngoài phạm vi
Email marketing, quảng cáo, tích điểm, đếm lượt dùng voucher.

## Kiểm tra
Test mốc tiền (dưới, đúng, trên mốc; bớt hàng), popup một lần mỗi ngày, 4 ngôn ngữ, sáng/tối, màn hình điện thoại, đặt thử một đơn.

## Đã làm và cách chỉnh
- Mốc tiền và mức giảm: `Beauty/Model/Reward/Policy.php` (tính theo tỷ giá 26.300).
- Luật giỏ hàng mới: GlowLab milestone 3tr, GlowLab milestone gift, mã GLOWNEW (chạy `glowlab:coursework`).
- Tắt giảm 300.000 ₫: Marketing > Cart Price Rules > GlowLab milestone 3tr > Active = No (thanh tiến độ vẫn còn chữ).
- Popup: `voucher-popup.phtml`; mỗi trình duyệt một lần mỗi ngày.

## Đã kiểm tra
Test PHP rewards (23), tet, input. Giỏ khách: dưới mốc, trên mốc, đổi sang quà, đổi lại giảm giá, bớt số lượng.
Ảnh chụp popup (VI, FR nền tối trên điện thoại), giỏ nhỏ, trang giỏ hàng máy tính và điện thoại.

## Chưa kiểm tra
Đặt đơn thật đến trang thành công, khách đã đăng nhập (VIP), điện thoại thật, Safari, giỏ nhỏ tiếng Trung.
