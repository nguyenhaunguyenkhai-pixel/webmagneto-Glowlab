# Thiết kế: GlowLab hướng B (làm đẹp toàn bộ và Việt hóa)

Trạng thái: **đã duyệt, đã làm ngày 2026-12-03**

## Mục đích
Web demo môn học trông đồng bộ và dùng tiếng Việt trên các trang khách đi qua. Hướng A đã xong.

## Mục tiêu
1. Giao diện tiếng Việt ở: trang chủ, danh mục, tìm kiếm, sản phẩm, giỏ hàng, thanh toán, đăng nhập, đăng ký, Routine Finder.
2. Trang sản phẩm có mô tả ngắn, bước trong routine và sản phẩm đi kèm.
3. Giỏ hàng gọn hơn, có nút tiếp tục mua sắm.
4. Chân trang chia cột: giới thiệu, danh mục, hỗ trợ, đăng ký nhận tin.
5. Trang tìm kiếm không còn ô So sánh và Yêu thích trống ở cột bên.

## Không làm
- Không dịch trang quản trị, email, nội dung trang chính sách.
- Không đổi tiền tệ (giữ USD), không đổi giá, phí vận chuyển, đường dẫn (URL).
- Không cấu hình Braintree, không đặt đơn hàng thật.
- Không tạo store view thứ hai, không làm TweetsAbout.

## Các cách Việt hóa đã xét
| Cách | Được | Mất |
|---|---|---|
| Tự soạn file dịch | Không cài gì thêm, câu chữ đồng nhất | Dễ sót ở trang ít dùng |
| **Gói có sẵn (đã chọn)** | Phủ nhiều câu | Mã bên ngoài, có câu chưa tự nhiên |
| Store view tiếng Việt riêng | Chuyển được Anh/Việt | Hai bộ nội dung |

Người dùng chọn gói có sẵn.

## Chọn gói
So trên 61 câu của các trang chính và các file `en_US.csv` của những module liên quan:

| | community-engineering/language-vi_vn | mageplaza |
|---|---|---|
| Số dòng | 8.071 | 10.967 |
| Thiếu trong 61 câu | 0 | 2 |
| Phủ chuỗi lõi | 83,2% | 82,2% |
| Cần module phụ | Không | `mageplaza/module-core` |

**Chọn `community-engineering/language-vi_vn` 0.0.10** (OSL-3.0/AFL-3.0), cài bằng Composer từ Packagist, khoảng 0,6 MB.
Duyệt bản thiết kế này nghĩa là cho phép cài gói đó.

Hạn chế đã thấy: một số câu dịch cứng ("Shop By" thành "Mua sắm bằng") và có 18 câu lệch ký hiệu `%1`. Các câu hiện trên những trang ở mục tiêu 1 sẽ được ghi đè bằng `i18n/vi_VN.csv` của theme.

## Cách làm
| Việc | Cách |
|---|---|
| Ngôn ngữ | Cài gói; đặt `general/locale/code = vi_VN` cho store view mặc định |
| Câu chữ riêng | `theme/i18n/vi_VN.csv`; câu viết cứng trong `home.phtml` được bọc `__()` |
| Lời chào | `Chào mừng đến với GlowLab!` |
| Danh mục | Tên theo store view: Chăm sóc da, Trang điểm, Chăm sóc cơ thể, Nước hoa. URL giữ nguyên |
| Thuộc tính | Nhãn và giá trị (loại da, vấn đề da, bước routine…) theo store view; giá trị gốc giữ nguyên để lệnh seed vẫn chạy |
| Sản phẩm | Giữ tên tiếng Anh (tên thương mại); thêm mô tả ngắn tiếng Việt; gợi ý đi kèm theo bước kế tiếp trong routine |
| Dữ liệu | Một lệnh mới `bin/magento glowlab:vietnamize`, chạy lại nhiều lần không tạo trùng |
| Giao diện | Layout và CSS trong theme `GlowLab/beauty` |

Phác thảo chân trang (điện thoại: 1 cột):

```
GlowLab            Danh mục           Hỗ trợ                 Nhận tin
Mỹ phẩm demo       Chăm sóc da        Tìm kiếm phổ biến      [email] [Đăng ký]
cho môn học        Trang điểm         Đơn hàng và đổi trả
                   Chăm sóc cơ thể    Liên hệ
                   Nước hoa
```

## Rủi ro cần kiểm tra
- Font tiêu đề Georgia có thể hiển thị dấu tiếng Việt xấu; nếu vậy đổi font tiêu đề.
- Chữ tiếng Việt dài hơn có thể làm vỡ menu hoặc nút trên điện thoại.
- Locale `vi_VN` đổi cách hiện giá và ngày.
- Mô tả sản phẩm là nội dung mẫu, không nêu công dụng chữa trị.

## An toàn
Sao lưu cơ sở dữ liệu, `composer.json`, `composer.lock`, theme và module trước khi đổi.
Quay lại: đặt locale về `en_US`.

## Hoàn thành khi
- Đi hết các trang ở mục tiêu 1 trên máy tính và điện thoại, không còn câu tiếng Anh ngoài tên sản phẩm, tên thương hiệu và thành phần.
- Mục tiêu 2 đến 5 nhìn thấy được; thêm vào giỏ và Routine Finder vẫn chạy.
- Mã module, theme được chép về `WEB MAGNETO2/GlowLab/`.

## Người làm tự quyết
Câu chữ tiếng Việt, khoảng cách, kích thước, theo màu sẵn có.

## Cài lại trên máy khác
1. `composer require community-engineering/language-vi_vn:0.0.10`
2. Chép module và theme, `setup:upgrade`, `glowlab:seed`, `glowlab:images`, `glowlab:vietnamize`.
3. `config:set --scope=stores --scope-code=default` cho: `general/locale/code` = vi_VN, `design/header/welcome`, `design/footer/copyright`, `carriers/flatrate/title` và `name`, `payment/checkmo/title`.
4. `setup:static-content:deploy -f vi_VN`, `indexer:reindex`, `cache:flush`.

## Chưa kiểm tra
- Bước thanh toán thứ hai và trang đặt hàng thành công (không đặt đơn).
- Trang tài khoản sau đăng nhập, email.
