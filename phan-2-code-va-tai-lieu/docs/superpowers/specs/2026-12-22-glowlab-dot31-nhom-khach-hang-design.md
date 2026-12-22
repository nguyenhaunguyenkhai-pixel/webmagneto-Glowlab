# Thiết kế: Đợt 31, nhóm khách hàng và các đợt sale theo nhóm

Ngày: 2026-12-22. Trạng thái: đã duyệt và đã làm (2026-12-22).

## Mục đích
Khi demo, chứng minh được Magento **phân nhóm khách** và **nhắm khuyến mãi theo từng nhóm**: mỗi nhóm có mô tả (là ai, vào
nhóm thế nào, được gì) và có chương trình riêng. Khách thấy rõ mình thuộc nhóm nào và đang được hưởng gì.

## Hiện trạng
- Nhóm khách trong Magento chỉ có tên và loại thuế, **không có ô mô tả**.
- Chỉ VIP có ưu đãi riêng (giá −10% cho 44 sản phẩm; `GLOWTHANKS` dùng chung Thành viên + VIP). Wholesale, Retailer trống.
- Hạng điểm Thành viên / Bạc / Vàng (đợt 28) là chuyện khác, dễ nhầm với nhóm khách.
- Luật giá danh mục "VIP VERSION" (bạn tạo 22/12): VIP −9% mọi sản phẩm, chưa Apply. Không có tác dụng vì giá nhóm −10% thấp hơn.
- **Cron không chạy.** Luật giá danh mục có ngày bắt đầu/kết thúc chỉ đổi giá khi chỉ mục `catalogrule_rule` được chạy lại
  mỗi ngày (việc cron làm). Không có cron thì đến ngày sale giá không tự đổi.

## Các cách đã xét
| Việc | Chọn | Cách khác | Lý do |
|---|---|---|---|
| Wholesale, Retailer | Đổi thành **Spa Partner** và **Student** | Xóa, chỉ giữ 3 nhóm | Demo được thêm 2 kiểu ưu đãi (giá theo số lượng, mã theo danh mục) |
| Chỗ để mô tả nhóm | Trang trên web + khối trong trang tài khoản, nội dung trong module (4 ngôn ngữ) | Thêm cột mô tả vào bảng nhóm, sửa form quản trị | Người chấm và khách đều xem được; không đụng bảng lõi |
| Đợt sale | **Luật giá danh mục** có ngày, mỗi nhóm một luật | Mã giảm giá trong giỏ | Khách thấy giá giảm ngay, không cần mã; VIP vào sớm hơn bằng ngày bắt đầu sớm hơn |
| Tạo dữ liệu | Lệnh `glowlab:groups` chạy lại được | Bấm tay trong quản trị | Cài máy khác vẫn đủ; giống `glowlab:coursework` |

## Các nhóm (tên quản trị giữ tiếng Anh)
| ID | Tên quản trị | Tên trên web (vi) | Vào nhóm | Ưu đãi riêng |
|---|---|---|---|---|
| 0 | NOT LOGGED IN | Khách vãng lai | Chưa đăng nhập | Mẫu thử, quà theo mức đơn (đã có). Không được giá sale thành viên |
| 1 | General → **Member** | Thành viên | Tạo tài khoản (mặc định) | `GLOWNEW`, `GLOWTHANKS`, tích điểm, giá sale thành viên |
| 2 | Wholesale → **Spa Partner** | Đối tác spa / salon | Liên hệ shop, shop gán trong quản trị | Mua **từ 6** sản phẩm cùng loại giảm **15%** (giá theo số lượng) |
| 3 | Retailer → **Student** | Sinh viên | Gửi thẻ sinh viên qua liên hệ, shop gán | Mã `GLOWSTUDENT` giảm **10%** dòng Chăm sóc da |
| 4 | VIP | VIP | Shop xét (ví dụ tổng mua cao) | Giá −10% (đã có), **miễn phí giao hàng**, **vào đợt sale sớm 2 ngày** |

## Các đợt sale (luật giá danh mục)
| Đợt | VIP | Thành viên, Sinh viên, Đối tác spa |
|---|---|---|
| Sale cuối năm (để demo ngay) | −15%, 23/12 → 31/12/2026 | −10%, 25/12 → 31/12/2026 |
| Ngày Phụ nữ 8/3 | −15%, 04/03 → 09/03/2027 | −10%, 06/03 → 09/03/2027 |
| Sale giữa năm 6/6 | −20%, 03/06 → 08/06/2027 | −12%, 05/06 → 08/06/2027 |

