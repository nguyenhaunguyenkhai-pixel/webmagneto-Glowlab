# Thiết kế: Đợt 11, trợ lý da AI ở bên phải màn hình

Trạng thái: **đã duyệt, đã làm ngày 2026-12-03; chờ khóa API để chạy thật**

## Mục đích
Phần đo màu cũ cho kết quả không đúng. Khách cần một trợ lý xem ảnh da, trả lời câu hỏi và chỉ ra
sản phẩm của cửa hàng phù hợp.

## Mục tiêu
1. Nút tròn ở mép phải mọi trang khách xem (trừ giỏ hàng và thanh toán); bấm thì mở khung trợ lý.
2. Khách đồng ý rồi mới chụp hoặc chọn ảnh. Trợ lý nhận xét, gợi ý loại da và tối đa 5 sản phẩm có đường dẫn.
3. Khách hỏi tiếp bằng chữ. Trợ lý trả lời bằng ngôn ngữ khách đang xem (VI, EN, 中文, FR) hoặc ngôn ngữ khách gõ.
4. Trang "Quét da" cũ giữ địa chỉ, giới thiệu trợ lý và có nút mở khung.

## Không làm
Tự thêm vào giỏ, đặt hàng, tra đơn hàng, lưu ảnh hoặc hội thoại trên web, chẩn đoán bệnh da, AR/VR,
chữ hiện dần từng từ.

## Các cách đã xét
| Cách | Được | Mất |
|---|---|---|
| **A: tư vấn, web gọi thẳng Claude (người dùng chọn)** | Ít việc, kiểm soát được chi phí, web không lưu ảnh | Khách tự thêm vào giỏ |
| B: thêm công cụ tìm sản phẩm và thêm giỏ | Làm được thao tác | Tốn hơn, phải kiểm thử kỹ |
| C: Managed Agents của Anthropic | Không tự viết vòng lặp | Beta, phí theo thời gian, lịch sử gồm ảnh được giữ đến khi xóa |

## Khách thấy gì
```
                      ┌ Trợ lý da GlowLab ───────── × ┐
                      │ Ảnh được gửi tới Anthropic... │
                      │ [ ] Tôi đồng ý                │
                      │ [Chụp ảnh] [Chọn ảnh]         │
                      │ Trợ lý: Vùng trán hơi bóng... │
                      │  ▸ Niacinamide Serum  352.000đ│
                      │ [ Nhập câu hỏi...      ][Gửi] │
                 (✦)  └───────────────────────────────┘
```
Điện thoại: khung chiếm toàn màn hình, nút ở góc dưới bên phải.

## Cách làm
| Phần | Việc |
|---|---|
| Thư viện | `anthropic-ai/sdk` (đã chạy thử lệnh cài: được, thêm 2 gói) |
| Mô hình | `claude-opus-5-5`, effort thấp; đổi được trong trang quản trị |
| Máy chủ | Đường dẫn `glowlab/assistant/chat` (chỉ POST, có mã chống giả mạo). Không lưu ảnh, không ghi ảnh vào log |
| Kiến thức | Danh sách sản phẩm đang bán: tên, bước, loại da, vấn đề da, giá, mô tả ngắn. **Không gửi thành phần** vì đang là dữ liệu bịa |
| Trả lời | Theo khuôn cố định (lời, loại da, mã sản phẩm). Máy chủ chỉ hiện mã có trong cửa hàng; giá và tên lấy từ web |
| Ảnh | Trình duyệt thu nhỏ còn tối đa 1024px trước khi gửi |
| Hội thoại | Giữ trong trình duyệt, đóng tab là mất |
| Khóa API | Ô nhập kiểu mật khẩu ở Stores > Configuration > GlowLab, lưu mã hóa. **Bạn tự nhập** |
| Gỡ cũ | Bỏ phần đo màu (`skin.js` và bài kiểm tra của nó) |

## Ràng buộc
- **Chi phí:** đường dẫn này ai cũng gọi được và mỗi lần gọi tốn tiền. Giới hạn mặc định: 10 lượt mỗi khách
  trong một giờ, 200 lượt cả web mỗi ngày, 1 ảnh mỗi lượt, câu hỏi tối đa 500 ký tự. Đổi được trong quản trị.
  Bạn nên đặt thêm hạn mức chi tiêu ở console.anthropic.com.
- **Riêng tư:** chưa đồng ý thì không gửi được ảnh, máy chủ cũng kiểm tra. Lời xin phép ghi rõ ảnh gửi tới
  Anthropic, và yêu cầu đủ 16 tuổi hoặc có người giám hộ đồng ý.
