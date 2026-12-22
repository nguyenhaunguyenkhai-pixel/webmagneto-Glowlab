# Đợt 29: Sửa theo bản góp ý (25 mục)

Trạng thái: **đã làm** (2026-12-19), theo tài liệu góp ý "complaint for website" mà bạn gửi (kèm hình).
Bạn yêu cầu "hãy cải thiện web" nên mình làm luôn, không chờ duyệt thiết kế. Sao lưu trước khi làm:
`~/Sites/magento-backups/2026-12-19-truoc-dot29/` (mã, giao diện, cơ sở dữ liệu).

## Bảng đối chiếu 25 mục

| # | Góp ý | Đã làm |
|---|---|---|
| 1 | Giá đang 2 hàng, không rõ giá giảm hay giá gốc | Giá giảm và giá gốc cùng một hàng, giá gốc **gạch ngang**, thêm nhãn **-21%** (tính tự động). Áp dụng ở danh sách, trang sản phẩm, gợi ý. |
| 2 | Đổi icon lồng đèn | Thay bằng hai bông **hoa mai** treo đung đưa (SVG, `tet-lanterns.phtml`). |
| 3 | Chữ trên thanh menu đổi sang đen | Menu chính màu đen (sáng và tối đều đọc rõ). |
| 4 | Thêm nút "Mua ngay" | Có ở thẻ sản phẩm trong danh sách và trang sản phẩm: thêm vào giỏ rồi chuyển **thẳng sang trang thanh toán** (khách chưa đăng nhập nhập địa chỉ hoặc đăng nhập ngay tại đó). Sản phẩm có lựa chọn (màu, dung tích) thì nút mở trang sản phẩm để chọn trước. |
| 5 | Xóa danh mục Nước hoa | Tắt danh mục (menu, trang chủ, chân trang). Các sản phẩm nước hoa vẫn còn trong cơ sở dữ liệu, tìm kiếm vẫn thấy. |
| 6 | Thêm hình liên quan ở Sự kiện | Mỗi sự kiện có ảnh (lấy từ ảnh sản phẩm liên quan). |
| 7 | Chatbot | **Chatbot tự trả lời** (không cần khóa nào): giao hàng, thanh toán, đổi trả, bảo hành, mã giảm giá, điểm thưởng, tra cứu đơn, tư vấn da, giờ mở cửa, Tết, liên hệ nhân viên; gõ tên sản phẩm thì gợi ý sản phẩm. Nhận tiếng Việt có dấu hoặc không dấu, Anh, Trung, Pháp. Khi bạn bật trợ lý AI (có khóa API) thì trợ lý AI thay chatbot này. |
| 8 | Chân trang tham khảo Louis Vuitton | Bốn cột: Hỗ trợ, Dịch vụ, Về GlowLab, Kết nối (bản tin và mạng xã hội) + dòng bản quyền. |
| 9 | Bấm vào ô tìm kiếm thì gợi ý sản phẩm | Bấm vào ô: hiện **từ khóa phổ biến** và **sản phẩm gợi ý**; gõ chữ thì hiện sản phẩm khớp ngay (cần từ 2 ký tự). |
| 10 | Trang riêng cho câu hỏi thường gặp, trang liên hệ có nút Zalo | `/faq` (5 nhóm, mở/đóng từng câu). `/contact` có ba thẻ **Zalo, Điện thoại, Email** với nút bấm, phía trên biểu mẫu. |
| 11 | Chưa có About us, bảo hành, bảo mật, đổi trả | Trang mới: `/return-policy`, `/warranty-policy`, `/privacy-policy`, `/shipping-policy` (4 ngôn ngữ), cùng trang **Giới thiệu** có sẵn, đều nằm ở chân trang. |
| 12 | Mỗi sản phẩm thêm vài hình | 28 sản phẩm hiển thị có thêm **2 ảnh phụ** (cận cảnh và ảnh có nền mờ), tạo từ ảnh sản phẩm. Muốn ảnh chụp thật thì tải thêm trong trang quản trị. |
| 13 | Đổi icon sáng/tối | Icon trăng và mặt trời vẽ bằng SVG, mềm hơn. |
| 14 | Bỏ chữ "hoặc" | Đã bỏ giữa "Đăng nhập" và "Tạo tài khoản". |
| 15 | So sánh và yêu thích thành icon nhỏ ở bên dưới | Hai **icon nhỏ có số đếm** nằm trong cột nút bên trái; thanh chữ "So sánh sản phẩm" ở đầu trang đã ẩn. |
| 16 | Nút sao chép mã giảm giá | Nút sao chép cạnh mọi mã (GLOWTET, GLOWNEW, mã đổi điểm GLP-...): thanh Tết, popup voucher, trang Tết, trang Điểm thưởng. Bấm là chép, hiện "Đã sao chép". |
| 17 | Thêm short description | 28 sản phẩm có mô tả ngắn 4 ngôn ngữ, hiện ở thẻ sản phẩm và trang sản phẩm. |
| 18 | Đổi kiểu chữ chúc Tết | Chữ thư pháp **Dancing Script** cho "Chúc mừng năm mới 2027" và lời chúc cuối trang. |
| 19 | Chữ to hơn ở trang Lịch giao hàng | Tiêu đề 46 px. |
| 20 | Banner thông báo đặt trước Tết | Trang Lịch giao hàng có banner đỏ vàng: hạn đặt hàng, **đếm ngược**, nút chọn quà Tết. |
| 21 | Chiến dịch mời bạn bè | Mỗi thành viên có liên kết mời (`?ref=GL...`, nhớ 30 ngày). Bạn đăng ký tài khoản: người mời **+100 điểm**, người mới **+50 điểm** (tối đa 20 lần mỗi người). |
| 22 | Mua hàng tích điểm | Đổi từ 1 điểm / 10.000 ₫ sang **1 điểm / 1.000 ₫** (đơn 200.000 ₫ được 200 điểm). Hạng Bạc 2.000, Vàng 5.000, đổi 1.000 điểm lấy mã 5% (giữ tỉ lệ cũ). |
| 23 | Trò chơi kéo khách vào mỗi ngày | Trang Điểm thưởng có **Điểm danh** (+5 mỗi ngày, +30 khi đủ 7 ngày liền) và **Vòng quay may mắn** (1 lần/ngày, 5 đến 100 điểm). Icon quà ở cột bên trái có chấm đỏ khi hôm nay còn chưa nhận. |
| 24 | Cẩm nang bỏ khỏi menu | Chuyển xuống chân trang (cột Dịch vụ). |
| 25 | Đổi icon xấu (cột nút bên trái) | Icon nét mảnh: điện thoại, Zalo, thư, câu hỏi; thêm quà, so sánh, yêu thích. |