- Khách vãng lai không được giá sale: trang danh mục ghi "Đăng nhập để nhận giá thành viên" khi có đợt đang chạy.
- Magento không cộng dồn: lấy giá thấp nhất giữa giá thường, giá sale có sẵn (−25% ở toner, serum, kem), giá nhóm VIP và giá luật.
- Luật "VIP VERSION" của bạn: **dùng lại** làm luật "VIP – Sale cuối năm" (đổi tên, mức, ngày), không xóa.
- Bổ sung ngày đổi giá khi không có cron: lệnh `glowlab:groups` chạy lại chỉ mục; tài liệu ghi "trước buổi demo chạy
  `bin/magento indexer:reindex catalogrule_rule catalogrule_product catalog_product_price`".

## Khách thấy gì
```
Trang "Ưu đãi theo nhóm khách hàng"  (/glowlab/groups, link ở chân trang và trang tài khoản)
┌ Bạn đang là: VIP ─────────────────────────────────────┐
│ Giá −10% · Miễn phí giao hàng · Vào sale sớm 2 ngày   │
└───────────────────────────────────────────────────────┘
[Khách vãng lai] [Thành viên] [VIP] [Đối tác spa] [Sinh viên]   ← 5 thẻ: là ai, vào thế nào, ưu đãi
Lịch sale: Cuối năm · 8/3 · 6/6 — mỗi đợt ghi ngày mở cho VIP và cho thành viên, đợt đang chạy có nhãn "Đang diễn ra"
Ghi chú: Hạng điểm Bạc/Vàng là chương trình tích điểm, tách biệt với nhóm khách.

Trang tài khoản: khối "Nhóm của bạn: Thành viên — ưu đãi …  [Xem tất cả ưu đãi]"
```

## Cách làm
| Phần | Cách |
|---|---|
| Nội dung nhóm và lịch sale | Một lớp `Model/Groups/Catalog.php` giữ mô tả, ưu đãi, lịch (một nguồn cho trang web và cho lệnh tạo luật) |
| Trang | Route `glowlab/groups`, template + ViewModel; nhóm hiện tại lấy từ customer session; menu chân trang |
| Trang tài khoản | Khối trong `customer_account_index.xml` |
| Dữ liệu | `glowlab:groups`: đổi tên nhóm 1–3, giá theo số lượng cho Spa Partner (sản phẩm đơn), luật giỏ hàng `GLOWSTUDENT` và miễn phí giao hàng cho VIP, 6 luật giá danh mục, Apply Rules, reindex. Chạy lại không tạo trùng |
| Chữ | 4 tệp `i18n/*.csv` |
| Kiểm thử | Bài test PHP cho lịch sale (đợt nào đang chạy ở một ngày cho trước, ngày mở VIP sớm hơn thành viên 2 ngày) |

## Không làm
Tự động lên VIP theo tổng mua (shop gán tay), xác minh thẻ sinh viên trên web, sửa form nhóm khách trong quản trị,
sale cho khách vãng lai, bật cron.

## Ràng buộc
- Sao lưu cơ sở dữ liệu, mã, theme trước khi sửa. Web tắt với bên ngoài.
- 4 ngôn ngữ, sáng/tối, điện thoại. Không chữ "demo" trên web.
- Mức giảm, ngày sale, điều kiện vào nhóm là **dữ liệu tự đặt**, ghi vào `du-lieu-tu-dat-can-thay.md`.

## Hoàn thành khi
- Khách thường và VIP đăng nhập thấy giá khác nhau trong Sale cuối năm; khách vãng lai thấy giá thường và lời nhắc đăng nhập.
- Đối tác spa: giỏ có 6 cùng sản phẩm được −15%; Sinh viên: `GLOWSTUDENT` chỉ giảm hàng chăm sóc da; VIP: phí giao hàng 0.
- Trang nhóm và khối trang tài khoản đúng ở 4 ngôn ngữ; test PHP đạt; các test cũ vẫn đạt.

## Người làm tự quyết
Câu chữ mô tả, bố cục thẻ, sản phẩm nào nhận giá theo số lượng (mặc định: mọi sản phẩm đơn đang bán).

## Khác với thiết kế
- Sale cuối năm dời sớm 1 ngày để demo được ngay hôm nay: VIP 22/12, thành viên 24/12 (vẫn cách 2 ngày, hết 31/12).
- VIP: ngoài shop gán tay, khách **tự lên VIP khi đạt hạng Vàng** (5.000 điểm, có sẵn từ đợt 28, `Observer/AwardPoints.php`).
  Trang nhóm ghi rõ điều này.