- **Y tế:** trợ lý chỉ tư vấn mỹ phẩm, không đoán bệnh, không hứa chữa khỏi; thấy dấu hiệu bất thường thì
  khuyên đi khám. Không nhận diện người trong ảnh, không đoán tuổi, chủng tộc.
- **Lỗi:** chưa có khóa thì không hiện nút. Quá giới hạn, AI từ chối, mất mạng, ảnh không phải da: báo bằng
  câu dễ hiểu, khách vẫn dùng được Routine Finder.
- Chữ khách gõ và chữ AI trả về luôn hiện như chữ thường, không chạy mã.
- Đủ 4 ngôn ngữ, sáng tối, dùng được bằng bàn phím (Esc đóng khung).
- Sao lưu cơ sở dữ liệu, theme, module, `composer.json` trước khi sửa.

## Hoàn thành khi
- Phần kiểm tra đầu vào, giới hạn lượt và lọc mã sản phẩm có bài kiểm tra chạy được, không cần khóa.
- Không có khóa: web chạy bình thường, không có nút. Thử giao diện bằng câu trả lời giả.
- **Sau khi bạn nhập khóa:** một lượt ảnh thử (ảnh vẽ) và một câu hỏi chạy thật; ghi lại chi phí đo được.
- **Bạn tự thử bằng mặt thật** và đánh giá câu trả lời có đúng không.
- Mã chép về `WEB MAGNETO2/GlowLab/`.

## Người làm tự quyết
Câu hướng dẫn cho AI, câu chữ, kiểu khung, tên lớp trong mã.

## Rủi ro còn lại
- AI nhìn ảnh có thể sai; ánh sáng, camera, trang điểm đều ảnh hưởng.
- Mô tả sản phẩm là dữ liệu mẫu nên lời tư vấn dựa trên dữ liệu chưa thật.
- Camera cần HTTPS và quyền của trình duyệt.

## Thêm khi làm
- Mã: `Model/Assistant/` (Input, Limiter, Settings, Catalog, Advisor), `Controller/Assistant/Chat.php`,
  `templates/assistant.phtml`, `web/js/assistant.js`, `etc/adminhtml/system.xml`, bảng `glowlab_assistant_usage`.
- Một cuộc trò chuyện tối đa 12 lượt tin; chụp ảnh mới thì bắt đầu cuộc mới.
- Lỗi phát hiện khi thử và đã sửa: khóa API bị giải mã hai lần; thẻ sản phẩm hiện ảnh trống;
  trên điện thoại, ô đăng ký bản tin làm trang rộng dư 25px và đẩy khuất thanh tiêu đề của khung;
  chữ trên nút viền (ví dụ ở trang Quét da) thành trắng sau khi khách đã mở đường dẫn đó một lần.
- Kiểm tra đầu vào: `bin/cli php app/code/GlowLab/Beauty/Test/Php/input.test.php` (22 mục). Bài này
  gồm đầu vào và lọc mã sản phẩm; giới hạn lượt được thử trực tiếp trên web (dừng ở lượt thứ 11).
- Sao lưu: `~/Sites/magento-backups/2026-12-03-dot11/`.

- Đường dẫn gọi trợ lý ghi rõ ngôn ngữ (`___store`) để câu trả lời đúng ngôn ngữ của trang
  (chưa thử lại với khóa thật).

## Đã thử (bằng máy chủ giả trong máy và khóa giả, đã gỡ sau khi thử)
Gửi chữ và ảnh vẽ, thẻ sản phẩm, đường dẫn quy trình, hỏi tiếp, giữ hội thoại khi đổi trang, Esc,
chữ HTML hiện như chữ thường, giới hạn lượt, báo bận / từ chối / khóa sai, không có nút ở giỏ hàng và
thanh toán, chế độ tối, điện thoại và máy tính, lời xin phép ở EN, 中文, FR. Không có khóa thì không có nút.

## Cài lại trên máy khác
1. Trong thư mục Magento: `composer require anthropic-ai/sdk:^1.16`.
2. Chép module và theme, chạy `bin/magento setup:upgrade`.
3. Tạo khóa ở console.anthropic.com (đặt hạn mức chi tiêu), nhập ở
   Stores > Configuration > GlowLab > GlowLab Skin Assistant, rồi `bin/magento cache:flush`.

## Chưa kiểm tra
Gọi Claude thật (kể cả việc thư viện đăng nhập bằng khóa thật), chi phí mỗi lượt, chất lượng tư vấn,
camera và khuôn mặt thật, điện thoại thật, Safari, trang cấu hình trong quản trị, bản dịch chưa được
người bản ngữ rà.
