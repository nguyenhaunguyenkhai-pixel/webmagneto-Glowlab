# Thiết kế: Đợt 6, giới thiệu thương hiệu và menu mới

Trạng thái: **đã duyệt, đã làm ngày 2026-12-03**

## Mục đích
Khách mới biết GlowLab là ai, và từ thanh menu tìm được hàng mới, phần giới thiệu, sự kiện.

## Mục tiêu
1. Menu có thêm **Sản phẩm mới**, **Giới thiệu**, **Sự kiện**, trên máy tính và điện thoại.
2. Trang Giới thiệu: câu chuyện thương hiệu, điều cửa hàng theo đuổi, đường tới Routine Finder.
3. Trang Sự kiện: 3 sự kiện mẫu, mỗi cái có tên, thời gian, nơi diễn ra, mô tả ngắn.
4. Sản phẩm mới: một danh mục, chọn sản phẩm được trong quản trị.
5. Trang chủ có đoạn giới thiệu ngắn với nút "Tìm hiểu thêm". Chân trang có đường tới Giới thiệu và Sự kiện.

## Không làm
Đánh giá và trao đổi (đợt 7), blog, đăng ký tham gia sự kiện, sửa nội dung Giới thiệu/Sự kiện trong quản trị,
sao chép bố cục lecas.vn, đụng tới các biến thể mới của sản phẩm tẩy trang.

## Các cách đã xét
| Cách | Được | Mất |
|---|---|---|
| **A: trang viết trong mã, "Sản phẩm mới" là danh mục (người dùng chọn)** | Đủ 4 ngôn ngữ, đồng bộ giao diện, dễ chép sang máy khác | Sửa chữ phải sửa mã |
| B: trang CMS của Magento | Sửa được trong quản trị | 8 bản trang riêng lẻ, khó giữ trình bày đẹp |
| C: phần quản lý sự kiện riêng | Thêm, xóa sự kiện như chức năng thật | Nhiều việc hơn hẳn |

## Khách thấy gì
```
Chăm sóc da | Trang điểm | Chăm sóc cơ thể | Nước hoa | Sản phẩm mới | Giới thiệu | Sự kiện

GIỚI THIỆU                          SỰ KIỆN
[ảnh]  Câu chuyện GlowLab           ┌ 12/12  Tên sự kiện ──── Trực tuyến ┐
[ Dịu nhẹ ][ Rõ ràng ][ Hợp da ]    │ mô tả ngắn                        │
[ Tìm quy trình của tôi ]           └───────────────────────────────────┘
```

## Cách làm
| Phần | Việc |
|---|---|
| Trang | Module thêm `/glowlab/about` và `/glowlab/events`; giao diện theo phong cách hiện có |
| Menu | Module thêm hai mục Giới thiệu, Sự kiện sau các danh mục |
| Sản phẩm mới | Lệnh `glowlab:vietnamize` tạo danh mục (tên đủ 4 ngôn ngữ). Chỉ bỏ sẵn 3 sản phẩm **lúc mới tạo**; chạy lại không ghi đè lựa chọn của bạn |
| Ngôn ngữ | Câu chữ nằm trong `theme/i18n/`, đủ 4 thứ tiếng |
| Ảnh | Dùng lại ảnh sẵn có trong theme |

## Ràng buộc
- Nội dung thương hiệu và sự kiện là **nội dung mẫu**, trang ghi rõ "demo". Không bịa giải thưởng, chứng nhận,
  số khách hàng, địa chỉ cửa hàng thật hay công dụng chữa bệnh.
- Đọc được ở chế độ sáng, tối, trên điện thoại. Menu dài hơn không được vỡ ở màn hình hẹp, kể cả tiếng Pháp.
- Sao lưu cơ sở dữ liệu, theme, module trước khi sửa.

## Hoàn thành khi
- Ba mục menu bấm được và mở đúng trang ở cả 4 ngôn ngữ.
- Danh mục Sản phẩm mới hiện sản phẩm; bỏ hoặc thêm sản phẩm trong quản trị thì web đổi theo.
- Menu không gãy ở 800px, 1280px và trên điện thoại.
- Mã chép về `WEB MAGNETO2/GlowLab/`.

## Người làm tự quyết
Câu chữ, nội dung sự kiện mẫu, 3 sản phẩm bỏ sẵn, bố cục chi tiết, khoảng cách.

## Thêm khi làm
- Mã mới trong module: `Controller/About`, `Controller/Events`, `templates/about.phtml`, `templates/events.phtml`,
  `Plugin/MenuLinks.php`. Sửa chữ hoặc sự kiện mẫu ở hai file template và `theme/i18n/`.
- Danh mục "Sản phẩm mới" (`new-arrivals`) bỏ sẵn Hydrating Serum, Calming Toner, Velvet Lipstick.
  Đổi trong quản trị: Catalog > Categories > New Arrivals > Products in Category.
- Menu thu nhỏ chữ ở màn hình 768–1023px để 7 mục nằm một dòng.
- Sao lưu: `~/Sites/magento-backups/2026-12-03-dot6/`.

## Cài lại trên máy khác
Như các đợt trước: `setup:upgrade`, `glowlab:vietnamize` (tạo cả danh mục Sản phẩm mới), deploy, reindex, flush.

## Chưa kiểm tra
Thêm/bớt sản phẩm của danh mục từ trang quản trị (đây là chức năng sẵn có của Magento),
bản dịch chưa được người bản ngữ rà.
