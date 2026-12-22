# Đợt 30: Hình ảnh tinh tế hơn

Ngày: 2026-12-21. Trạng thái: đã duyệt và đã làm (2026-12-21).

## Mục đích

Web đang trông "đơn giản" chủ yếu vì hình ảnh không đồng bộ: phần lớn sản phẩm là ảnh chụp phong cách
bệ đá, nền kem, nắng xiên (bộ "ảnh web" từ Drive), nhưng khoảng 22 ảnh còn là hình vẽ phẳng đặt trên đĩa trắng.
Đợt này đưa mọi ảnh về một phong cách và làm giao diện nhẹ, thoáng, có chiều sâu hơn để khách tin đây là
một thương hiệu mỹ phẩm thật, từ đó muốn mua.

Ngoài phạm vi: chức năng bán hàng mới (flash sale, xem nhanh, mua kèm...) và chương trình marketing; để đợt sau.

## Hiện trạng đã rà

- Ảnh chụp, giữ nguyên: blush (chính), body scrub, body wash, cleanser, cream, eyeshadow, foundation và 5 màu,
  hand cream, lotion, mascara (chính), 5 dòng nước hoa, serum, sunscreen, 3 hộp quà Tết.
- Hình vẽ, cần làm lại (22 ảnh):
  - Sản phẩm bán trên web (9): `GL-TONER`, `GL-SERUM-HA`, `GL-LIPSTICK`, `GL-REMOVER`, `GL-COMBO-CLEAN`,
    `GL-COMBO-HYDRATE`, `GL-COMBO-MAKEUP`, `GL-MINI-CLEANSER`, `GL-MINI-LOTION`.
  - Ảnh biến thể màu (7): `GL-BLUSH-ROSE`, `-PEACH`, `-TERRACOTTA`; `GL-LIPSTICK-CLASSIC-RED`, `-CORAL`, `-ROSE-NUDE`;
    `GL-MASCARA-BROWN`.
  - Quà và mẫu thử, hiện trong giỏ hàng (5): `GL-GIFT-CLEANSER`, `GL-GIFT-LOTION`, `GL-SAMPLE-CREAM`,
    `GL-SAMPLE-SERUM`, `GL-SAMPLE-TONER`.
  - (`GL-MASCARA-BLACK` kiểm tra lại khi làm; nếu là hình vẽ thì làm cùng.)
- Font: tiêu đề Playfair Display, nội dung Be Vietnam Pro (cả hai có dấu tiếng Việt). CSS có 77 mã màu viết cứng
  ngoài các biến `--gl-*`.

## Cách làm (đã chọn)

### A1. Ảnh sản phẩm do AI tạo, cùng phong cách bộ ảnh hiện có

- Bạn đã chọn để Claude tạo ảnh bằng AI (công cụ tạo ảnh có sẵn trong phiên, ví dụ Canva).
- Một mô tả mẫu chung cho cả bộ: bệ đá vôi màu kem, nền be hồng, nắng chiếu xiên từ trái có bóng lá,
  đạo cụ hoa hồng phấn và vani, sản phẩm màu mận/kem/vàng đồng của GlowLab, ảnh vuông 1:1, sản phẩm chiếm
  khoảng 60% khung. Mô tả chỉ có mô tả sản phẩm, không có dữ liệu cá nhân.
- Chữ trên bao bì: AI hay vẽ sai chữ, nên yêu cầu nhãn trơn rồi mình ghép logo "G GlowLab" và tên ngắn lên
  bằng script (như cách đã làm ở `tools/draw_brand.py`).
- Biến thể màu: tạo một ảnh gốc cho mỗi dòng (son, phấn má), rồi đổi màu thân son / lòng phấn bằng script để
  các màu giống hệt nhau về bố cục.
- Combo: một ảnh xếp các món trong bộ cạnh nhau trên bệ đá.
- Mẫu thử và quà: chai nhỏ cùng phong cách, có nơ nhỏ để phân biệt là quà.
- Ảnh cũ được sao lưu; gắn ảnh mới bằng `glowlab:images` như hiện nay. Ghi vào `du-lieu-tu-dat-can-thay.md`
  là "ảnh do AI tạo".
- Ảnh phụ `_view2/_view3` của các sản phẩm này được tạo lại từ ảnh mới.

### A2. Màu và chữ (mình tự quyết)

- Gom 77 mã màu viết cứng về các biến `--gl-*` có sẵn, thêm `--gl-gold` dùng chung (không chỉ Tết).
  Kết quả: một màu chính (đỏ mận), một màu nhấn (vàng đồng), các tông kem/be; chế độ tối đi theo biến.
- Giữ Playfair Display nhưng dùng nét mảnh (400) và cỡ lớn hơn cho tiêu đề khối; thêm dòng chữ nhỏ in hoa,
  giãn chữ phía trên mỗi tiêu đề (ví dụ "BỘ SƯU TẬP", "ĐƯỢC YÊU THÍCH"), dịch đủ 4 ngôn ngữ.
- Giá: chữ số đều nét, ký hiệu ₫ nhỏ hơn.

