# Thanh toán PayPal (chế độ thử)

GlowLab dùng PayPal Express Checkout có sẵn của Magento, ở chế độ **Sandbox**: không có tiền thật.
Mã đã bật sẵn; còn thiếu **khóa của tài khoản Sandbox của bạn**.

## Lập khóa (làm một lần)
1. Vào https://developer.paypal.com, đăng nhập bằng tài khoản PayPal của bạn.
2. Mở **Testing Tools > Sandbox Accounts**. Có sẵn hai tài khoản mẫu: **Business** (cửa hàng) và **Personal** (người mua).
3. Bấm vào tài khoản **Business**, chọn **View/Edit account > API Credentials** (thẻ NVP/SOAP). Chép:
   **API Username, API Password, Signature**.
4. Mở quản trị https://magento.test/admin > **Stores > Configuration > Sales > Payment Methods > PayPal >
   Express Checkout** (có thể cần mở mục *Other PayPal Payment Solutions* trước).
5. Dán ba giá trị vào *API Username / API Password / API Signature*, giữ **Sandbox Mode = Yes**, bấm **Save Config**.
   Rồi chạy `bin/magento cache:flush` (hoặc Cache Management > Flush).

**Đừng gửi khóa vào chat hay đưa vào nhóm.** Sandbox vẫn nên xem là bí mật.

## Demo
1. Thêm sản phẩm vào giỏ, bấm nút **PayPal** (giỏ hàng) hoặc chọn **PayPal** ở trang thanh toán.
2. Đăng nhập bằng tài khoản **Personal** trong Sandbox (email và mật khẩu xem ở trang Sandbox Accounts).
3. Duyệt thanh toán, quay lại GlowLab, bấm **Đặt hàng**.
4. Quản trị > Sales > Orders: đơn có phương thức *PayPal*.

## Cần biết
- PayPal không nhận VND: số tiền trên PayPal hiện bằng **USD** (1 USD = 26.300 ₫). Đơn trên web vẫn hiện VND.
- Hủy giữa chừng thì quay về giỏ hàng, giỏ còn nguyên.
- Chưa có khóa hoặc khóa sai: nút vẫn hiện nhưng báo lỗi "PayPal từ chối yêu cầu", giỏ không mất.
- Mẫu thử và quà tặng (đợt 18) vẫn áp dụng khi trả bằng PayPal.
- Pay Later (PayPal Credit) bị tắt.
- Khi **Bật web** ra internet, địa chỉ quay về là địa chỉ mới của đường hầm; thử lại một lần.
- Không chuyển sang tiền thật (Live) trong môn học này.

## Cài trên máy khác
Chép module (đã gồm cấu hình mặc định), `bin/magento setup:upgrade`, rồi nhập khóa như trên.
