# Thiết kế: Đợt 3, gợi ý theo sở thích

Trạng thái: **đã duyệt, đã làm ngày 2026-12-03**

## Mục đích
Mỗi khách thấy gợi ý hợp với mình, thay vì ai cũng thấy cùng một danh sách.

## Mục tiêu
1. Trang chủ có mục "Dành cho bạn", tối đa 4 sản phẩm, mỗi thẻ ghi một dòng lý do.
2. Khách trả lời 3 câu: loại da (chọn một), vấn đề da (chọn nhiều), nhóm quan tâm (chọn nhiều). Câu 2 và 3 bỏ qua được.
3. Sản phẩm đã xem làm gợi ý thay đổi dần, kể cả khi khách không trả lời câu nào.
4. Khách đổi hoặc xóa sở thích và lịch sử xem được.

## Không làm
Lưu theo tài khoản, đồng bộ giữa các máy, học máy, gợi ý trên trang khác, email, 4 ngôn ngữ (đợt 4).

## Các cách đã xét
| Cách | Được | Mất |
|---|---|---|
| Khách tự chọn | Rõ lý do | Ai bỏ qua thì không có gợi ý |
| Web tự đoán | Khách không phải làm gì | Khách mới chưa có gì |
| **Kết hợp (người dùng chọn)** | Dùng được cho cả hai kiểu khách | Thêm việc kiểm tra |

## Khách thấy gì
```
Chưa có gì:   DÀNH CHO BẠN   "Trả lời 3 câu để nhận gợi ý"   [Bắt đầu]

Đã có:        DÀNH CHO BẠN                      [Đổi sở thích] [Xóa]
              [ảnh, tên, lý do, giá] x tối đa 4
              Sở thích chỉ lưu trong trình duyệt này.
```
Mục nằm ngay dưới dải 4 điểm nổi bật, phía trên "Mua theo danh mục". "Sản phẩm nổi bật" giữ nguyên.

## Cách chấm điểm
1. Sản phẩm có ghi loại da mà không gồm loại da khách chọn thì **loại**.
2. Hợp loại da +3. Mỗi vấn đề da trùng +2.
3. Mỗi sản phẩm đã xem: cùng nhóm +1, mỗi vấn đề da chung +1. Chính sản phẩm đã xem +1.
4. Nếu khách chọn nhóm quan tâm, sản phẩm thuộc nhóm đó xếp trước, rồi mới đến điểm.
5. Chỉ hiện sản phẩm có điểm trên 0 hoặc thuộc nhóm quan tâm. Bằng điểm thì giữ thứ tự cố định.

Dòng lý do lấy theo thứ tự ưu tiên: vấn đề da trùng, loại da, nhóm quan tâm, "Bạn đã xem", "Giống sản phẩm bạn đã xem".

## Cách làm
| Phần | Việc |
|---|---|
| Máy chủ | Module đưa vào trang chủ danh sách sản phẩm đang bán: tên, đường dẫn, ảnh, giá VNĐ, loại da, vấn đề da, nhóm |
| Trình duyệt | JavaScript chấm điểm và vẽ thẻ; lưu sở thích và tối đa 10 sản phẩm xem gần nhất trong `localStorage` |
| Trang sản phẩm | Ghi lại sản phẩm vừa xem |

Chấm điểm ở trình duyệt vì trang chủ được lưu đệm chung cho mọi người. Không có dữ liệu sở thích gửi về máy chủ.

## Ràng buộc
- Đúng chính sách CSP của Magento (không viết script nội tuyến tự do).
- Câu chữ qua cơ chế dịch, để đợt 4 dịch tiếp. Tên sản phẩm giữ nguyên.
- Trình duyệt chặn lưu trữ hoặc dữ liệu lưu bị hỏng: trang vẫn chạy, coi như khách mới.
- Sản phẩm đã tắt hoặc xóa không hiện, dù còn trong lịch sử xem.
- Sao lưu theme và module trước khi sửa.

## Hoàn thành khi
| Tình huống | Kết quả |
|---|---|
| Khách mới | Thấy lời mời, không có thẻ |
| Da dầu + lỗ chân lông to | Có Niacinamide Serum, không có Hydrating Serum |
| Da khô + lão hóa | Có Hydrating Serum và Barrier Moisturizer, không có Niacinamide Serum |
| Chỉ quan tâm nước hoa | Nước hoa đứng đầu |
| Không trả lời, đã xem son | Có gợi ý, gồm son |
| Bấm Xóa | Về trạng thái khách mới |

Đọc được ở chế độ sáng, tối và trên điện thoại. Mã chép về `WEB MAGNETO2/GlowLab/`.

## Người làm tự quyết
- Câu chữ, khoảng cách, kiểu thẻ (theo thẻ sản phẩm sẵn có), điểm số có thể tinh chỉnh nếu vẫn đúng bảng trên.
- Routine Finder chọn sẵn loại da khách đã trả lời, nhưng không tự gửi form.

## Thêm khi làm
- Mã: `Block/ForYou.php`, `view/frontend/web/js/` (`score`, `storage`, `foryou`, `viewed`, `preselect`).
- Kiểm tra cách chấm điểm: `bin/cli node app/code/GlowLab/Beauty/Test/Js/score.test.js`.
- Nhãn nhỏ của "Sản phẩm nổi bật" đổi từ "Gợi ý cho bạn" thành "Chọn lọc" để khỏi trùng mục mới.
- Sao lưu: `~/Sites/magento-backups/2026-12-03-dot3/`.

## Chưa kiểm tra
Trình duyệt chặn hẳn `localStorage`; sản phẩm bị tắt trong quản trị (chỉ kiểm bằng mã SKU lạ trong bài kiểm tra).
