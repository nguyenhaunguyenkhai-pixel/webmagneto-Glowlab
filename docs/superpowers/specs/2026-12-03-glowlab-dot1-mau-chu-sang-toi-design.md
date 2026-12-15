# Thiết kế: Đợt 1, màu mới, phông chữ mới, chế độ sáng/tối

Trạng thái: **đã duyệt, đã làm ngày 2026-12-03**

## Mục đích
Web cuốn hút hơn và người xem chọn được nền sáng hoặc tối. Đây là đợt 1 trong 4 đợt:
màu và phông, rồi giá VNĐ và nội dung sản phẩm, rồi gợi ý theo sở thích, rồi 4 ngôn ngữ.

## Mục tiêu
1. Mọi trang khách xem dùng bộ màu A và phông Playfair Display (tiêu đề) + Be Vietnam Pro (chữ thường).
2. Có nút sáng/tối ở đầu trang, dùng được trên máy tính và điện thoại, kể cả trang thanh toán.
3. Lần đầu theo cài đặt của thiết bị; sau khi bấm thì trình duyệt nhớ lựa chọn.
4. Chuyển trang không bị chớp nền sáng khi đang ở chế độ tối.

## Không làm
Giá, nội dung sản phẩm, gợi ý, ngôn ngữ (các đợt sau). Trang quản trị. Vẽ lại bố cục hay ảnh sản phẩm.

## Bộ màu A
| Vai trò | Sáng | Tối |
|---|---|---|
| Nền trang | #FBF6F2 | #1E1618 |
| Mặt thẻ | #FFFFFF | #2A1F22 |
| Chữ | #3B2A2C | #F5E9E6 |
| Nhấn | #A8475C | #E8949F |
| Viền | #EBD3CC | #4A363B |
| Chữ trên nền nhấn | #FFFFFF | #2A1015 |

## Các cách làm sáng/tối
| Cách | Được | Mất |
|---|---|---|
| **Biến màu CSS + một nút JavaScript (chọn)** | Một bộ CSS, đổi tức thì | Phải phủ thêm các thành phần của Luma còn màu cố định |
| Hai theme Magento riêng | Tách bạch | Tải lại trang, duy trì hai bộ, vướng bộ nhớ đệm |

Chọn cách đầu.

## Cách làm
- Theme `GlowLab/beauty`: khai báo biến màu; thay mã màu cố định trong `glowlab-theme.css` và `glowlab.css` bằng biến.
- Phông: nạp từ Google Fonts trong `default_head_blocks.xml`, có phông dự phòng khi mất mạng. Không tải tệp phông về máy.
- Một đoạn script nhỏ trong `<head>` đặt chế độ trước khi vẽ trang (đúng chính sách CSP của Magento).
- Nút là `<button>` có nhãn đọc được cho trình đọc màn hình, dùng được bằng bàn phím; câu chữ qua `__()`.
- Lưu lựa chọn trong `localStorage`; nếu trình duyệt chặn thì vẫn đổi được cho trang đang xem.

## Rủi ro cần kiểm tra
- Cửa sổ giỏ hàng nhỏ, gợi ý tìm kiếm, hộp thoại, bảng, ô nhập, thông báo lỗi, menu điện thoại, trang thanh toán trong chế độ tối.
- Ảnh sản phẩm có nền sáng, sẽ nằm trong khung bo góc.
- Chữ trên nền đạt tương phản tối thiểu 4,5:1.

## An toàn
Sao lưu theme và module trước khi sửa. Quay lại bằng cách chép bản sao lưu.

## Hoàn thành khi
Đi qua trang chủ, danh mục, tìm kiếm, sản phẩm, giỏ, thanh toán, đăng nhập, đăng ký, Routine Finder
ở cả hai chế độ, máy tính và điện thoại; không có chữ khó đọc hay mảng trắng lạc lõng.
Mã chép về `WEB MAGNETO2/GlowLab/`.

## Thêm khi làm
- `etc/csp_whitelist.xml` cho phép Google Fonts; `web/images/logo-dark.svg` cho nền tối.
- Sao lưu: `~/Sites/magento-backups/2026-12-03-dot1/`.
