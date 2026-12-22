# Dữ liệu tự đặt, phải thay trước khi bán thật

Các thông tin dưới đây **không có thật**. Web không còn chữ "demo", nên khách sẽ tưởng là thật.
Thay hết trước khi đưa web lên mạng cho khách dùng.

| Mục | Đang hiển thị | Sửa ở đâu |
|---|---|---|
| Điện thoại | 1900 0000 (chưa kiểm tra số này có chủ hay không) | `theme-beauty/Magento_Theme/templates/glowlab-contact.phtml` và `glowlab-footer.phtml` |
| Zalo | GlowLab Official | `glowlab-contact.phtml` |
| Địa chỉ | Tầng 2, 18 đường Hoa Sen, phường Ánh Dương, TP. HCM | `glowlab-footer.phtml`, `theme-beauty/i18n/*.csv` |
| Email | hello@glowlab.example (không nhận được thư) | `glowlab-footer.phtml` |
| Giờ làm việc | 8:00 đến 20:00 hằng ngày | `i18n/*.csv` |
| Đổi trả | 7 ngày, chưa mở, còn bao bì | `i18n/*.csv` |
| Giao hàng | 2 đến 5 ngày làm việc | `i18n/*.csv` |
| Năm thành lập | 2024, TP. HCM | `Beauty/view/frontend/templates/about.phtml`, `i18n/*.csv` |
| 3 sự kiện | 12/12, 20/12, 10/01/2027 | `Beauty/view/frontend/templates/events.phtml` |
| Mô tả, thành phần, cách dùng, dung tích | của 10 sản phẩm | `Beauty/data/lang/*.json` rồi chạy `glowlab:vietnamize`, hoặc sửa trong trang quản trị |
| Xuất xứ, hạn dùng | Việt Nam, 36 tháng | như trên |
| Giá, tồn kho | toàn bộ | Trang quản trị > Catalog > Products |
| Ảnh sản phẩm | ảnh do AI tạo hoặc từ thư mục "ảnh web" (xem đợt 30), không phải ảnh chụp hàng thật | Trang quản trị > Catalog > Products |
| Ảnh bìa trang chủ | ảnh do AI tạo | `theme-beauty/web/images/hero.jpg` |
| Biến thể và combo | dung tích lotion, màu mascara, Soft Blush, 3 combo (giá, màu, mô tả) | Catalog > Products |
| Giá giảm | 5 sản phẩm giảm 20 đến 30%, hết ngày 2027-01-15 | Products > Advanced Pricing > Special Price |

**Thành phần là mục rủi ro nhất:** khách dị ứng sẽ dựa vào đó. Chỉ bán khi đã ghi đúng theo nhãn thật.

## Cố ý không đặt
- **Chứng nhận** (không thử nghiệm trên động vật, không paraben...): đã gỡ, vì đó là lời khẳng định cần giấy tờ.
- **Số tài khoản ngân hàng, mã ví:** khách chọn chuyển khoản hoặc ví thì web báo cửa hàng sẽ liên hệ gửi thông tin.
  Cửa hàng phải tự liên hệ khách.

## Còn phải làm trong trang quản trị
- Email cửa hàng đã điền bằng địa chỉ `@glowlab.example` (không có thật): form Liên hệ và email đơn hàng chưa tới được ai.
- Trang "Chính sách riêng tư và cookie" vẫn là văn bản mẫu của Magento (Content > Pages).
- Các đơn thử 000000002 đến 000000004 nên hủy.
- 4 biến thể ảo bạn thêm cho nước tẩy trang vẫn mang giá trị "(demo)" trong dữ liệu (khách không thấy).

## Đợt 18 (2026-12-07)
- Mẫu thử, quà, bản mini: tên, giá, dung tích, thành phần; ảnh là hình vẽ.
- Thành phần và cách dùng của son, nước hoa, phấn má, mascara, dưỡng thể.
- Mức nhận quà 19 và 38 USD, giá VIP 10%, mã GLOWTHANKS 5%.
- Nội dung trang Cam kết chính hãng (gồm thời hạn 7 ngày) và 3 bài Cẩm nang.

## Ảnh từ Drive "ảnh web" (2026-12-07)
- Sản phẩm mới (giá USD gốc): chống nắng 17, tẩy tế bào chết 12, sữa tắm 11, kem tay 7, 3 nước hoa 38,
  phấn mắt 16, kem nền 5 màu 15. Tên, mô tả, cách dùng, số lượng tồn 500 đều tự đặt; chưa có thành phần.
