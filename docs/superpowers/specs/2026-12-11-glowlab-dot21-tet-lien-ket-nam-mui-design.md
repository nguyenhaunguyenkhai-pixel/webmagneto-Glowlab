# Thiết kế: Đợt 21, Tết liên kết xuyên suốt, năm Đinh Mùi (Dê)

Trạng thái: **đã duyệt (sau khi xem bản xem thử), đã làm ngày 2026-12-11**

## Vì sao
Đợt 20 mới đổi màu, thêm dải, ảnh bìa và 3 hộp quà, nên Tết chỉ "phủ" lên trang chủ. Bạn muốn **liên kết**:
cả web cùng một câu chuyện Tết, và nhắc đến **năm Mùi (con Dê)**.

## Ý tưởng xuyên suốt: "Dịu dàng như Dê, rạng rỡ cả năm"
Dê (Mùi) tượng trưng cho hiền hòa, nhẹ nhàng, an lành. Đó cũng là điều GlowLab nói ("Chăm sóc dịu nhẹ").
Mọi chỗ trên web nói cùng một câu chuyện: **Xuân Đinh Mùi 2027: dịu dàng, an lành, rạng rỡ**.

## Bộ nhận diện Tết (dùng ở mọi trang)
| Thành phần | Mô tả |
|---|---|
| Huy hiệu Dê | Hình đầu Dê nét vàng, sừng xoắn, trong vòng tròn đỏ vàng, kèm chữ "Đinh Mùi 2027" (vẽ vector, giữ nét ở mọi cỡ) |
| Họa tiết | Hoa văn vàng nhạt (mây, đồng tiền, cánh đào) làm đường kẻ phân khối, viền hộp, nền chân trang |
| Màu | Đỏ đô, vàng đồng, kem (đã có từ đợt 20), thêm hồng đào cho điểm nhấn |
| Chữ | Giữ Playfair; từ "Xuân", "Dê" in nghiêng vàng |

## Khách thấy gì
```
Mọi trang:   [dải chúc]  ·  mép trên có hai đèn lồng nhỏ đung đưa
             đường kẻ vàng hoa văn dưới menu  ·  chân trang có băng "Chúc mừng năm Mùi" + huy hiệu Dê

Trang chủ:   ảnh bìa  →  băng "Xuân Đinh Mùi 2027: Dịu dàng như Dê, rạng rỡ cả năm" (câu chuyện, huy hiệu)
             →  Chọn quà theo người nhận: [Biếu mẹ] [Tặng bạn gái] [Cho chính mình]  (mỗi thẻ → 1 hộp quà)
             →  Quà Tết  →  Lì xì đầu xuân (mẫu thử và quà tặng đã có, đổi tên và phong bao đỏ)  →  Ưu đãi ...
Danh mục:    tiêu đề có huy hiệu nhỏ; riêng Quà Tết có banner Dê và lời chúc
Sản phẩm:    hộp quà có nhãn "Quà Tết Đinh Mùi"; có dòng gợi ý "hợp tặng ..."
Giỏ hàng:    khối mẫu thử/quà thành "Lì xì đầu xuân", cảm ơn sau khi đặt hàng có lời chúc năm mới
Trang lỗi 404: "Dê đi lạc rồi" + nút về trang chủ
```

## Các cách đã xét
| Cách | Được | Mất |
|---|---|---|
| **A. Bộ nhận diện Tết + câu chuyện Dê xuyên suốt (đề xuất)** | Liền mạch, vẫn bật/tắt bằng công tắc đợt 20, không đổi dữ liệu | Nhiều việc hơn B; Dê vẽ vector nên phong cách tối giản |
| B. Chỉ làm đẹp thêm trang chủ | Nhanh | Vẫn không "liên kết" |
| C. Làm lại hẳn giao diện kiểu lễ hội, nhiều hình | Rực rỡ | Phá bản sắc GlowLab, khó giữ sạch sẽ |

## Về hình ảnh
- **Huy hiệu Dê, họa tiết, đèn lồng, phong bao lì xì**: mình tự thiết kế dạng vector đường nét vàng, sang và tối giản, không
  vẽ kiểu hoạt hình.
- **Ảnh chụp sản phẩm/quà**: dùng ảnh thật của bạn. Canva hiện hết lượt AI. Có lượt (hoặc bạn đồng ý dùng Figma AI, tốn
  credit) thì mình tạo thêm ảnh bìa và ảnh bộ quà chụp thật hơn.
- Nếu hình Dê vector mình vẽ chưa vừa ý, bạn đưa hình mẫu và mình chỉnh theo.

## Không làm
Âm nhạc, video, trò chơi, bốc thăm lì xì, đổi logo, tích điểm.

## Ràng buộc
- Chạy ở sáng/tối, 4 ngôn ngữ (Năm Mùi / Year of the Goat / 羊年 / Année de la Chèvre), điện thoại.
- Hiệu ứng nhẹ, tắt khi máy chọn giảm chuyển động; không làm chậm trang.
- Tắt công tắc Tết là mọi thứ trở về như cũ.
- **Tắt web đang mở ra internet** trước khi sửa; thử **Bật web** sau cùng.
- Sao lưu cơ sở dữ liệu, mã, theme.
- Câu chữ về Dê, lời chúc, tên các hộp theo người nhận là **dữ liệu tự đặt**.

