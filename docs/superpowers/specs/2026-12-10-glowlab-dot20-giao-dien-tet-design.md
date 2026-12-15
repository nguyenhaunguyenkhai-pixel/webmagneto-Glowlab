# Thiết kế: Đợt 20, giao diện Tết Nguyên Đán

Trạng thái: **đã duyệt, đã làm ngày 2026-12-10**

## Mục đích
Trước Tết, web có không khí xuân: màu đỏ và vàng, lời chúc, đếm ngược đến Tết, quà Tết và lì xì.
Sau Tết bật/tắt lại bằng một công tắc, **không phải sửa mã**.

Mùng 1 Tết Đinh Mùi 2027 là **thứ Bảy 6/2/2027** (còn 58 ngày kể từ 10/12/2026).

## Khách thấy gì
```
┌ Chúc mừng năm mới 2027 · Miễn phí giao hàng đơn từ ... · Nhận lì xì GLOWTET ┐   ← dải mới, nền đỏ
│ logo        tìm kiếm                                         🌙  tài khoản   │
├──────────────────────────────────────────────────────────────────────────────┤
│  ─ XUÂN ĐINH MỰI                                  (hoa mai/đào rơi nhẹ)      │
│  Tết đến, rạng rỡ                          ảnh bìa Tết: hộp quà đỏ vàng,    │
│  *đón xuân mới*                            cành đào/mai, mỹ phẩm GlowLab    │
│  [CHỌN QUÀ TẾT →]   Còn 58 ngày · 04 giờ ...   đếm ngược đến mùng 1         │
├──────────────────────────────────────────────────────────────────────────────┤
│  QUÀ TẾT: 3 hộp quà (Combo) · Ưu đãi · Lịch giao hàng và nghỉ Tết            │
```

## Các cách đã xét
| Cách | Được | Mất |
|---|---|---|
| **A. Lớp "Chế độ Tết" đặt lên giao diện hiện có (đề xuất)** | Đổi màu bằng biến CSS, bật/tắt trong quản trị, giữ sáng/tối, 4 ngôn ngữ, điện thoại, mọi chức năng cũ | Vẫn là web GlowLab, màu hồng mận pha thêm đỏ vàng |
| B. Làm lại toàn bộ giao diện kiểu Tết | Khác hẳn | Nhiều việc, dễ vỡ chức năng cũ, sau Tết phải làm lại |
| C. Chỉ thêm dải thông báo | Nhanh nhất | Không đủ "không khí Tết" |

## Phạm vi (cách A)
| Phần | Việc |
|---|---|
| Công tắc | Stores > Configuration > GlowLab > **Tết**: Bật/Tắt, ngày bắt đầu và hết hạn (mặc định tự bật 10/12/2026, tự tắt 20/2/2027) |
| Màu | Đỏ đô và vàng đồng thay màu nhấn (nút, tiêu đề, dải đầu trang); nền kem giữ nguyên; có bản nền tối |
| Dải đầu trang | Lời chúc năm mới, mã lì xì, ngày giao hàng cuối; bấm × thì ẩn trong phiên |
| Trang chủ | Ảnh bìa Tết, tiêu đề "Tết đến, rạng rỡ", đếm ngược đến mùng 1, khối "Quà Tết" nằm trên khối Ưu đãi |
| Hiệu ứng | Cánh hoa mai/đào rơi nhẹ ở đầu trang chủ; **tắt khi khách chọn giảm chuyển động** (prefers-reduced-motion) và trên điện thoại yếu |
| Quà Tết | Danh mục mới **Quà Tết** (menu), 3 hộp quà Tết (bundle: Làm sạch, Dưỡng ẩm, Trang điểm với bao bì đỏ vàng) |
| Lì xì | Mã `GLOWTET` giảm 8%, mỗi khách 1 lần, hết hạn cùng chế độ Tết |
| Lịch | Trang con "Lịch giao hàng dịp Tết": ngày đặt cuối, thời gian nghỉ, ngày mở lại |
| Ngôn ngữ | 4 ngôn ngữ: Tết Nguyên Đán / Lunar New Year / 春节 / Nouvel An lunaire |
| Ảnh | Ảnh bìa và 3 ảnh hộp quà Tết (xem mục Ảnh) |

