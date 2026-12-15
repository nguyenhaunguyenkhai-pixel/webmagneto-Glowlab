# Thiết kế: Đợt 15, giao diện kiểu tạp chí với ảnh tạo bằng AI

Trạng thái: **đã làm giao diện ngày 2026-12-04; còn thiếu 11 ảnh** (Canva hết lượt)

## Mục đích
GlowLab đẹp và sang như ảnh mẫu người dùng gửi (bố cục thoáng, chữ có chân lớn, ảnh có nắng),
**giữ nguyên màu hồng mận và kem** hiện tại.

## Khách thấy gì
```
┌ G GlowLab     [ Tìm sản phẩm, hoạt chất...       ]   Tài khoản  Giỏ hàng ┐
│        CHĂM SÓC DA · TRANG ĐIỂM · CƠ THỂ · NƯỚC HOA · ƯU ĐÃI             │
│  ─ MỸ PHẨM GLOWLAB                                                       │
│  Chăm sóc dịu nhẹ                    ảnh tràn ngang: chai, hũ            │
│  cho *làn da rạng rỡ*                trên bệ đá, nắng xiên               │
│  [TÌM QUY TRÌNH →]  Xem sản phẩm                                         │
├──────────────────────────────────────────────────────────────────────────┤
│  ─ ƯU ĐÃI                                        KẾT THÚC SAU 02:11:35   │
│  Giá tốt *có hạn*                                                        │
│  [-25%]     [-20%]     [-30%]     [-25%]     [-20%]                      │
│  ảnh        ảnh        ảnh        ảnh        ảnh                         │
│  Tên · giá mới · ~~giá cũ~~ · chấm màu                                   │
├ Danh mục (4 ảnh) · Dành cho bạn · Sản phẩm nổi bật · Câu chuyện · Quy trình ┤
```
Điện thoại: một cột, thẻ ưu đãi vuốt ngang.

## Phạm vi
Đầu trang, menu, trang chủ, thẻ sản phẩm (trang chủ và danh mục).
**Chưa làm:** bố cục trang chi tiết sản phẩm, giỏ hàng, thanh toán (chỉ đổi theo phông chữ, nút chung).

## Không làm
Thêm thương hiệu khác, băng chuyền nhiều ảnh bìa, số "đã bán" hay "sắp hết" bịa ra, trang "Cửa hàng".

## Cách làm giao diện
Sửa theme `GlowLab/beauty` đang có. Viết theme mới (Hyvä) hay mua theme thì phải làm lại các chức năng
đã có và tốn thêm, nên không chọn.

## Ảnh (người dùng chọn: tạo bằng AI)
| Ảnh | Số lượng |
|---|---|
| Ảnh bìa ngang | 1 |
| Sản phẩm | 10 |
| Danh mục | 4 |

- Công cụ: **Canva** (trình tạo ảnh AI). Có thể trừ lượt AI trong tài khoản Canva của bạn; mình chưa biết giá.
- Nội dung gửi đi: chỉ mô tả cảnh chụp và chữ nhãn "GlowLab". Không gửi dữ liệu cá nhân.
- Tải về máy: khoảng 15 tệp ảnh từ Canva, ước chừng vài MB mỗi tệp. Cách tải bản đủ nét chưa được thử.
- **Làm thử 2 ảnh trước** (ảnh bìa và 1 sản phẩm) để bạn xem. Bạn đồng ý mới làm tiếp 13 ảnh.
- AI hay viết sai chữ trên nhãn: ảnh sai chữ thì làm lại; làm lại hai lần vẫn sai thì để nhãn trơn.
- Ảnh chọn màu son và dung tích nước hoa vẫn là hình vẽ cũ trong đợt này.

## Ưu đãi
Giảm giá thật của Magento cho 5 sản phẩm (20 đến 30%), kết thúc sau 7 ngày. Đồng hồ đếm đến đúng
ngày đó; hết hạn thì khối ưu đãi tự ẩn. Bạn đổi giá và ngày trong trang quản trị.

## Ràng buộc và rủi ro
- Ảnh AI là **minh họa**, không phải hàng thật.
- Giữ sáng/tối, 4 ngôn ngữ, điện thoại, các chức năng đã có.
- **Phải tắt web đang mở ra internet** trước khi sửa.
- Sao lưu cơ sở dữ liệu, theme, module, ảnh sản phẩm: `~/Sites/magento-backups/2026-12-04-truoc-dot15/`.

## Hoàn thành khi
- Trang chủ giống tinh thần ảnh mẫu ở máy tính và điện thoại, sáng và tối.
- Giá giảm ở thẻ, trang sản phẩm và giỏ hàng khớp nhau.
- Đổi 4 ngôn ngữ không còn chữ chưa dịch ở phần mới.
- Mã và ảnh chép về `WEB MAGNETO2/GlowLab/`.
- **Bạn xem và nhận xét** độ đẹp.

## Người làm tự quyết
Câu chữ, khoảng cách, cỡ chữ, chọn 5 sản phẩm giảm giá, lời mô tả ảnh.

## Thêm khi làm
- Ảnh: có **ảnh bìa, serum, mascara** (bản gốc ở `docs/anh-thu-dot15/goc/`). Canva báo hết lượt, nên
  8 sản phẩm và 4 ảnh danh mục **vẫn là hình vẽ**.
- Lấy ảnh đủ nét qua một thiết kế tạm trong Canva tên "Blank cream image holder" (trang 1 do Canva tự
  sinh, không dùng). Có thể xóa trong Canva.
- Mã: `ViewModel/Offers.php`, `web/js/countdown.js`, `home.phtml`, cuối `glowlab-theme.css` (mục Đợt 15).
- Ưu đãi: mascara 30%, serum 25%, toner 25%, kem dưỡng 20%, lotion 20%, đến 2026-12-10. Múi giờ cửa hàng
  đang là America/New_York nên đồng hồ hết vào khoảng trưa 11/12 giờ Việt Nam. Máy chưa bật cron.
- Chưa làm so với thiết kế: mục menu "Ưu đãi", chấm màu trên thẻ.
- Không chạy `tools/draw_brand.py` nữa nếu muốn giữ ảnh chụp (lệnh đó vẽ đè lên).
- Sao lưu: `~/Sites/magento-backups/2026-12-04-truoc-dot15/`.

## Đã thử
Trang chủ ở 1280, 900, 500 điểm ảnh và nền tối (Chrome chạy ẩn); chữ phần mới ở EN, 中文, FR; giá giảm của
mascara khớp giữa thẻ, trang sản phẩm và giỏ hàng; danh mục hiện giá cũ; giỏ hàng, quy trình, quét da,
giới thiệu mở được.

## Chưa kiểm tra
Điện thoại thật, Safari, trang thanh toán sau khi đổi đầu trang, đồng hồ khi hết giờ, **Bật web** với mã mới
(chế độ chạy thật).

- Ngày 2026-12-04: người dùng yêu cầu gia hạn ưu đãi đến **2027-01-15** (thay cho 2026-12-10 ở trên).
