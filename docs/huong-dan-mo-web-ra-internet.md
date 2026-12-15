# Mở GlowLab cho người khác xem

## Mỗi lần dùng
1. Mở **Docker Desktop**, cắm sạc, nối mạng.
2. Bấm đúp **Bật web** (trong thư mục `WEB MAGNETO2`). Chờ khoảng 2 phút.
3. Cửa sổ in ra đường dẫn `https://....trycloudflare.com/` (đã chép sẵn, dán là gửi được).
4. Xong thì bấm đúp **Tắt web**.

Mỗi lần bật là một đường dẫn mới.

## Lưu ý
- **Luôn bấm Tắt web khi xong**, kể cả sau khi máy khởi động lại. Nếu không, `magento.test` vẫn chuyển sang đường dẫn cũ đã chết.
- Khi web đang mở, quản trị vẫn ở `https://magento.test/admin` trên máy bạn; người ngoài không vào được.
- Đừng gập máy. Mất mạng hoặc Mac ngủ là người khác không vào được.
- Người xem đăng ký và đặt hàng được thật, thông tin nằm trên máy bạn. Dặn họ đừng nhập thông tin thật.
- Thư của web được giữ trong máy (http://localhost:1080), không gửi ra ngoài.
- Cloudflare không cam kết bản miễn phí này chạy liên tục.

## Nếu có lỗi
- "Hãy mở Docker Desktop": mở Docker, chờ nó chạy xong rồi bấm lại.
- Đường dẫn chưa vào được: chờ 1 phút rồi tải lại.
- Bật bị lỗi giữa chừng: bấm **Tắt web**, rồi bật lại.
- macOS không cho mở tệp `.command`: bấm chuột phải vào tệp, chọn Mở.

## Cài trên máy khác (dùng docker-magento của Mark Shust)
Chép `GlowLab/hosting/compose.override.yaml` vào thư mục dự án Magento; chép `public.conf`,
`web-online.sh`, `web-offline.sh` vào thư mục con `glowlab/`; chạy `bin/restart`.
Tệp `.command` đang trỏ tới `~/Sites/magento`.