## Các quyết định mình tự đặt (bạn sửa được)
- **Mua ngay** đưa khách chưa đăng nhập tới trang thanh toán (có ô đăng nhập ngay đó), không ép sang trang đăng nhập.
- Mức thưởng: 5 điểm điểm danh, 30 điểm thưởng chuỗi 7 ngày, vòng quay 5/10/20/30/100 điểm (xác suất trong `Policy::WHEEL_WEIGHTS`, trung bình khoảng 12 điểm/lần), mời bạn 100/50 điểm. Sửa trong `Model/Points/Policy.php`.
- Mời bạn: điểm được cộng **lúc bạn bè đăng ký** (đúng ý góp ý), nên có thể bị lạm dụng bằng tài khoản giả; đã chặn tự mời và giới hạn 20 người/thành viên.
- Số Zalo, email, mạng xã hội là số **giữ chỗ**, sửa trong `ViewModel/Contact.php`.
- Chatbot tự trả lời theo từ khóa, không phải trí tuệ nhân tạo; câu ngoài danh sách thì gợi ý chủ đề và kênh liên hệ.
- Hình trong ảnh phụ và sự kiện là ảnh cắt từ ảnh có sẵn, không phải ảnh chụp mới.
- Banner đặt trước (mục 20): mình hiểu là banner đỏ trong ảnh góp ý, đặt ở đầu trang Lịch giao hàng. Nếu ý bạn là cái khác (ví dụ popup voucher) cho mình biết.

## Đã kiểm tra
- Bài test: rewards 23, tet 9, input 22, **points 30** (thêm vòng quay, chuỗi điểm danh, mã mời), **chatbot 25** (mới), score pass.
- Trình duyệt (máy tính, điện thoại, tối, tiếng Anh): danh sách sản phẩm, trang sản phẩm, FAQ, Liên hệ, Sự kiện, Lịch giao hàng, Điểm thưởng, chân trang.
- Luồng thật bằng tài khoản thử (đã xóa): Mua ngay ở danh sách và trang sản phẩm vào đúng trang thanh toán; điểm danh +5, vòng quay +5, một ngày chỉ nhận một lần; mời bạn: người mời +100, người mới +50; gợi ý tìm kiếm khi bấm và khi gõ; chatbot (nút chủ đề, gõ câu tiếng Việt).
- Nội dung 4 ngôn ngữ: trang trả về 200 ở en, zh, fr; chatbot trả lời bằng tiếng Trung.

## Chưa kiểm tra
- Trình duyệt Safari và Firefox; màn hình rộng hơn 1440 px.
- Gửi email điểm thưởng thật; cron chạy thật.
- Nhập mã bằng nút sao chép trên giỏ hàng thật (nút chép mã đã thử ở thanh Tết).
- Vòng quay và điểm danh với múi giờ khác Việt Nam (tính theo giờ Việt Nam).
- Nội dung dịch zh và fr do mình viết, chưa có người bản ngữ đọc lại.
- Chạy lại `glowlab:coursework` sẽ tạo lại danh mục Nước hoa (dữ liệu coursework còn danh mục này).
