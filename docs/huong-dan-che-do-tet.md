# Chế độ Tết

Đã bật sẵn từ 10/12/2026 và tự tắt sau 20/2/2027. Mùng 1 Tết Đinh Mùi 2027 là thứ Bảy 6/2/2027.

## Bật, tắt, đổi ngày
Quản trị > Stores > Configuration > **GlowLab > Tet (Lunar New Year) mode**: công tắc Enabled, ngày đầu và cuối,
ngày mùng 1 (đích đếm ngược), ngày đặt hàng cuối, ngày nghỉ và mở lại, mã lì xì hiện trên dải.
Sau khi đổi: Save Config rồi **System > Cache Management > Flush Magento Cache**.
(Chưa bật cron nên trang đã lưu đệm không tự đổi khi sang ngày mới; quá hạn thì trình duyệt tự gỡ màu Tết,
nhưng nên Flush Cache sau 20/2.)

## Gồm những gì (đợt 20 và 21)
- **Câu chuyện năm Mùi (Dê)** xuyên suốt: huy hiệu Dê, đèn lồng, đường kẻ vàng dưới menu, băng "Dịu dàng như Dê, rạng rỡ cả năm",
  quà Tết theo người nhận, "Lì xì đầu xuân" (trang chủ và giỏ hàng), banner Quà Tết, nhãn trên hộp quà, chân trang, trang 404, lời cảm ơn sau đơn.
- Màu đỏ và vàng, dải chúc mừng ở đầu trang (bấm × để ẩn trong phiên), ảnh bìa Tết, đếm ngược đến mùng 1,
  hoa rơi nhẹ ở trang chủ (tắt khi máy chọn giảm chuyển động hoặc trên điện thoại).
- Danh mục **Quà Tết** với 3 hộp quà (giá bằng 85% tổng các món). Danh mục vẫn nằm trên menu sau Tết;
  muốn ẩn thì Catalog > Categories > Quà Tết > Enable Category = No.
- Mã lì xì **GLOWTET** giảm 8%: Marketing > Cart Price Rules > "GlowLab Tet li xi" (khách đã đăng nhập, mỗi người một lần,
  hết hạn 20/2/2027).
- Trang "Lịch giao hàng dịp Tết" (`/lich-giao-hang-tet`) ở 4 ngôn ngữ. **Ngày trong trang này nhập tay**; đổi ngày ở
  Content > Pages thì cũng nên đổi trong cấu hình.

## Đổi ảnh
Ảnh bìa: theme `web/images/hero-tet.jpg` (2400x1200, nửa trái sáng để đặt chữ). Ảnh hộp quà: ảnh sản phẩm trong quản trị.
Hiện ghép từ ảnh chụp sản phẩm; thay bằng ảnh Tết chụp riêng bất cứ lúc nào.

## Cài trên máy khác
Sau `glowlab:coursework`: `bin/magento glowlab:tet`, `glowlab:images`, reindex, flush cache.
