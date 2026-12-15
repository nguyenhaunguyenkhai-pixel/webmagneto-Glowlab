# Thiết kế: Đợt 19, thanh toán PayPal

Trạng thái: **đã duyệt (cách A), đã làm phần mã ngày 2026-12-10; chờ khóa Sandbox của bạn**

## Mục đích
Khách trả tiền bằng PayPal ngay trên GlowLab. Dùng cho demo môn học, **chỉ ở chế độ thử (Sandbox)**,
không chạm tiền thật.

## Hiện có
Magento 2.4.9 đã cài sẵn 3 đường: **PayPal Express Checkout** (`Magento_Paypal`), **Braintree**
(`PayPal_Braintree`) và Payment Services (cần tài khoản Adobe). Web đang có 3 cách trả: tiền mặt, chuyển khoản, ví.
Tiền gốc của cửa hàng là USD, khách thấy VND.

## Các cách đã xét
| Cách | Được | Mất |
|---|---|---|
| **A. PayPal Express Checkout có sẵn (đề xuất)** | Không cài thêm; nút PayPal ở giỏ, mini giỏ, trang sản phẩm, thanh toán; chỉ cần tài khoản Sandbox miễn phí | Dùng giao thức PayPal cũ (NVP), nhưng Sandbox vẫn chạy |
| B. Braintree có sẵn | Hiện đại, có thêm thẻ thử | Phải lập thêm tài khoản Braintree Sandbox và bật PayPal ở đó; nhiều bước cấu hình hơn |
| C. Tự viết module gọi PayPal REST | Mới nhất, tự chủ | Nhiều mã nhất, nhiều rủi ro, khó giải thích hơn |

## Khách thấy gì
```
Giỏ hàng / Thanh toán
  [ Tiến hành thanh toán ]
  [   PayPal   ]  ← nút vàng của PayPal
        ↓ bấm
  trang đăng nhập PayPal (Sandbox) → duyệt → quay về GlowLab → "Đặt hàng"
```
Khoản tiền hiện trên PayPal bằng **USD** (PayPal không nhận VND). Đơn hàng trên web vẫn hiện VND.

## Việc của mình
- Bật và cấu hình PayPal Express ở chế độ Sandbox, ghi tên hiển thị bằng 4 ngôn ngữ.
- Đặt nút ở giỏ hàng và thanh toán, đúng màu, hiện được ở điện thoại.
- Thử đủ luồng: đặt thành công, bấm Hủy ở PayPal, quay lại giỏ còn nguyên; đơn có mẫu thử/quà tặng.
- Đảm bảo luật mẫu thử và quà (đợt 18) vẫn đúng khi trả bằng PayPal.
- Hướng dẫn một trang: cách lập tài khoản Sandbox, chép khóa, demo.

## Việc của bạn (mình không làm thay)
1. Vào developer.paypal.com, đăng nhập, mở **Sandbox > Accounts**: dùng tài khoản **Business** làm cửa hàng và
   **Personal** làm người mua.
2. Lấy **API Username, Password, Signature** của tài khoản Business, nhập ở
   Stores > Configuration > Sales > Payment Methods > PayPal. **Đừng gửi chúng vào chat.**
3. Ở bước thử, tự đăng nhập tài khoản Personal trên trang PayPal.

Không có khóa thì mình làm được phần cấu hình và giao diện, nhưng chưa chạy được thanh toán thật.

## Không làm
PayPal thật (Live), hoàn tiền, thẻ qua PayPal, trả góp, Pay Later, IPN (máy chủ cục bộ không nhận được).

## Ràng buộc
- Chỉ Sandbox. Chuyển sang tiền thật cần tài khoản doanh nghiệp, ngoài phạm vi môn học.
- Số tiền trả bằng USD theo tỷ giá đang đặt (1 USD = 26.300 ₫).
- Khi **Bật web** ra internet, địa chỉ quay về PayPal là địa chỉ mới của đường hầm; phải thử lại một lần.
- Sao lưu cơ sở dữ liệu và mã trước khi sửa.

## Hoàn thành khi
- Nút PayPal hiện ở giỏ và thanh toán, ở 4 ngôn ngữ và nền sáng/tối.
- Một đơn trả bằng Sandbox đi hết luồng và hiện trong quản trị với phương thức PayPal.
- Hủy giữa chừng không mất giỏ.
- Cài trên máy khác lặp lại được bằng một lệnh (không gồm khóa).

## Người làm tự quyết
Vị trí nút, câu chữ, tên phương thức trong 4 ngôn ngữ.

## Thêm khi làm
- Cấu hình mặc định nằm trong `etc/config.xml` của module: PayPal Express bật, Sandbox, quốc gia cửa hàng US,
  nút ở giỏ và thanh toán (không ở trang sản phẩm). Khóa API nhập ở quản trị, không nằm trong mã.
- `Plugin/NoPayLater.php` tắt PayPal Credit (Pay Later), vì Magento bật nó cùng Express.
- Hướng dẫn: `docs/huong-dan-paypal.md`.

## Đã thử
PayPal có trong danh sách thanh toán và nút ở giỏ hàng. Khi chưa có khóa: bấm nút gọi tới PayPal Sandbox,
nhận lỗi xác thực, web báo "PayPal từ chối yêu cầu" bằng tiếng Việt và giỏ còn nguyên.

## Chưa kiểm tra
**Cả luồng thanh toán thật bằng Sandbox** (cần khóa của bạn), hủy ở PayPal, đơn có mẫu thử, nút ở 4 ngôn ngữ và
điện thoại, nền sáng/tối của khung PayPal, Bật web.