- Miễn phí giao hàng VIP dùng kiểu "cho các món khớp luật" (`simple_free_shipping = 1`): phí cố định (flat rate) chỉ nhận cờ
  miễn phí gắn trên từng món, kiểu "cho cả lô hàng" không làm phí về 0.
- Trước đợt 31, nhóm General bị đặt "loại trừ website" (không đăng nhập được); đã gỡ cùng ngày, trước khi làm đợt này.

## Kết quả (2026-12-22)
Tệp: `Model/Groups/Catalog.php` (nguồn dữ liệu), `Console/Command/GroupsCommand.php` (`glowlab:groups`), `ViewModel/Groups.php`,
`Controller/Groups/Index.php`, `templates/groups/{index,account,sale-prompt}.phtml`, layout `glowlab_groups_index.xml`,
`customer_account_index.xml`, thêm vào `customer_account.xml`, `catalog_category_view.xml`; theme: `glowlab-dot31.css`, link chân trang,
46 chuỗi dịch × 3 ngôn ngữ; test `Test/Php/groups.test.php`.

Đã kiểm tra:
- `glowlab:groups` chạy 2 lần không tạo trùng; luật "VIP VERSION" thành "GlowLab Year-end sale - VIP".
- Giá đã tính (ngày 22/12): sữa rửa mặt 11 USD với khách vãng lai và thành viên, 9,35 với VIP (−15%); toner đang −25% thì mọi nhóm như nhau.
- Giỏ trong bộ nhớ: VIP phí giao 0 (thành viên 31.560 ₫); đối tác spa 5 món giá thường, 6 món 9,35 USD/món; sinh viên `GLOWSTUDENT`
  giảm 10% sữa rửa mặt, không giảm mascara; thành viên nhập `GLOWSTUDENT` bị từ chối.
- Trình duyệt: trang nhóm khi chưa đăng nhập (1280 px, tiếng Việt; 375 px, tiếng Trung, không tràn ngang); khách thử tạm chuyển VIP:
  khối "Nhóm của bạn" trong trang tài khoản, dòng sale trên trang Chăm sóc da ở chế độ tối, giá −15%. Sau đó trả về nhóm Member và đăng xuất.
- Test PHP/JS cũ và mới đều đạt.

Chưa kiểm tra: đặt đơn thật qua giao diện cho từng nhóm, lời nhắc đăng nhập của khách vãng lai (chỉ hiện từ 24/12), tiếng Pháp và
tiếng Anh trên trình duyệt (đã kiểm tra trang trả về 200), Safari.

Lưu ý vận hành: cron không chạy nên đến ngày sale giá không tự đổi. Trước buổi demo (hoặc sang ngày mới) chạy
`bin/magento glowlab:groups` (hoặc `bin/magento indexer:reindex catalogrule_rule catalogrule_product catalog_product_price`) rồi `cache:flush`.
Sao lưu: `~/Sites/magento-backups/2026-12-22-truoc-dot31/`.

## Bổ sung: mã QR ví điện tử (2026-12-22, bạn yêu cầu "thêm mã vào ví điện tử")
- Phương thức "Ví điện tử" (`glowlab_ewallet`) hiện mã MoMo / VietQR của bạn (`web/images/momo-qr.jpg`) ở bước thanh toán.
- Trang đặt hàng thành công (chỉ đơn ví điện tử): mã QR, số tiền, nội dung `GLOWLAB <mã đơn>` (`ViewModel/WalletPayment.php`,
  `templates/wallet-success.phtml`). Đơn ở trạng thái chờ xử lý cho đến khi shop tự đối chiếu MoMo và xác nhận.
- Cả hai chỗ có dòng "GlowLab là đồ án môn học. Vui lòng không chuyển tiền thật" (bạn đồng ý thêm).
- Đã thử: đơn khách vãng lai 000000026 ("Thử Ví điện tử", donthu.dot31@glowlab.test), 320.860 ₫; mã hiện đúng ở bước thanh toán
  và trang thành công, sáng và tối. Chưa thử: điện thoại, tiếng Pháp/Trung/Anh trên trình duyệt.
- **Mã là ví thật**: ai quét cũng chuyển được tiền thật vào ví. Ảnh nằm trong module nên sẽ lên GitHub cùng code.
