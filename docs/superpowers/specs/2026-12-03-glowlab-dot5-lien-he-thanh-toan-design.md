# Thiết kế: Đợt 5, sửa hiển thị, liên hệ nhanh, thanh toán

Trạng thái: **đã duyệt, đã làm ngày 2026-12-03**

## Mục đích
Khách đọc được chân trang và Routine Finder, hỏi được cửa hàng ngay, và đặt hàng với biểu mẫu hợp với Việt Nam.

## Mục tiêu
1. Cột "Hỗ trợ" ở chân trang không còn bị gãy dòng khó đọc (ở 800px mỗi mục nằm gọn một dòng nếu đủ chỗ, tối thiểu không còn một chữ rơi riêng).
2. Khung chọn loại da ở Routine Finder gọn, thẳng hàng với nhãn và nút, nằm giữa trang.
3. Cụm nút liên hệ nhanh cố định bên trái màn hình.
4. Thanh toán và ước tính phí ở giỏ hàng không còn ô Quốc gia, Mã bưu chính.
5. Có ba cách thanh toán: Thu tiền khi nhận hàng, Chuyển khoản ngân hàng, Ví điện tử (mô phỏng).

## Không làm
Cổng thanh toán thật, chat trực tiếp có người trả lời, chatbot AI, sổ địa chỉ trong trang tài khoản,
trực quan hóa quy trình dưỡng da (đợt 8).

## Các cách đã xét
| Việc | Chọn | Cách khác và lý do bỏ |
|---|---|---|
| Tư vấn | Bảng câu hỏi thường gặp và đường tới trang Liên hệ | Gắn chat của bên ngoài: cần tài khoản, gửi dữ liệu khách ra ngoài |
| Thanh toán | Phương thức ngoại tuyến của Magento | Cổng thật (VNPay, MoMo): cần tài khoản doanh nghiệp và khóa API |
| Quốc gia | Cố định Việt Nam, ẩn ô | Xóa trường khỏi dữ liệu: Magento bắt buộc có quốc gia |

## Nút liên hệ nhanh
```
┌──┐
│☎ │  Điện thoại
│Z │  Zalo
│✉ │  Gửi tin nhắn  -> trang Liên hệ
│? │  Tư vấn        -> bảng nhỏ: câu hỏi thường gặp
└──┘
```
- Số điện thoại và Zalo là **thông tin demo**: bấm vào hiện bảng ghi rõ "demo", không gọi và không mở Zalo của ai.
  Có số thật thì đưa cho người làm để thay.
- Câu hỏi thường gặp: phí giao hàng, cách thanh toán, chọn sản phẩm theo loại da (dẫn tới Routine Finder),
  đổi trả. Câu trả lời chỉ nói điều web đang làm, mục đổi trả ghi là chính sách mẫu.
- Trên điện thoại gom thành một nút tròn góc dưới bên trái, bấm mới xổ ra, để không che nội dung.
- Không hiện ở trang thanh toán.

## Thanh toán
| Phần | Việc |
|---|---|
| Quốc gia | Mặc định và chỉ cho phép Việt Nam; ẩn ô |
| Mã bưu chính | Không bắt buộc với Việt Nam; ẩn ô |
| Địa chỉ | "Số nhà, tên đường", "Phường/Xã", "Tỉnh/Thành phố"; ẩn ô Bang/tỉnh riêng |
| Phương thức | Thu tiền khi nhận hàng, Chuyển khoản, Ví điện tử (mô phỏng, viết trong module) |
| Séc / Phiếu chuyển tiền | Tắt, vì không dùng ở Việt Nam |
| Ghi chú | Chuyển khoản và ví ghi rõ "demo, không chuyển tiền thật", không kèm số tài khoản hay mã QR |

## Ràng buộc
- Câu chữ mới có đủ bốn ngôn ngữ.
- Đọc được ở chế độ sáng, tối, trên điện thoại; nút dùng được bằng bàn phím, có nhãn.
- Sao lưu cơ sở dữ liệu, theme, module trước khi sửa.

## Hoàn thành khi
- Hai chỗ trong ảnh đã gọn ở màn hình rộng, hẹp và điện thoại.
- Đặt được **một đơn thử** trên máy với mỗi trong ba cách thanh toán (dữ liệu giả, không tiền thật),
  tới trang đặt hàng thành công. Các đơn thử còn lại trong trang quản trị.
- Cụm nút liên hệ hiện ở các trang khách xem trừ thanh toán.
- Mã chép về `WEB MAGNETO2/GlowLab/`.

## Người làm tự quyết
Biểu tượng, màu, khoảng cách, câu chữ.

## Thêm khi làm
- Mã mới: `Model/EWallet.php`, `Plugin/VietnamAddress.php`, `ViewModel/Shipping.php`, phần thanh toán ví trong
  `view/frontend/`; trong theme: `glowlab-contact.phtml`, `glowlab-contact.js`.
- Tỷ giá đã được lưu lại trong quản trị thành 1 USD = 26.300 ₫ (đợt 2 đặt 25.000). Giữ số này; lệnh
  `glowlab:vietnamize` giờ chỉ đặt 25.000 khi chưa có tỷ giá nào.
- Vì vậy phí giao hàng đang hiện 31.560 ₫, không còn 30.000 ₫. Bảng câu hỏi thường gặp lấy phí thật từ cấu hình.
- Ẩn dòng "You will be charged ... US$" ở bước thanh toán. Đơn hàng vẫn tính theo USD ở phía sau.
- Đơn thử của đợt này: 000000002 (COD), 000000003 (chuyển khoản), 000000004 (ví mô phỏng), dữ liệu giả.
- Sao lưu: `~/Sites/magento-backups/2026-12-03-dot5/`.

## Cài lại trên máy khác
Sau các bước của các đợt trước: `setup:upgrade`, `glowlab:vietnamize`, rồi `config:set` cho
`general/country/default` = VN, `general/country/allow` = VN, `general/country/optional_zip_countries` = VN,
`payment/checkmo/active` = 0, `payment/cashondelivery/active` = 1, `payment/banktransfer/active` = 1.
Sau đó `setup:static-content:deploy`, `indexer:reindex`, `cache:flush`.

## Chưa kiểm tra
Email đơn hàng, tiêu đề trang đặt hàng thành công sau khi đổi, đặt đơn bằng ba ngôn ngữ còn lại,
sổ địa chỉ trong trang tài khoản, bản dịch chưa được người bản ngữ rà.
