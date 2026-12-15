# Kế hoạch: GlowLab sửa chỗ còn thiếu

Thiết kế: `../specs/2026-12-03-glowlab-sua-cho-thieu-design.md`
Cách thực hiện: làm trực tiếp trong phiên (người dùng đã duyệt "lập kế hoạch rồi làm"). Không dùng git vì thư mục môn học không phải repo.

Gốc mã đang chạy: `~/Sites/magento/src`. Lệnh Magento: `~/Sites/magento/bin/magento`.

## Việc 1: Sao lưu, ảnh, lời chào
- [x] Chép `app/code/GlowLab` và giá trị `design/header/welcome` cũ vào `~/Sites/magento-backups/2026-12-03/`.
- [x] `glowlab:images` → mong đợi "Image added: GL-LIPSTICK", "Image added: GL-PERFUME".
- [x] `config:set --scope=stores --scope-code=default design/header/welcome "Welcome to GlowLab!"`
- [x] `indexer:reindex`, `cache:flush`.

## Việc 2: Thẻ ảnh cho Routine Finder
- [x] `ViewModel/Routine.php`: thêm `small_image` vào select; thêm `getImageUrl(Product $product): string` dùng `Magento\Catalog\Helper\Image`, id `category_page_grid`.
- [x] `templates/routine.phtml`: mỗi bước có sản phẩm hiện `<img>` (alt là tên, đã escape).
- [x] `web/css/glowlab.css`: lưới 3 cột, 1 cột dưới 640px.
- [x] Xóa cache và static của `glowlab.css`.

## Việc 3: Kiểm tra
- [x] Trang chủ, `/makeup.html`, `/perfume.html`: đủ ảnh, đúng lời chào.
- [x] Routine Finder: da Oily, máy tính và điện thoại; "Add Full Routine to Cart" thêm được vào giỏ.
- [x] Không có lỗi mới trong `var/log`.

## Việc 4: Bản nộp
- [x] Chép `app/code/GlowLab/Beauty` vào `WEB MAGNETO2/GlowLab/Beauty` và theme vào `WEB MAGNETO2/GlowLab/theme-beauty` (sao lưu bản cũ trước).
- [x] `diff -rq` không còn khác biệt.

## Cần để ý
- Sản phẩm không có ảnh → helper trả ảnh placeholder, thẻ không vỡ.
- Bước không có sản phẩm → thẻ chỉ có tên bước và "No matching product yet".
- Tên sản phẩm dài → xuống dòng trong thẻ.
