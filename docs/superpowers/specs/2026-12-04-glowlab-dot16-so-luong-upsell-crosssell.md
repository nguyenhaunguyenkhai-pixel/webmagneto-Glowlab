# Đợt 16: nút − + số lượng, up-sell và cross-sell

Trạng thái: **đã làm ngày 2026-12-04** (người dùng yêu cầu làm ngay, không qua bước duyệt thiết kế)

## Đã làm
- Nút − + ở ô số lượng: trang sản phẩm, sản phẩm nhóm, giỏ hàng, giỏ thu nhỏ.
  Ở giỏ hàng và giỏ thu nhỏ, bấm xong web tự cập nhật. Muốn bỏ hẳn món hàng thì bấm thùng rác.
  Mã: `web/js/qty.js`, `templates/qty.phtml`.
- Up-sell (cuối trang sản phẩm) và cross-sell (trang giỏ hàng) cho 10 sản phẩm GL. Các "sản phẩm liên
  quan" có từ trước được giữ nguyên.

## Gợi ý đang đặt (sửa ở Catalog > Products > Related Products, Up-Sells, and Cross-Sells)
| Sản phẩm | Up-sell | Cross-sell |
|---|---|---|
| Nước tẩy trang | Serum, Serum cấp ẩm | Sữa rửa mặt, Toner |
| Sữa rửa mặt | Nước tẩy trang, Serum | Toner, Kem dưỡng |
| Toner | Serum, Serum cấp ẩm | Sữa rửa mặt, Kem dưỡng |
| Serum | Serum cấp ẩm, Kem dưỡng | Toner, Kem dưỡng |
| Serum cấp ẩm | Serum, Kem dưỡng | Toner, Kem dưỡng |
| Kem dưỡng | Serum, Serum cấp ẩm | Sữa rửa mặt, Toner |
| Mascara | Son, Nước hoa | Nước tẩy trang, Son |
| Son | Nước hoa | Mascara, Nước tẩy trang |
| Lotion | Nước hoa | Nước hoa, Sữa rửa mặt |
| Nước hoa | Son | Lotion, Son |

Cross-sell không hiện món đã có trong giỏ. Dữ liệu liên kết nằm trong cơ sở dữ liệu: cài trên máy khác
phải gắn lại.

## Đã thử
Trang sản phẩm (tăng, giảm, không xuống dưới 1), giỏ thu nhỏ và giỏ hàng (tự cập nhật số tiền), hai khối
gợi ý bằng tiếng Việt, khung điện thoại.

## Chưa kiểm tra
Sản phẩm nhóm (COMBO), điện thoại thật, Safari, tiếng Anh, Trung, Pháp của phần mới, chế độ Bật web.