## Hoàn thành khi
- Huy hiệu Dê, họa tiết và đường kẻ vàng xuất hiện nhất quán ở trang chủ, danh mục, sản phẩm, giỏ hàng, chân trang, 404.
- Trang chủ có băng câu chuyện, khối chọn quà theo người nhận, Lì xì đầu xuân; mỗi thẻ dẫn đúng sản phẩm.
- 4 ngôn ngữ đủ chữ; sáng, tối, điện thoại không vỡ; bật/tắt công tắc đúng.
- Mã chép về `WEB MAGNETO2/GlowLab/`, hướng dẫn cập nhật.

## Người làm tự quyết
Nét vẽ huy hiệu Dê, hoa văn cụ thể, vị trí đèn lồng, câu chữ lời chúc.

## Thêm khi làm
- Huy hiệu Dê: `huy-hieu-de.svg` (docs) và theme `web/images/goat.svg`. Bản xem thử: `docs/xem-thu-tet-nam-mui.png`.
- Mã: layout `glowlab_tet.xml` (đèn lồng, chân trang), `catalog_category_view.xml` (banner Quà Tết), `catalog_product_view.xml` (nhãn Quà Tết
  Đinh Mùi), `checkout_cart_index.xml` + `rewards.phtml` ("Lì xì đầu xuân"), `checkout_onepage_success.xml`, `cms_noroute_index.xml`,
  mẫu `tet-*.phtml`, `home.phtml` (câu chuyện Dê, quà theo người nhận, Lì xì), mục "Đợt 21" cuối `glowlab-theme.css`.
- Tất cả mẫu mới chỉ hiện khi chế độ Tết đang bật.
- Cách "Lì xì đầu xuân" ở giỏ chỉ đổi tên và khung, luật mẫu thử/quà vẫn của đợt 18.

## Đã thử
Trang chủ, danh mục Quà Tết, trang hộp quà, giỏ hàng, trang 404 ở nền sáng và tối, máy tính và 500 điểm ảnh; chữ ở 4 ngôn ngữ;
bật/tắt công tắc (tắt thì trang về như cũ); bài kiểm tra ngày (9 mục) và mẫu thử/quà (9 mục).

## Chưa kiểm tra
Trang cảm ơn sau khi đặt hàng, điện thoại thật, Safari, 404 và đường kẻ menu ở 768 đến 1199 điểm ảnh, đèn lồng ở màn rất rộng,
**Bật web** với mã mới. Trang 404 vẫn còn phần chữ tiếng Anh mặc định của Magento bên dưới lời nhắn của Dê.

## Đợt 22 (2026-12-11): bộ nút mới
Theo góp ý "nút chưa tinh tế": nút chính (`.action.primary`, `.gl-button`) nền chuyển màu có chiều sâu, đổ bóng mềm,
vệt sáng quét khi di chuột, nhấc nhẹ khi hover, ấn xuống khi bấm, viền vàng khi chọn bằng bàn phím. Ba bản: hồng mận (sáng),
hồng phấn (tối), đỏ đô viền vàng (khi bật Tết). Nút viền (ghost) và liên kết gạch chân cũng chỉnh lại. Mã ở cuối `glowlab-theme.css`.
Tắt hiệu ứng khi máy chọn giảm chuyển động. Đợt 22b: nút nổi "Quét da" (viền ngoài vòng sáng, nhấp nháy nhẹ), nút liên hệ bên trái, nút +/− số lượng, nút phụ (cập nhật giỏ, áp dụng mã) và liên kết yêu thích/so sánh cũng đã chỉnh theo bộ nút này.

## Đợt 23 (2026-12-11): hình cả con Dê bên bộ sản phẩm
Theo đề nghị của bạn, băng câu chuyện Dê, banner Quà Tết và trang 404 dùng **ảnh AI** (Figma AI, mô hình gpt-image-2.5-flare, 1 lượt)
thay cho huy hiệu: tượng Dê vàng kem đứng cạnh bộ serum, kem, sữa rửa mặt đỏ đô, bao lì xì và cành đào. Ảnh gốc 1024x1024 ở
`docs/anh-de-ai/de-A-gpt.png` (bản dự phòng `de-B-gemini.png`, sai chữ "RE2UVENATING"); theme `web/images/goat-scene.jpg`.
Huy hiệu nhỏ vẫn dùng ở tiêu đề, nhãn hộp quà, chân trang, giỏ hàng và lời cảm ơn vì ảnh cảnh không đọc được ở cỡ nhỏ.
Là ảnh minh họa AI: tên trên chai (Velvet Radiance Cleanser...) không phải tên sản phẩm bán trên web. Tệp Figma "GlowLab Tet 2027 - hinh De"
trong bản nháp Figma của bạn chứa 2 ảnh tạo thử và có thể xóa.

## Đợt 24 (2026-12-11)
- Huy hiệu nhỏ (tiêu đề, nhãn hộp quà, giỏ hàng, chân trang, lời cảm ơn) đổi từ đầu Dê sang **huy hiệu tròn cắt từ ảnh cả con Dê**:
  theme `web/images/goat-badge.png`, bản lớn `docs/huy-hieu-de-ca-con.png`.
- Theo góp ý "thu nhỏ cho tròn bố cục": dưới 1024 điểm ảnh, ảnh bìa không còn bị phóng to; luôn thấy cả ảnh (tỷ lệ 2:1), chữ nằm bên dưới.
  Đèn lồng ẩn khi cửa sổ dưới 1100 điểm ảnh để không đè ô tìm kiếm.
