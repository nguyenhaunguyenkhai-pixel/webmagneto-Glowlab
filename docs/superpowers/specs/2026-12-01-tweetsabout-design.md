# Thiết kế demo module Packt_TweetsAbout

## Mục đích
Demo cho Phần 3 và 4 của bài thuyết trình "Building Modules / Extensions in Magento 2.0".
Người xem bấm **TweetsAbout** trên menu và thấy danh sách bài đăng. Người trình bày vừa demo vừa chỉ vào mã.

## Mục tiêu
- Có đủ các thành phần trong tài liệu: route, sự kiện menu, Observer, Controller, Block, layout, template.
- Mỗi bài đăng có ảnh đại diện, tên người dùng, nội dung và hashtag (#magento hoặc #packtpub).
- Trang ghi rõ **"Dữ liệu mẫu, không lấy từ X/Twitter"**.
- Lấy dữ liệu không cần mạng hay API key.
- Mã ngắn, dễ giải thích trên lớp.

## Không làm
- Không gọi API X, không cài TwitterOAuth.
- Không có trang cấu hình trong admin, không thêm bảng cơ sở dữ liệu.
- Không sửa GlowLab_Beauty.
- Không đóng giả bài đăng của người hay tổ chức thật: tên tài khoản đều là tên hư cấu có chữ "demo".

## Ràng buộc
- Magento 2.4.9, chế độ developer, chạy Docker tại `~/Sites/magento`.

## Các cách đã xét
| Cách | Được | Mất |
|---|---|---|
| **A. Dữ liệu mẫu (đã chọn)** | Ổn định, không tốn phí | Không chứng minh được kết nối API thật |
| B. API X thật | Sát đề bài | Cần tài khoản, có thể trả phí, dễ hỏng khi demo |

Người dùng chọn A.

## Cấu trúc
Mã nguồn lưu tại `WEB MAGNETO2/Packt/TweetsAbout/`, chép vào `app/code/Packt/TweetsAbout/` của Magento.

| Tệp | Nhiệm vụ |
|---|---|
| `registration.php`, `composer.json`, `etc/module.xml` | Đăng ký và khai báo module |
| `etc/frontend/routes.xml` | Đường dẫn `/tweetsabout` |
| `etc/frontend/events.xml`, `Observer/Topmenu.php` | Thêm mục TweetsAbout vào menu |
| `Controller/Index/Index.php` | Trả về trang |
| `Model/SampleTweetProvider.php`, `etc/sample-tweets.json` | Đọc dữ liệu mẫu |
| `Block/Tweets.php` | `searchTweets()` đưa danh sách bài đăng cho giao diện |
| `view/frontend/layout/tweetsabout_index_index.xml` | Nối Block với template |
| `view/frontend/templates/tweets.phtml`, `view/frontend/web/css/tweets.css` | Hiển thị. Ảnh đại diện là hình tròn chứa chữ cái đầu |

Luồng: menu → `/tweetsabout` → Controller → layout → Block → Provider → template.

Nếu tệp dữ liệu thiếu hoặc hỏng, trang vẫn mở, hiện "Chưa có bài đăng" và ghi lỗi vào log.
Nội dung bài đăng được escape trước khi in ra.

## Khác với tài liệu thuyết trình (cần nói khi trình bày)
- Dữ liệu mẫu thay cho TwitterOAuth. Nếu sau này dùng API thật thì thay lớp Provider và thêm phần quản lý key.
- Không dùng `setup_version`.
- Controller dùng `HttpGetActionInterface`.

## Cài đặt an toàn
1. Sao lưu cơ sở dữ liệu và `app/etc/config.php`.
2. Chép module, chạy `module:enable`, `setup:upgrade`, `cache:flush`.
3. Gỡ khi cần: `module:disable Packt_TweetsAbout`, xóa thư mục, chạy lại `setup:upgrade`.

## Hoàn thành khi
- Kiểm thử Provider (dữ liệu đúng, thiếu tệp, JSON hỏng) và Observer đều đạt.
- Trang chủ có mục TweetsAbout, `/tweetsabout` trả HTTP 200 và hiện bài đăng cùng nhãn dữ liệu mẫu.
- Trang chủ và GlowLab_Beauty vẫn hoạt động.
- Có kịch bản demo cho Phần 3 và 4. Lệnh `module:enable --clear-static-content` và `setup:static-content:deploy` được giải thích đúng theo chế độ đang chạy.

## Người làm tự quyết
Nội dung các bài mẫu, màu sắc và chi tiết trình bày.
Nếu giao diện đang dùng không phát sự kiện menu, phải báo lại trước khi đổi cách làm.