## Ảnh
Bạn có thể đưa ảnh thật (thư mục Drive như lần trước) hoặc mình tạo ảnh bằng AI. Chưa có ảnh thì dùng
**ảnh vẽ nền đỏ vàng** làm tạm, không chờ.

## Không làm
Tải nhạc, video tự phát, âm thanh, bốc thăm lì xì ngẫu nhiên, tích điểm, đổi logo, đổi tên cửa hàng.

## Ràng buộc
- Chạy được ở sáng/tối, 4 ngôn ngữ, điện thoại. Không làm chậm trang chủ đáng kể.
- Không đổi dữ liệu cũ; tắt công tắc là web trở về như hiện tại.
- Phải **tắt web đang mở ra internet** trước khi sửa, và thử **Bật web** sau cùng.
- Sao lưu cơ sở dữ liệu, mã, theme.
- Chữ "Chúc mừng năm mới", ngày nghỉ, mã và mức giảm là **dữ liệu tự đặt** (ghi vào `du-lieu-tu-dat-can-thay.md`).

## Cần bạn xác nhận (mình tự đặt nếu bạn không trả lời)
1. **Ngày nghỉ Tết** của cửa hàng: mình đặt nghỉ 30 Tết (5/2) đến mùng 5 (10/2), mở lại mùng 6 (11/2); đơn đặt trước **3/2** giao kịp.
2. **Mã lì xì** `GLOWTET`, giảm **8%**.
3. **Nguồn ảnh**: đưa ảnh thật hay để mình tạo ảnh AI/ảnh vẽ?

## Hoàn thành khi
- Bật công tắc: trang chủ, danh mục Quà Tết, giỏ hàng có màu Tết; tắt công tắc: web như cũ.
- Hộp quà Tết thêm giỏ được; mã `GLOWTET` giảm đúng; kết hợp với mẫu thử và PayPal không lỗi.
- Đếm ngược đúng giờ Việt Nam. Hiệu ứng hoa rơi tắt được. Ảnh chụp ở máy tính, điện thoại, sáng, tối.
- Mã chép về `WEB MAGNETO2/GlowLab/`.

## Người làm tự quyết
Tông đỏ vàng cụ thể, kiểu dải đầu trang, tên 3 hộp quà, câu chữ chúc Tết.

## Thêm khi làm
- Mã: `Model/Tet/` (Settings, Window), `Observer/AddTetHandle.php` (thêm layout `glowlab_tet` khi bật),
  `view/frontend/templates/tet-bar.phtml`, `web/js/tet.js`, `ViewModel/TetGifts.php`, `Console/Command/TetCommand.php`,
  `data/tet.json`, home.phtml và cuối `glowlab-theme.css` (mục Đợt 20). Hướng dẫn: `docs/huong-dan-che-do-tet.md`.
- Ảnh bìa và 3 ảnh hộp quà: bản vẽ đầu bị bạn từ chối; bản hiện tại **ghép từ ảnh chụp thật** trong Drive (nước hoa đỏ Nodo,
  tẩy rửa, kem dưỡng ẩm, mascara) cùng huy hiệu, dải đỏ vàng và hoa đào. Canva hết lượt tạo ảnh AI. Hàm `tet_photos()` trong
  `tools/draw_brand.py` (nguồn ảnh: `docs/anh-san-pham-drive/`). Mỗi hộp quà hiện ảnh một món chính, không phải cả bộ.
- Menu gọn lại ở rộng 1200 đến 1459 để thêm mục Quà Tết không xuống dòng.
- Danh mục Quà Tết không tự ẩn sau khi tắt chế độ Tết.

## Đã thử
Bật, tắt, quá hạn: bật hiện dải, ảnh bìa, đếm ngược, khối quà; tắt hoặc quá hạn thì trang chủ như cũ. Giao diện sáng và tối
ở 1280 và 500 điểm ảnh. Chữ ở 4 ngôn ngữ (dải, trang lịch). Mã GLOWTET giảm 8% (hộp quà và serum). Bài kiểm tra ngày: 9 mục.

## Chưa kiểm tra
Đặt đơn có hộp quà Tết (cả với PayPal), trang danh mục Quà Tết ở điện thoại thật, hoa rơi trên máy yếu, Safari,
khối Ưu đãi cùng lúc với Tết, **Bật web** với mã mới, đồng hồ đếm khi qua mùng 1.