- "SPF50+ PA++++" lấy từ chữ trên ảnh, chưa có giấy tờ kiểm nghiệm.
- Ảnh có chữ khác tên trên web: serum (ảnh ghi Radiance Serum), kem dưỡng (Hydra Silk Cream),
  sữa rửa mặt (Gentle Cleansing Foam), phấn má (Soft Flush Blush). Dung tích trên ảnh cũng có chỗ khác
  (dưỡng thể ghi 500 ml, web bán 200 và 400 ml; nước hoa ghi 50 ml cho cả 3 dung tích).

## Dung tích sản phẩm mới (2026-12-07)
Giá USD gốc, tự đặt: chống nắng 30ml 12 / 50ml 17; tẩy tế bào chết 100g 7 / 250g 12; sữa tắm 250ml 7 / 500ml 11;
kem tay 30g 5 / 50g 7; mỗi nước hoa 30ml 25 / 50ml 38 / 100ml 60. Mọi dung tích dùng chung một ảnh.

## Đợt 20, Tết (2026-12-10)
- Lời chúc, mã GLOWTET giảm 8%, giá hộp quà (85% tổng món), tên 3 hộp quà, ảnh bìa và ảnh hộp quà (hình vẽ).
- Lịch Tết: đặt đến 3/2/2027, nghỉ 5/2 đến 10/2, mở lại 11/2; nội dung trang "Lịch giao hàng dịp Tết".

## Đợt 21, Tết năm Mùi (2026-12-11)
- Huy hiệu Dê và họa tiết (tự vẽ vector), câu chữ về Dê, tên các thẻ "Biếu mẹ / Tặng bạn gái / Cho chính mình",
  tên "Lì xì đầu xuân", lời cảm ơn, lời nhắn trang 404.

- Ảnh AI cảnh Dê và bộ sản phẩm (Tết 2027), không phải ảnh chụp hàng thật.

## Cài đặt cửa hàng (2026-12-14)
Điền trong Stores > Configuration, tất cả đều tự đặt:

| Mục | Giá trị | Sửa ở đâu |
|---|---|---|
| Tên, điện thoại, giờ làm việc | GlowLab, 1900 0000, 8:00 - 20:00 | General > General > Store Information |
| Địa chỉ cửa hàng và kho gửi | Tầng 2, 18 đường Hoa Sen, phường Ánh Dương, TP. Hồ Chí Minh 700000 | như trên; Sales > Shipping Settings > Origin |
| Mã số thuế | 0000000000 (giữ chỗ) | Store Information > VAT Number |
| Email | hello, donhang, hotro, uudai, lienhe `@glowlab.example` | General > Store Email Addresses; General > Contacts |
| Chính sách giao hàng và đổi trả (4 ngôn ngữ) | 2 đến 5 ngày, đổi trả 7 ngày | Sales > Shipping Settings > Shipping Policy Parameters |
| Địa chỉ, logo trên hóa đơn | như trên | Sales > Sales > Invoice and Packing Slip Design |
| Mô tả SEO (4 ngôn ngữ) | một câu giới thiệu | Content > Design > Configuration |
| Tên website, nhóm cửa hàng | GlowLab, GlowLab Store | Stores > All Stores |

Kèm theo: múi giờ Asia/Ho_Chi_Minh, đơn vị kg, tuần bắt đầu thứ Hai.

## Giao dịch mẫu trong trang quản trị (2026-12-14)
Để hai trang Sales > Transactions và Sales > Billing Agreements có nội dung khi trình bày.
**Không có đồng tiền nào được thu hay hoàn qua các bản ghi này.**

- 6 giao dịch mã `GL-TXN-<số đơn>` (5 thu tiền theo hóa đơn, 1 hoàn tiền) gắn vào các đơn đã có hóa đơn.
- 1 thỏa thuận thanh toán `B-GLOWLAB0001` cho một khách đã đăng ký. Bấm Cancel trên bản ghi này sẽ lỗi vì PayPal không biết nó.
- Đơn lập hóa đơn sau ngày này không tự sinh giao dịch (COD, chuyển khoản, ví là thanh toán ngoại tuyến).
- Xóa trước khi bán thật. Bản sao lưu trước khi thêm: `~/Sites/magento-backups/2026-12-14-truoc-du-lieu-giao-dich/`.

## Đợt 25, marketing (2026-12-14)
- Mốc 3.000.000 ₫, giảm 300.000 ₫ hoặc tặng kem chống nắng 30ml, mã GLOWNEW 5%, sự kiện "Đơn 3 triệu nhận quà".

## Đợt 28 (2026-12-15)
- Quy tắc điểm (đã đổi ở đợt 29, xem bên dưới): trước đó 1 điểm cho 10.000 ₫.
- Nhắc mua lại sau 30 ngày, nhắc giỏ hàng bỏ quên sau 24 giờ (kèm mã GLOWNEW 5%).
- Email người gửi là địa chỉ bạn đã điền ở Store Email Addresses. Chưa có SMTP thật.
- Đơn thử 000000022 (đã hoàn tiền, đã trả về khách vãng lai) do mình tạo khi thử điểm thưởng.

