# Thiết kế: Đợt 9, logo mới và ảnh sản phẩm

Trạng thái: **đã duyệt, đã làm ngày 2026-12-03**

## Mục đích
Cả web và sản phẩm mang đúng nhận diện của thương hiệu.

## Mục tiêu
1. Logo mới (chữ G cùng ngôi sao) ở đầu trang, bản cho nền tối, trang thanh toán, biểu tượng tab trình duyệt.
2. Ảnh của 10 sản phẩm hiện có (kể cả các màu son, dung tích nước hoa) mang logo mới.
3. Ảnh bìa trang chủ và 4 ảnh danh mục cũng mang logo mới.

## Giả định (người dùng chưa trả lời, sửa nếu sai)
- Tên thương hiệu vẫn là **GlowLab**: đầu trang gồm biểu tượng G và chữ "GlowLab".
- "Cập nhật sản phẩm" là **đổi ảnh**, không thêm, bớt hay đổi thông tin sản phẩm.
- Chưa có file logo gốc: vẽ lại dạng vector theo ảnh đã gửi. Màu và nét sẽ **gần giống**, không trùng tuyệt đối.

## Không làm
Xóa nội dung demo (đợt 10), trợ lý AI (đợt 11), chụp ảnh sản phẩm thật, logo trong email đơn hàng,
đụng tới 4 biến thể mới của sản phẩm tẩy trang.

## Các cách đã xét
| Việc | Chọn | Cách khác và lý do bỏ |
|---|---|---|
| Logo | Vẽ lại bằng SVG | Dùng thẳng ảnh 236×180: mờ khi phóng, không hợp nền tối |
| Ảnh sản phẩm | Vẽ lại hình minh họa có logo mới | Dán logo đè lên ảnh cũ: lệch, lộ chữ cũ. Ảnh chụp thật: chưa có |

## Cách làm
| Phần | Việc |
|---|---|
| Logo | `logo.svg`, `logo-dark.svg`, favicon trong theme |
| Ảnh | Viết lệnh vẽ lại ảnh; `glowlab:images` thêm tùy chọn thay ảnh cũ của đúng các sản phẩm GL |
| An toàn | Sao lưu cơ sở dữ liệu, theme, module và thư mục ảnh sản phẩm trước khi thay |

## Ràng buộc và rủi ro
- Ảnh mới vẫn là **hình minh họa**. Bán hàng thật cần ảnh chụp sản phẩm thật.
- Thay ảnh sẽ gỡ ảnh cũ khỏi các sản phẩm GL, kể cả ảnh bạn tự thêm cho chúng (nếu có, người làm báo trước khi gỡ).

## Hoàn thành khi
- Không còn logo trăng khuyết ở trang khách xem, sáng và tối, máy tính và điện thoại.
- Trang chủ, danh mục, sản phẩm, giỏ hàng hiện ảnh mới.
- Mã và ảnh chép về `WEB MAGNETO2/GlowLab/`.

## Người làm tự quyết
Phông chữ đi cạnh biểu tượng, bố cục hình minh họa, khoảng cách.

## Thêm khi làm
- Lệnh vẽ: `Beauty/tools/draw_brand.py` (cần macOS có Google Chrome). Chạy:
  `python3 tools/draw_brand.py <thư mục module> <thư mục theme> <thư mục tạm>`.
- Thay ảnh sản phẩm: `bin/magento glowlab:images --replace`. Chỉ gỡ ảnh đặt tên theo mã sản phẩm
  (`GL-...jpg`); ảnh tự thêm tay được giữ. Ảnh mới có đuôi `_1` nên trình duyệt không dùng ảnh cũ đã lưu.
- Lúc làm, bản đầu của lệnh thay ảnh bị lỗi giữa chừng và xóa mất vài file ảnh cũ; đã khôi phục từ bản
  sao lưu rồi chạy lại thành công.
- Biểu tượng tab: `theme/Magento_Theme/web/favicon.ico` (chữ G trắng trên nền màu thương hiệu).
- Chữ "GlowLab" trong logo dùng phông Georgia của máy người xem.
- Sao lưu: `~/Sites/magento-backups/2026-12-03-dot9/` (db.sql, code, theme, product-media.tar).

## Cài lại trên máy khác
Như các đợt trước. Máy đã có ảnh cũ thì chạy thêm `glowlab:images --replace`.

## Chưa kiểm tra
Safari và điện thoại thật; trang quản trị; email đơn hàng (chưa đổi logo).