### A3. Khoảng trắng và thẻ sản phẩm

- Tăng khoảng cách giữa các khối trang chủ (khoảng 72–96px trên máy tính, 48px trên điện thoại).
- Thẻ sản phẩm: bỏ viền, nền ảnh cùng tông kem, bo góc 12px, bóng đổ rất nhẹ chỉ khi rê chuột.
- Nhãn giảm giá thành nhãn nhỏ ở góc trên trái của ảnh.

### A4. Chuyển động nhẹ

- Khối nội dung hiện dần khi cuộn tới (một lần, dùng IntersectionObserver).
- Rê chuột lên thẻ: ảnh phóng nhẹ 1.04 và đổi sang ảnh phụ `_view2` nếu có.
- Bấm "Thêm vào giỏ": ảnh nhỏ bay vào biểu tượng giỏ.
- Tất cả tắt khi máy bật "giảm chuyển động".

### A5. Chi tiết nhỏ

- Khung xương nhấp nháy khi ảnh sản phẩm đang tải.
- Giỏ hàng trống và trang "không tìm thấy" có hình minh họa cùng phong cách và vài gợi ý sản phẩm.
- Biểu tượng vẽ riêng cho 3 danh mục ở trang chủ thay cho biểu tượng chung (nếu đang dùng biểu tượng).

## Ràng buộc

- Đủ 4 ngôn ngữ, sáng và tối, điện thoại; không chữ "demo".
- Không đổi dữ liệu giá, tên, mô tả sản phẩm.
- Sao lưu code, theme, ảnh và cơ sở dữ liệu trước khi làm.
- Web phải đang tắt khỏi internet khi sửa.

## Kiểm tra dự kiến

- So ảnh mới với ảnh cũ trên một bảng ghép để chắc cùng phong cách; xem trang danh mục, trang sản phẩm,
  giỏ hàng (quà, mẫu thử), trang chủ ở 375, 768, 1280, 1440 px, sáng và tối, vi/en/zh/fr.
- Chạy lại các bài test PHP/JS hiện có.

## Để người làm tự quyết

- Mô tả AI chi tiết cho từng ảnh, chọn ảnh tốt nhất trong các lần tạo.
- Giá trị CSS cụ thể (khoảng cách, thời gian hiệu ứng) miễn giữ tinh thần nhẹ, thoáng.

## Kết quả (2026-12-21)

Đã làm:
- 21 ảnh AI qua Figma (Canva hết lượt tạo ảnh), ghép nhãn GlowLab bằng script, đổi màu biến thể; 18 ảnh phụ.
  `GL-MASCARA-BLACK` vốn đã là ảnh chụp nên giữ nguyên. Gắn bằng `glowlab:images --replace --only=<SKU,...>` (thêm tùy chọn `--only`).
- `glowlab-dot30.css`: tiêu đề nét mảnh cỡ lớn hơn, ký hiệu ₫ nhỏ hơn, khoảng cách khối 92px (52px điện thoại), thẻ sản phẩm
  không viền với nền ảnh kem, khung xương nhấp nháy, nhãn giảm giá ở góc ảnh, khung nổi khi rê chuột thành nền trơn bo tròn.
- Rê chuột: ảnh phóng nhẹ và đổi sang ảnh cận cảnh `_view2` (`ViewModel/HoverImage.php`, một truy vấn cho cả trang; trang danh mục và trang tìm kiếm).
- `storefront.js`: bọc ký hiệu ₫, khối hiện dần khi cuộn (chỉ phần nằm dưới màn hình đầu), ảnh bay vào giỏ sau "Thêm vào giỏ hàng".
- Giỏ hàng trống (`theme Magento_Checkout/templates/cart/noItems.phtml`) và trang 404 ngoài Tết (`notfound.phtml`) có ảnh minh họa và
  4 sản phẩm gợi ý (`suggest-grid.phtml`); nội dung tiếng Anh mặc định của trang 404 được ẩn.
- Bỏ qua có lý do: gom 77 mã màu: phần lớn là bảng màu Tết và chính các biến `--gl-*`, không phải màu lạc; biểu tượng danh mục: trang chủ
  dùng ảnh chứ không dùng biểu tượng.

Đã kiểm tra (trình duyệt trong app): danh mục Chăm sóc da / Trang điểm ở 1440 và 1280, rê chuột (ảnh cận cảnh, khung nổi), thêm vào giỏ
(ảnh bay, sau đó đã xóa món thử), giỏ trống vi/zh, trang 404 (chế độ Tết), trang sản phẩm son đổi màu đổi ảnh, điện thoại 375 px,
chế độ tối; các bài test PHP/JS đều đạt.

Chưa kiểm tra: trang 404 khi tắt chế độ Tết, tiếng Pháp và tiếng Anh trên giỏ trống, Safari/Firefox, máy tính bảng. Trình duyệt đã từng mở
web có thể còn giữ ảnh cũ cùng tên tệp (ví dụ ảnh sữa rửa mặt ở mục "Mua kèm"): tải lại mạnh (Cmd+Shift+R) là hết.
