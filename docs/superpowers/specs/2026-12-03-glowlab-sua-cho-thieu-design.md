# Thiết kế: GlowLab, sửa chỗ còn thiếu (hướng A)

Trạng thái: **đã duyệt và làm xong ngày 2026-12-03**

## Mục đích
Cửa hàng không còn chỗ nhìn như chưa làm xong. Đối tượng là người xem web tại https://magento.test/.

## Mục tiêu
1. Velvet Lipstick và Bloom Eau de Parfum có ảnh ở trang chủ, danh mục và trang sản phẩm.
2. Lời chào đầu trang là `Welcome to GlowLab!`.
3. Kết quả Routine Finder hiển thị dạng thẻ có ảnh sản phẩm.

## Không làm
- Không sửa trang sản phẩm, giỏ hàng, chân trang, cột bên.
- Không Việt hóa cả web, không đổi tiền tệ.
- Không đổi cách Routine Finder chọn sản phẩm hay thêm vào giỏ.
- Không làm TweetsAbout.

## Các cách đã xét
| Hướng | Được | Mất |
|---|---|---|
| **A. Sửa chỗ còn thiếu (đã chọn)** | Nhanh, ít rủi ro | Thay đổi nhìn thấy không lớn |
| B. Làm đẹp toàn bộ | Đồng bộ | Tốn công, phải kiểm tra nhiều trang |
| C. Thêm tính năng | Hợp bài thuyết trình | Không làm web đẹp hơn |

Người dùng chọn A.

## Hiện trạng đã kiểm tra
- Magento chạy Docker tại `~/Sites/magento`, mã nằm trong `src/`.
- `GL-PERFUME` và `GL-LIPSTICK` (sản phẩm cha) không có ảnh. Các biến thể đều có.
- Module có sẵn `media/products/GL-PERFUME.jpg` và `GL-LIPSTICK.jpg`.
- Lệnh `glowlab:images` gắn ảnh và bỏ qua sản phẩm đã có ảnh.
- Lời chào nằm trong cấu hình `design/header/welcome`, phạm vi store view 1.
- Bản module trong thư mục môn học cũ hơn bản đang chạy; theme `GlowLab/beauty` chưa có bản sao ở đó.

## Cách làm
| Việc | Cách | Tệp / lệnh |
|---|---|---|
| Ảnh | Chạy lại lệnh sẵn có, rồi reindex và xóa cache | `bin/magento glowlab:images` |
| Lời chào | Đổi giá trị cấu hình (tiếng Anh, vì phần còn lại của web là tiếng Anh) | `bin/magento config:set` |
| Routine Finder | Thêm ảnh vào từng bước, xếp thành lưới thẻ | `ViewModel/Routine.php`, `templates/routine.phtml`, `web/css/glowlab.css` |

Phác thảo kết quả (máy tính: 3 thẻ mỗi hàng; điện thoại: 1 cột):

```
[ ảnh          ]  [ ảnh          ]  [ ảnh          ]
1. Makeup Remover 2. Cleanser       3. Toner
Gentle Cleansing  Soft Foam         Calming Toner
$9.00             $11.00            $12.00
            [ Add Full Routine to Cart ]
```

Bước không có sản phẩm phù hợp vẫn hiện thẻ với chữ "No matching product yet".

## An toàn
- Sao lưu các tệp sẽ sửa và giá trị lời chào cũ trước khi đổi.

## Hoàn thành khi
- Trang chủ, `/makeup.html`, `/perfume.html` không còn ảnh logo Magento cho hai sản phẩm trên.
- Đầu trang hiện `Welcome to GlowLab!`.
- Routine Finder hiện thẻ có ảnh ở chiều rộng máy tính và điện thoại; nút thêm cả bộ vào giỏ vẫn hoạt động.
- Mã đang chạy (module và theme) được chép về `WEB MAGNETO2/GlowLab/` để có bản nộp.

## Người làm tự quyết
Khoảng cách, bo góc, kích thước ảnh, theo màu sẵn có của theme.

## Thay đổi khi làm
- Chạy lại `glowlab:images` chưa đủ: sản phẩm cha trả về ảnh của biến thể qua `getImage()` nên bị bỏ qua. Đã sửa `ImagesCommand.php` để đọc giá trị lưu của chính sản phẩm.
