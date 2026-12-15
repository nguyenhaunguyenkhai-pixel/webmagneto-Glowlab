# Thiết kế: Đợt 4, bốn ngôn ngữ

Trạng thái: **đã duyệt, đã làm ngày 2026-12-03**

## Mục đích
Khách chọn được thứ tiếng mình đọc, và cả trang đổi theo.

## Mục tiêu
1. Bốn ngôn ngữ: Tiếng Việt (mặc định), English, 中文 (giản thể), Français.
2. Có nút đổi ngôn ngữ ở đầu trang, cạnh nút sáng/tối, trên máy tính, điện thoại và trang thanh toán.
3. Đổi ngôn ngữ thì ở nguyên trang đang xem; giỏ hàng, sở thích và chế độ sáng/tối giữ nguyên.
4. Dịch giao diện và nội dung GlowLab: trang chủ, "Dành cho bạn", Routine Finder, danh mục,
   thuộc tính và giá trị, giới thiệu và mô tả 10 sản phẩm, lời chào, chân trang, tên phương thức giao hàng và thanh toán.

## Không làm
Dịch trang quản trị, email, trang chính sách (CMS), đánh giá của khách. Đổi tiền tệ theo ngôn ngữ.
Tự chọn ngôn ngữ theo trình duyệt. Tên sản phẩm và tên thành phần giữ tiếng Anh.

## Các cách đã xét
| Cách | Được | Mất |
|---|---|---|
| **Mỗi ngôn ngữ một store view, dịch cả nội dung (người dùng chọn)** | Chuẩn Magento, đổi trọn vẹn | Nhiều việc dịch |
| Store view, chỉ dịch giao diện | Nhanh | Còn mô tả tiếng Việt ở trang tiếng khác |
| Công cụ dịch tự động bên ngoài | Rất nhanh | Phụ thuộc dịch vụ ngoài, khó kiểm soát |

## Cách làm
| Phần | Việc |
|---|---|
| Store view | `default` (đổi tên "Tiếng Việt"), thêm `en`, `zh`, `fr`; locale `vi_VN`, `en_US`, `zh_Hans_CN`, `fr_FR` |
| Đường dẫn | Giữ nguyên, không thêm mã ngôn ngữ vào URL; Magento nhớ lựa chọn bằng cookie |
| Tiền tệ | VND cho cả bốn; cách viết số theo từng ngôn ngữ (ví dụ `450.000 ₫`, `₫450,000`) |
| Gói ngôn ngữ | Dùng gói đã có sẵn trên máy, không tải thêm |
| Câu chữ giao diện | `theme/i18n/` cho từng ngôn ngữ |
| Nội dung | Một file dữ liệu mỗi ngôn ngữ trong module; lệnh `bin/magento glowlab:vietnamize` mở rộng để tạo store view và ghi cả bốn ngôn ngữ, chạy lại không tạo trùng |
| Xuất xứ, hạn dùng | Đang dùng chung mọi ngôn ngữ nên phải đổi sang theo store view |
| Phông chữ | Chữ Trung dùng phông sẵn của thiết bị |

Phác thảo đầu trang:
```
GlowLab        [Tìm sản phẩm...]   [giỏ]  [☾]  [VI ▾]
                                              Tiếng Việt
                                              English
                                              中文
                                              Français
```

## Ràng buộc và rủi ro
- Lệnh ghi đè nội dung sửa tay trong quản trị, như hiện nay.
- Chữ tiếng Pháp dài hơn có thể làm vỡ menu, nút trên điện thoại.
- Gói có sẵn có thể thiếu hoặc dịch cứng; câu hiện trên các trang chính được ghi đè trong theme.
- Bản dịch phần GlowLab do người làm tự dịch, **chưa có người bản ngữ rà lại**.
- Không nêu công dụng chữa bệnh trong bất kỳ bản dịch nào; giữ câu "nội dung mẫu".
- Sao lưu cơ sở dữ liệu, theme và module trước khi sửa.

## Hoàn thành khi
- Đổi qua lại bốn ngôn ngữ trên trang chủ, danh mục, tìm kiếm, sản phẩm, giỏ, thanh toán (bước đầu),
  đăng nhập, đăng ký, Routine Finder: ở nguyên trang, không còn chữ tiếng Việt trên ba bản kia
  (trừ tên riêng), giá vẫn là VNĐ.
- 10 sản phẩm có đủ các mục mô tả ở cả bốn ngôn ngữ.
- Đọc được ở chế độ sáng, tối và trên điện thoại.
- Mã chép về `WEB MAGNETO2/GlowLab/`.

## Người làm tự quyết
Câu chữ dịch, kiểu nút, khoảng cách.

## Thêm khi làm
- Gói `magento/language-zh_hans_cn` và `language-fr_fr` trên máy **rỗng** (không có file dịch), khác với điều đã giả định.
  Câu chữ Trung và Pháp được dịch tay trong `theme/i18n/`, chỉ phủ các câu hiện trên những trang chính.
  Thông báo lỗi và trang ít dùng có thể còn tiếng Anh.
- Magento chỉ tạo đường dẫn cho store view mới từ trang quản trị, nên lệnh tự gọi phần đó.
- Dữ liệu dịch: `GlowLab/Beauty/data/lang/{vi,en,zh,fr}.json` (thay `data/content_vi.json`).
- Sao lưu: `~/Sites/magento-backups/2026-12-03-dot4/`.

## Cài lại trên máy khác
Sau các bước của các đợt trước: `setup:upgrade`, `glowlab:vietnamize` (tạo store view, đặt locale, tiền tệ,
lời chào), `config:set currency/options/allow USD,VND`,
`setup:static-content:deploy -f vi_VN en_US zh_Hans_CN fr_FR`, `indexer:reindex`, `cache:flush`.

## Chưa kiểm tra
Bước thanh toán thứ hai, trang đặt hàng thành công, trang tài khoản sau đăng nhập, thông báo lỗi nhập liệu,
bản dịch chưa được người bản ngữ rà.
