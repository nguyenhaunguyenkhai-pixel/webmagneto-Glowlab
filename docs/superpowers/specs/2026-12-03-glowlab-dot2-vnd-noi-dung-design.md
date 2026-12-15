# Thiết kế: Đợt 2, giá VNĐ và nội dung sản phẩm chi tiết

Trạng thái: **đã duyệt, đã làm ngày 2026-12-03**

## Mục đích
Người Việt đọc được giá ngay và biết đủ về sản phẩm trước khi mua.

## Mục tiêu
1. Mọi giá phía khách hiện bằng đồng Việt Nam, không có phần lẻ (ví dụ 450.000 ₫).
2. Phí vận chuyển là 30.000 ₫ cho cả đơn.
3. Mỗi sản phẩm trong 10 sản phẩm có: lời giới thiệu 2 đến 3 câu, mô tả chi tiết,
   cách dùng, kết cấu, dung tích, loại da phù hợp, vai trò từng thành phần, lưu ý và bảo quản.

## Không làm
Gợi ý theo sở thích (đợt 3), 4 ngôn ngữ (đợt 4), email, đơn hàng thật.

## Các cách đổi sang VNĐ
| Cách | Được | Mất |
|---|---|---|
| **Giữ giá gốc USD, hiển thị VNĐ theo tỷ giá (chọn)** | Ít rủi ro, quay lại dễ | Trang quản trị vẫn là USD; đơn hàng ghi cả hai |
| Đổi tiền tệ gốc sang VNĐ | Quản trị cũng là VNĐ | Phải ghi lại mọi giá, sửa lệnh seed, khó quay lại |

**Tỷ giá demo: 1 USD = 25.000 ₫.** Đây là số cố định tự đặt, không phải tỷ giá hiện hành.
Giá sản phẩm đều là số nguyên USD nên kết quả tròn.

## Cách làm
| Việc | Cách |
|---|---|
| Tiền tệ | Cho phép VND, đặt VND làm tiền tệ hiển thị của store view mặc định, đặt tỷ giá |
| Vận chuyển | Flat rate theo đơn (`type = O`), giá 1,2 USD tương đương 30.000 ₫ |
| Số lẻ | Kiểm tra giỏ hàng, thanh toán, bộ lọc giá; nếu còn hiện `,00` thì thêm cấu hình định dạng trong module |
| Nội dung | Mở rộng lệnh `glowlab:vietnamize`: ghi `description` và `short_description` theo store view |
| Thuộc tính mới | `gl_texture`, `gl_size`, `gl_how_to_use`, hiện ở bảng thông tin, giá trị theo store view |

Bố cục phần dưới trang sản phẩm:

```
[ Mô tả chi tiết ] [ Thông tin chi tiết ] [ Đánh giá ]
Giới thiệu ... / Thành phần và vai trò ... / Cách dùng ... / Lưu ý và bảo quản ...
```

## Quy tắc nội dung
- Là nội dung mẫu cho cửa hàng demo, trang sản phẩm ghi rõ điều này.
- Mô tả kết cấu, cách dùng, cảm giác. Không nêu công dụng chữa bệnh, không bịa chứng nhận, số liệu thử nghiệm hay đánh giá của khách.

## An toàn
Sao lưu cơ sở dữ liệu và mã trước khi đổi. Giỏ hàng thử trong trình duyệt có thể cần làm mới.

## Hoàn thành khi
Không còn "US$" ở trang chủ, danh mục, tìm kiếm, sản phẩm (kể cả khi chọn dung tích),
Routine Finder, giỏ hàng, thanh toán; 10 sản phẩm đủ các mục ở mục tiêu 3, đọc được ở cả hai chế độ sáng/tối
và trên điện thoại. Mã chép về `WEB MAGNETO2/GlowLab/`.

## Thêm khi làm
- `Plugin/VndPrecision.php` bỏ phần lẻ của VND (phía máy chủ và JavaScript).
- Nội dung 10 sản phẩm nằm trong `data/content_vi.json`; sửa ở đó rồi chạy lại `glowlab:vietnamize` (lệnh ghi đè nội dung sửa tay trong quản trị).
- Ẩn nút đổi tiền tệ. Tab "Chi tiết" đổi thành "Mô tả chi tiết".
- Sao lưu: `~/Sites/magento-backups/2026-12-03-dot2/`.

## Cài lại trên máy khác
Sau các bước của hướng B: `setup:upgrade`, `glowlab:vietnamize`, rồi `config:set` cho
`currency/options/allow` = USD,VND; `currency/options/default` = VND (stores/default);
`carriers/flatrate/type` = O; `carriers/flatrate/price` = 1.2. Sau đó `indexer:reindex`, `cache:flush`.

## Chưa kiểm tra
Bước thanh toán thứ hai, trang đặt hàng thành công, email, trang quản trị.
