# Thiết kế: Đợt 7, đánh giá và trao đổi

Trạng thái: **đã duyệt, đã làm ngày 2026-12-03**

## Mục đích
Khách đọc được người khác nghĩ gì về sản phẩm, hỏi lại họ, và nghe cửa hàng trả lời.

## Mục tiêu
1. Chấm sao (1 đến 5) và viết nhận xét ở trang sản phẩm, đủ 4 ngôn ngữ.
2. Khách đã đăng nhập trả lời được dưới một đánh giá.
3. Cửa hàng trả lời từ trang quản trị, hiện nhãn "Cửa hàng".
4. Menu có mục **Đánh giá**: trang gom đánh giá đã duyệt của mọi sản phẩm, mới nhất trước, có phân trang.
5. Đánh giá và câu trả lời của khách chỉ hiện sau khi được duyệt.

## Không làm
Gửi ảnh hay video, nút "hữu ích", thông báo email khi có người trả lời, trả lời lồng nhiều tầng,
khách tự sửa hoặc xóa bài đã gửi, tự dịch nội dung khách viết, đánh giá mẫu dựng sẵn.

## Các cách đã xét
| Cách | Được | Mất |
|---|---|---|
| **A: đánh giá của Magento, viết thêm phần trả lời (người dùng chọn)** | Khách trao đổi với nhau và với cửa hàng | Phải viết thêm trang quản trị cho câu trả lời |
| B: chỉ cửa hàng trả lời | Ít việc | Khách không trả lời nhau được |
| C: tiện ích bên thứ ba | Nhiều tính năng sẵn | Tải mã ngoài, có thể tốn phí |

## Khách thấy gì
```
★★★★☆  Tiêu đề                              Tên, ngày
Nội dung nhận xét...
   ↳ GlowLab [Cửa hàng]   câu trả lời
   ↳ Lan N.               câu trả lời
   [ Trả lời ]            (chưa đăng nhập: "Đăng nhập để trả lời")
```

## Cách làm
| Phần | Việc |
|---|---|
| Chấm sao | Bật một tiêu chí sao cho cả 4 ngôn ngữ (hiện chưa gán nên không chọn được sao) |
| Viết đánh giá | Dùng khung có sẵn của Magento; khách chưa đăng nhập cũng viết được |
| Duyệt đánh giá | Trang đánh giá có sẵn trong quản trị |
| Câu trả lời | Bảng dữ liệu riêng của module; form ở trang sản phẩm và trang Đánh giá |
| Quản trị | Trang mới liệt kê câu trả lời: duyệt, ẩn, và viết trả lời của cửa hàng |
| Ngôn ngữ | Đánh giá đã duyệt hiện ở cả 4 ngôn ngữ, giữ nguyên tiếng người viết (người làm đề xuất) |

## Ràng buộc
- Chỉ hiện tên và chữ cái đầu của họ; không hiện email.
- Nội dung khách gõ luôn hiện như chữ thường, không chạy mã. Câu trả lời tối đa 1000 ký tự,
  gửi bằng POST có mã chống giả mạo. Máy chủ tự kiểm tra đã đăng nhập, không tin nút trên giao diện.
- Chưa bật mã xác minh người (captcha): lớp chống rác là đăng nhập và duyệt tay.
- Xóa một đánh giá thì câu trả lời của nó cũng mất.
- Sao lưu cơ sở dữ liệu, theme, module trước khi sửa.

## Kiểm tra
Trên máy này mình tạo 2 tài khoản khách thử (dữ liệu giả), vài đánh giá và câu trả lời ghi rõ "thử nghiệm",
duyệt chúng trong quản trị, rồi **xóa hết** sau khi kiểm tra. Chỉ xóa đúng những gì mình tạo.

## Hoàn thành khi
- Gửi đánh giá có sao, duyệt, thấy ở trang sản phẩm và trang Đánh giá.
- Khách thứ hai trả lời, duyệt, thấy dưới đánh giá; cửa hàng trả lời, thấy nhãn "Cửa hàng".
- Bài chưa duyệt không hiện. Chưa đăng nhập thì không gửi được câu trả lời, kể cả gửi thẳng tới máy chủ.
- Đọc được ở chế độ sáng, tối, trên điện thoại; menu 8 mục không gãy ở 800px.
- Mã chép về `WEB MAGNETO2/GlowLab/`.

## Người làm tự quyết
Bố cục chi tiết, câu chữ, số bài mỗi trang.

## Thêm khi làm
- Bảng mới `glowlab_review_reply`. Mã: `Model/Replies.php`, `Controller/Reply`, `Controller/Reviews`,
  `Controller/Adminhtml/Reply`, `Observer/ShowReviewInAllStores.php`, `view/frontend/web/js/reply.js`;
  theme chép đè `Magento_Review/templates/product/view/list.phtml`.
- Trong quản trị: duyệt đánh giá ở Marketing > All Reviews; duyệt và trả lời ở Marketing > Review Replies.
- Trang quản trị câu trả lời dùng chữ tiếng Anh.
- Sao lưu: `~/Sites/magento-backups/2026-12-03-dot7/`.

## Cài lại trên máy khác
Như các đợt trước: `setup:upgrade` (tạo bảng), `glowlab:vietnamize` (bật chấm sao cho 4 ngôn ngữ),
deploy, reindex, flush.

## Kiểm tra trong quản trị
Duyệt, ẩn và gửi trả lời của cửa hàng ở Marketing > Review Replies đều chạy và web đổi theo.
Dữ liệu thử (2 khách, 1 đánh giá, 4 câu trả lời) đã xóa.

## Chưa kiểm tra
Gửi câu trả lời khi đăng nhập thật trên trình duyệt (đã thử bằng lệnh gửi thẳng), phân trang khi có hơn
10 đánh giá, bản dịch chưa được người bản ngữ rà.
