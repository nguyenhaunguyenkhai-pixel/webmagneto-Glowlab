# Thiết kế: Đợt 14, mở web ra internet từ máy Mac (đường hầm Cloudflare)

Trạng thái: **đã duyệt, đã làm ngày 2026-12-04**

## Mục đích
Người khác mở được GlowLab từ máy của họ, trong lúc Mac này làm máy chủ. Dùng để demo và chia sẻ.

## Khách thấy gì
```
Điện thoại bạn bè → https://<chữ ngẫu nhiên>.trycloudflare.com → Cloudflare → Mac của bạn
```
Bạn bấm đúp **Bật web** thì nhận được đường dẫn để gửi đi; bấm đúp **Tắt web** thì mọi thứ trở lại như cũ.

## Không làm
Chạy 24/7, mua tên miền, thanh toán thật, gửi email thật, mở cổng trên modem.

## Các cách đã xét
| Cách | Được | Mất |
|---|---|---|
| Chỉ cùng Wi-Fi | Không ra internet | Cảnh báo chứng chỉ; Wi-Fi trường có thể chặn |
| **Đường hầm Cloudflare (người dùng chọn)** | Miễn phí, HTTPS thật, không chỉnh modem | Địa chỉ đổi mỗi lần bật; chỉ hợp thử và demo; dữ liệu đi qua Cloudflare |
| Mở cổng trên modem | Không qua trung gian | Phơi mạng nhà; nhà mạng có thể chặn |

## Cách làm
| Phần | Việc |
|---|---|
| Đường hầm | Chạy trong Docker. Cần tải ảnh `cloudflare/cloudflared` từ Docker Hub (vài chục MB). Không cần tài khoản |
| Cửa riêng cho khách ngoài | Thêm một cổng nội bộ cho đường hầm, **chặn trang quản trị, trang cài đặt và đăng nhập quản trị qua API** |
| Quản trị | Vẫn vào ở `https://magento.test/admin` trên máy bạn |
| Khóa cổng | Cơ sở dữ liệu, phpMyAdmin, tìm kiếm, redis, rabbitmq, hộp thư thử và cổng 80/443 chỉ nhận kết nối từ chính máy này |
| Bật web | Chuyển chế độ chạy thật, đổi địa chỉ web sang địa chỉ mới, xóa cache, in đường dẫn, giữ Mac không ngủ |
| Tắt web | Dừng đường hầm, trả địa chỉ `magento.test`, trả chế độ developer |
| Cảnh báo khách | Khi đang mở: hiện dải "Đồ án môn học, không nhận đơn thật" và yêu cầu công cụ tìm kiếm không lập chỉ mục |
| IP khách | Lấy IP thật do Cloudflare gửi kèm, để giới hạn lượt tính theo từng khách |

## Ràng buộc và rủi ro
- Ai có đường dẫn đều đăng ký, đặt hàng, viết đánh giá được; thông tin họ nhập nằm trên máy bạn. Dặn người xem đừng nhập thông tin thật.
- Mật khẩu quản trị nên dài và riêng. **Bạn tự đổi nếu cần.**
- Điện thoại, địa chỉ, thành phần sản phẩm là dữ liệu tự đặt (`docs/du-lieu-tu-dat-can-thay.md`).
- Bật web lần đầu mất vài phút (chưa đo).
- Mac phải bật nắp, cắm sạc, có mạng.
- Cloudflare không cam kết bản miễn phí chạy liên tục.
- Sao lưu cơ sở dữ liệu và cấu hình Docker trước khi sửa: `~/Sites/magento-backups/2026-12-04-truoc-dot14/`.

## Hoàn thành khi
- Qua đường dẫn công khai: trang chủ, sản phẩm, đổi ngôn ngữ, giỏ hàng, trang thanh toán, trang Quét da mở được.
- Qua đường dẫn công khai: trang quản trị và trang cài đặt **không vào được**.
- Trên máy bạn: quản trị vẫn vào được.
- Từ địa chỉ mạng nội bộ của máy: không kết nối được cơ sở dữ liệu và phpMyAdmin.
- Tắt web xong, `https://magento.test/` chạy như trước.
- **Bạn thử** bằng điện thoại dùng 4G.
- Hướng dẫn và tệp bật/tắt được chép vào `WEB MAGNETO2/`.

## Người làm tự quyết
Tên tệp, câu chữ dải thông báo, số cổng nội bộ.

## Thêm khi làm
- Mã: `GlowLab/hosting/` (`compose.override.yaml`, `public.conf`, `web-online.sh`, `web-offline.sh`),
  `templates/public-notice.phtml`, tệp `Bật web.command` và `Tắt web.command`.
  Cách dùng: `docs/huong-dan-mo-web-ra-internet.md`.
- Địa chỉ công khai đặt ở cấp website, cấp mặc định giữ `magento.test` nên quản trị vẫn chạy tại máy.
- Ảnh `cloudflare/cloudflared` thực tế nặng 106MB (lớn hơn con số ghi ở trên).
- Khi đổi cổng, container tìm kiếm (OpenSearch) lỗi một lần lúc khởi động, khởi động lại thì chạy;
  đã dựng lại chỉ mục tìm kiếm. Chưa rõ nguyên nhân.
- Docker Desktop vẫn nghe cổng 80 và 443 trên mọi địa chỉ nhưng ngắt kết nối từ địa chỉ mạng.
- Bật web đo được khoảng 1 phút 35 giây; tắt khoảng 11 giây.
- Sao lưu: `~/Sites/magento-backups/2026-12-04-truoc-dot14/`.

## Đã thử (một lần bật, gọi từ chính máy này qua internet)
Trang chủ, danh mục, sản phẩm, tìm kiếm, thêm vào giỏ, bước địa chỉ giao hàng, tiếng Anh, trang Quét da,
dải thông báo, thẻ NOINDEX. Quản trị, cài đặt, SOAP, đăng nhập quản trị qua API: 404.
Từ địa chỉ mạng của máy: cơ sở dữ liệu, phpMyAdmin, redis, tìm kiếm không kết nối được; 80 và 443 bị ngắt.
Sau khi tắt: `magento.test` chạy lại, chế độ developer, đường dẫn cũ không còn vào được.

## Chưa kiểm tra
Điện thoại thật qua 4G, kết nối từ một máy khác cùng Wi-Fi, đặt đơn qua đường dẫn công khai,
camera qua đường dẫn công khai, nhiều người vào cùng lúc, bấm đúp tệp `.command`,
khởi động lại máy khi web đang mở.