## Đợt 29 (2026-12-19)
- Quy tắc điểm mới: **1 điểm cho 1.000 ₫**, hạng Bạc 2.000, Vàng 5.000, đổi 1.000 điểm lấy mã 5% hạn 60 ngày.
- Điểm danh +5 mỗi ngày, +30 khi đủ 7 ngày liền; vòng quay 1 lần/ngày (5, 10, 20, 30, 100 điểm); mời bạn: người mời +100, người mới +50, tối đa 20 lần.
- Liên hệ giữ chỗ (sửa trong `ViewModel/Contact.php`): Zalo `https://zalo.me/0900000000` (tên "GlowLab Official"), Facebook, Instagram, TikTok `.../glowlab.example`.
- Nội dung các trang FAQ, đổi trả (7 ngày), bảo hành (48 giờ báo hư hỏng, 30 ngày với sản phẩm hỏng khi dùng, hạn dùng còn ít nhất 12 tháng lúc giao), vận chuyển (nội thành 1 đến 2 ngày), bảo mật: do mình soạn, **hãy đọc và sửa cho đúng cách bạn vận hành** (Content > Pages).
- 28 mô tả ngắn sản phẩm, 56 ảnh phụ (cắt từ ảnh sản phẩm), 4 ảnh sự kiện (cắt từ ảnh sản phẩm).
- Danh mục Nước hoa đã tắt (Catalog > Categories > Nước hoa > Enable Category: No).

## Đợt 30 (2026-12-21)

- 21 ảnh sản phẩm **do AI tạo** (Figma, mô hình gpt-image) theo phong cách bộ "ảnh web", thay cho hình vẽ: toner, serum HA, son (và 3 màu),
  nước tẩy trang, 3 combo, 2 bản mini, 3 màu phấn má, mascara nâu, 2 quà tặng, 3 mẫu thử. Chữ "GlowLab" và tên sản phẩm trên nhãn
  là mình ghép thêm; tên tiếng Anh trên nhãn (Balancing Toner, Hyaluronic Serum, Micellar Makeup Remover, Cleansing Foam, Body Lotion)
  có thể khác tên trên web.
- Các màu son, màu phấn má là cùng một ảnh đã đổi màu; mascara nâu là ảnh mascara có chổi tô màu nâu.
- 18 ảnh phụ mới (cận cảnh, đóng khung) cho 9 sản phẩm trên, cắt từ ảnh AI.
- Ảnh minh họa bệ đá trống (`GlowLab_Beauty::images/empty-podium.jpg`, do AI tạo) cho giỏ hàng trống và trang 404.
- Ảnh cũ: `~/Sites/magento-backups/2026-12-21-truoc-dot30/`.

## Tài khoản khách thử (2026-12-22)

- Khách thường (nhóm General), dùng để so giá với khách VIP khi demo: `khach.thuong@glowlab.test`, mật khẩu `Glow0c09f8be!a`.
  Chỉ có trên máy này (bản xuất dữ liệu không chứa khách hàng). Đổi hoặc xóa ở Customers > All Customers.
- Khách VIP: tài khoản của bạn (nhóm VIP).

## Đợt 31, nhóm khách hàng (2026-12-22)

Sửa trong `Model/Groups/Catalog.php` rồi chạy `bin/magento glowlab:groups`:
- Nhóm đổi tên: General → Member, Wholesale → Spa Partner, Retailer → Student. Điều kiện vào nhóm và mô tả là mình soạn.
- Đối tác spa: từ 6 sản phẩm cùng loại giảm 15%. Sinh viên: mã `GLOWSTUDENT` giảm 10% hàng chăm sóc da (xác minh thẻ làm tay).
- VIP: miễn phí giao hàng, vào sale sớm 2 ngày.
- Lịch sale: cuối năm (VIP −15% từ 22/12, thành viên −10% từ 24/12, hết 31/12/2026); 8/3 (VIP −15% từ 4/3, thành viên −10% từ 6/3, hết 9/3/2027);
  6/6 (VIP −20% từ 3/6, thành viên −12% từ 5/6, hết 8/6/2027).

## Mã QR ví điện tử (2026-12-22)
- `GlowLab/Beauty/view/frontend/web/images/momo-qr.jpg` là **mã MoMo thật của bạn** (không phải dữ liệu tự đặt). Muốn đổi ví: thay tệp ảnh
  cùng tên rồi triển khai lại static. Muốn bỏ: xóa ảnh và phần `gl-wallet` trong `web/template/payment/ewallet.html`, `wallet-success.phtml`.
- Đơn thử 000000026 (khách vãng lai, ví điện tử) còn trong quản trị.
