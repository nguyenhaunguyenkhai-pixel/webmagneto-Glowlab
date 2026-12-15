# Thiết kế: Đợt 12, trợ lý chọn quy trình miễn phí (không có AI)

Trạng thái: **đã làm rồi gỡ trong ngày 2026-12-03** (người dùng yêu cầu quay về trước đợt 12)

Web và mã trong thư mục môn **không còn** đợt này. Bản có đợt 12 được lưu ở
`~/Sites/magento-backups/2026-12-03-dot13/`. Chỉ giữ lại phần sửa ngôn ngữ cho đường dẫn của bản AI.

## Mục đích
Chưa có khóa Claude nên trợ lý đợt 11 đang tắt. Khách (và người chấm bài) vẫn cần dùng được khung
bên phải để nhận gợi ý sản phẩm, không tốn phí.

## Khách thấy gì
```
              ┌ Tư vấn chọn quy trình ─────── × ┐
              │ Da bạn thuộc loại nào?           │
              │ (Dầu) (Khô) (Nhạy cảm)           │
              │ (Hỗn hợp) (Thường) (Chưa biết)   │
              │ Bạn lo nhất điều gì?             │
              │ (Mụn, thâm) (Lão hóa) ... (Không)│
              │ Quy trình gợi ý:                 │
              │  ▸ Tẩy trang      214.000 ₫      │
              │  ▸ Sữa rửa mặt    ...            │
              │ Xem trang quy trình · Làm lại    │
         (✦)  └──────────────────────────────────┘
```
- Chọn "Chưa biết": hỏi thêm 2 câu (da thế nào vài giờ sau khi rửa mặt; có dễ đỏ, châm chích không)
  rồi gợi ý một loại da.
- Kết quả: mỗi bước của quy trình một sản phẩm hợp loại da; ưu tiên sản phẩm đúng vấn đề da đã chọn.
  Bước không có sản phẩm hợp thì bỏ qua.

## Không làm
Xem ảnh, camera, ô gõ câu hỏi tự do, tự thêm vào giỏ, lưu câu trả lời trên máy chủ, gửi dữ liệu ra ngoài,
gọi nó là "AI".

## Các cách đã xét
| Cách | Được | Mất |
|---|---|---|
| Khung chỉ đặt đường dẫn sang trang Tìm quy trình | Gần như không phải làm | Không còn là trợ lý |
| Nhét sẵn dữ liệu sản phẩm vào mọi trang | Không cần gọi máy chủ | Giá, tồn kho dễ cũ vì trang được lưu đệm |
| **Khung hỏi từng câu, hỏi máy chủ lấy kết quả (người làm chọn)** | Giá và tồn kho đúng, dùng lại cách chọn của Routine Finder | Thêm một đường dẫn |

Người dùng đã chọn hướng "bản miễn phí"; cách làm ở bảng trên là người làm chọn.

## Cách làm
| Phần | Việc |
|---|---|
| Chế độ | Bật trợ lý và **không có khóa**: bản miễn phí. Có khóa: tự chuyển sang bản AI của đợt 11. "Enabled = No": ẩn hẳn |
| Máy chủ | Đường dẫn `glowlab/assistant/suggest`: nhận loại da và vấn đề da, trả danh sách sản phẩm. Không ghi gì |
| Chọn sản phẩm | Dùng lại quy tắc Routine Finder, thêm ưu tiên theo vấn đề da |
| Giao diện | Cùng nút tròn và khung đợt 11; ẩn ở giỏ hàng, thanh toán như cũ |
| Trang Quét da | Ở bản miễn phí đổi tiêu đề thành **Tư vấn da** và có nút mở khung, vì không còn quét gì |

## Ràng buộc
- Đủ 4 ngôn ngữ, sáng tối, điện thoại, dùng được bằng bàn phím (Esc đóng).
- Ghi một dòng ngắn: gợi ý theo quy tắc cố định, không phải khám da.
- Sao lưu theme và module trước khi sửa.

## Hoàn thành khi
- Phần chọn sản phẩm và đoán loại da có bài kiểm tra chạy được.
- Trên web: đi hết các câu, ra quy trình đúng loại da, đường dẫn sản phẩm mở được, ở máy tính và điện thoại.
- Bản AI đợt 11 không bị ảnh hưởng (bài kiểm tra 22 mục vẫn đạt).
- Mã chép về `WEB MAGNETO2/GlowLab/`.

## Người làm tự quyết
Câu chữ, quy tắc đoán loại da từ 2 câu, kiểu nút, tên lớp trong mã.

## Rủi ro
Chỉ có 16 sản phẩm với dữ liệu tự đặt nên các loại da có thể ra quy trình gần giống nhau.

## Thêm khi làm
- Mã: `Model/Assistant/Picker.php`, `Controller/Assistant/Suggest.php`, `templates/guide.phtml`,
  `web/js/guide.js`; `ViewModel/Routine.php` thêm chọn theo vấn đề da.
- Đường dẫn đến trang Quét da ở trang chủ và Tìm quy trình đổi chữ thành **Nhận tư vấn da** (cả hai chế độ).
- Sửa thêm: đường dẫn trợ lý giờ ghi rõ ngôn ngữ (`___store`), vì khi thử, trang tiếng Anh có lúc nhận
  câu trả lời tiếng Việt. Sửa luôn cho bản AI đợt 11.
- Hiện mỗi loại da chỉ có một sản phẩm mỗi bước, nên **chọn vấn đề da khác nhau vẫn ra cùng kết quả**.
  Thêm sản phẩm trong trang quản trị thì phần ưu tiên mới có tác dụng.
- Kiểm tra: `bin/cli php app/code/GlowLab/Beauty/Test/Php/picker.test.php` (12 mục).
- Sao lưu: `~/Sites/magento-backups/2026-12-03-dot12/`.

## Đã thử
5 loại da; nhánh "chưa biết"; thẻ sản phẩm và đường dẫn; giữ kết quả khi mở sản phẩm; Esc; máy tính (EN),
điện thoại (VI, nền tối); câu trả lời của máy chủ ở 中文, FR; không hiện ở giỏ hàng. Khóa giả: hiện bản AI,
ẩn bản miễn phí, rồi đã gỡ khóa.

## Cài lại trên máy khác
Như đợt 11, không cần khóa: chép module và theme, `bin/magento setup:upgrade`.

## Chưa kiểm tra
Điện thoại thật, Safari, "Enabled = No", đi hết khung bằng bàn phím, giao diện khung ở 中文 và FR, bản dịch
chưa được người bản ngữ rà, gọi bản AI sau khi đổi đường dẫn (cần khóa thật).
