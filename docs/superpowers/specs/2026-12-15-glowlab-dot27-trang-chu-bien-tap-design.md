# Đợt 27: Trang chủ kiểu biên tập (2026-12-15)

Yêu cầu: làm trang chủ sang trọng, lấy cảm hứng từ một trang thương hiệu nước hoa do bạn gửi. Chỉ làm trang chủ; các trang khác giữ nguyên.
Chỉ lấy ý tưởng bố cục, không dùng ảnh, chữ hay logo của trang đó.

## Đã làm
- Ảnh bìa phủ toàn màn hình, một câu lớn in hoa giãn chữ ở giữa, nút viền trắng, chữ "Cuộn xuống" có vạch chạy.
- Thanh mục phụ dính ở đầu màn hình khi cuộn (Quà Tết, Ưu đãi, Bộ sưu tập, Chọn lọc, Tìm quy trình).
- Các khối bên dưới: tiêu đề in hoa giãn chữ, ảnh vuông không bo góc, tên sản phẩm in hoa nhỏ, khối quy trình nền đen.
- Giữ chế độ Tết (đồng hồ đếm ngược nằm trong ảnh bìa) và chế độ thường.
- Ảnh bìa vẫn là `hero-tet.jpg` / `hero.jpg`. Nếu có video ngắn của sản phẩm, có thể thay thế.

## Đã kiểm tra
Ảnh chụp máy tính (chế độ Tết và thường), nền tối, điện thoại; không tràn ngang.

## Chưa kiểm tra
4 ngôn ngữ ngoài tiếng Việt, điện thoại thật, Safari. CSS cũ của ảnh bìa `gl-hero` còn trong file nhưng không còn dùng.

## Chỉnh lại sau khi xem (2026-12-15)
Bạn thấy chữ in hoa giãn rộng "rất AI" và màu đen lạ so với web. Đã trả về màu và kiểu chữ cũ:
khối quy trình lại nền đỏ đô, tiêu đề, tên sản phẩm, ảnh bo góc như trước; thanh mục phụ và ảnh bìa dùng cùng bộ chữ (Playfair cho tiêu đề, Be Vietnam Pro cho chữ nhỏ), không in hoa.
Sửa nút "Tạo quy trình của tôi" bị chữ tối trên nền đỏ ở chế độ Tết. Giữ lại: ảnh bìa toàn màn hình và thanh mục phụ dính khi cuộn.
