# Thiết kế: Đợt 18, bổ sung các yêu cầu môn học

Trạng thái: **đã duyệt, đã làm ngày 2026-12-07**

## Mục đích
GlowLab đáp ứng đủ danh sách yêu cầu bạn gửi, và demo được từng mục cho người chấm.

## Đối chiếu với web hiện tại
| Yêu cầu | Hiện có | Cần làm |
|---|---|---|
| Thuộc tính: thương hiệu, loại da, thành phần, dung tích, màu, hạn dùng/PAO, xuất xứ | Đã có | Điền chỗ còn trống |
| Thuộc tính: **loại sản phẩm** | Chưa | Thêm, lọc được ở trang danh mục |
| Sản phẩm có lựa chọn, bộ quà (bundle) | Đã có (5 sản phẩm, 3 combo) | Không |
| Mẫu thử, bản mini | Chưa | Thêm 3 mẫu thử, 2 bản mini bán lẻ |
| Quà tặng khi mua (cart rule) | Chưa có luật giỏ hàng nào | Làm |
| Giá nhóm VIP | Chưa | Làm |
| Mã giảm giá khách quen | Chưa | Làm |
| Tab Thành phần, Hướng dẫn dùng | Đang nằm chung bảng "Thông tin thêm" | Tách 2 tab riêng |
| Đánh giá có kiểm duyệt | Magento đã giữ chờ duyệt; web chưa có đánh giá nào | Không viết mã, chỉ thử và ghi cách demo |
| Trang cam kết chính hãng | Chưa | Làm |
| Blog / mẹo làm đẹp (SEO) | Chưa | Làm |
| Form theo loại da **lọc sản phẩm** | Có Tìm quy trình và "Dành cho bạn" (chỉ gợi ý) | Làm form lọc |
| Chọn mẫu thử miễn phí trong giỏ | Chưa | Làm |

## Khách thấy gì
```
Giỏ hàng
┌ Chọn mẫu thử miễn phí (tối đa 2) ───────────────┐
│ [ ] Toner 10ml   [x] Serum 5ml   [ ] Kem 5ml    │
│                                   [Thêm vào giỏ]│
└─────────────────────────────────────────────────┘
  Serum mẫu 5ml     20.000 ₫  → giảm 100%
Chưa đủ mức: "Mua thêm ... ₫ để chọn mẫu thử"

Trang Chăm sóc da
[Loại da ▾] [Vấn đề da ▾] [Lọc sản phẩm]  → danh sách chỉ còn sản phẩm hợp
```

## Cách làm
| Mục | Cách |
|---|---|
| Mẫu thử trong giỏ | Khung chọn do module thêm. Giá về 0 bằng **luật giỏ hàng** giảm 100%. Đơn từ khoảng 500.000 ₫. Tụt dưới mức thì mẫu tự rời giỏ. Mẫu thử không bán riêng |
| Quà tặng | Cùng cơ chế: đơn từ khoảng 1.000.000 ₫ được nhận thêm 1 bản mini |
| VIP | Nhóm khách "VIP", giá riêng thấp hơn 10%. Bạn gán khách vào nhóm ở trang quản trị |
| Khách quen | Mã `GLOWTHANKS` giảm 5%, khách đã đăng nhập, mỗi người 1 lần |
| Form lọc | Dùng bộ lọc sẵn có của trang danh mục |
| Blog | 3 bài mẹo làm đẹp và 1 trang danh sách, làm bằng trang CMS, có tiêu đề và mô tả SEO; mục menu "Cẩm nang"; bật sitemap |
| Chính hãng | 1 trang CMS, liên kết ở chân trang |
| Dữ liệu | Tạo bằng một lệnh `glowlab:coursework` chạy lại được, để cài trên máy khác vẫn đủ |

## Các cách đã xét
| Việc | Chọn | Cách khác | Lý do |
|---|---|---|---|
| Quà tặng, mẫu thử | Khách chọn, luật giỏ hàng giảm 100% | Mua extension tự thêm quà | Magento bản mở không tự thêm quà; extension tốn phí, chưa chắc hợp 2.4.9 |
| Blog | Trang CMS | Cài extension blog | Không phải tải thêm, ít rủi ro trước demo. Mất: không có bình luận, chuyên mục |
| Lọc theo loại da | Bộ lọc danh mục | Viết trang lọc riêng | Có sẵn phân trang, sắp xếp |

## Không làm
Tích điểm thưởng thật (chỉ có mã giảm giá), bình luận blog, đánh giá bịa.

## Ràng buộc
- Đủ 4 ngôn ngữ, sáng/tối, điện thoại. Web phải đang tắt với bên ngoài.
- Sao lưu cơ sở dữ liệu, mã, theme, ảnh trước khi sửa.
- Giá, mức đơn, bài viết, cam kết chính hãng là **dữ liệu tự đặt**, ghi vào `du-lieu-tu-dat-can-thay.md`. Ảnh mẫu thử, bản mini là hình vẽ.

## Hoàn thành khi
- Mỗi dòng yêu cầu có một thao tác demo, ghi trong tài liệu này.
- Thử trên web: đủ và không đủ mức nhận mẫu, chọn quá 2 mẫu, bớt hàng sau khi chọn, đặt đơn có mẫu thử, giá khách VIP, mã giảm giá, lọc theo loại da.

## Người làm tự quyết
Câu chữ, nội dung bài viết, tên và giá mẫu thử, vị trí khung.

## Khác với thiết kế
Luật giỏ hàng quà tặng **không có điều kiện tổng tiền**: Magento 2.4.9 chỉ tính điều kiện đó trên chính
các món được giảm, nên không bao giờ đạt. Mức đơn (19 và 38 USD, khoảng 500.000 ₫ và 999.000 ₫) do module giữ
(`Model/Reward/Policy.php`) và kiểm lại lúc đặt đơn.

## Cách demo từng yêu cầu
| Yêu cầu | Thao tác |
|---|---|
| Thuộc tính | Chăm sóc da > bộ lọc "Loại sản phẩm"; trang sản phẩm > "Thông tin chi tiết" |
| Lựa chọn, bộ quà | Son, nước hoa; menu Combo |
| Mẫu thử, mini | Sữa rửa mặt mini, dưỡng thể mini; khung mẫu thử trong giỏ |
| Quà tặng (cart rule) | Giỏ trên 1.000.000 ₫ chọn 1 quà; quản trị: Marketing > Cart Price Rules |
| Giá VIP | Quản trị: Customers, đổi nhóm một khách sang VIP, đăng nhập khách đó, giá thấp hơn 10% |
| Mã khách quen | Đăng nhập, nhập `GLOWTHANKS` trong giỏ |
| Tab | Trang Calming Toner: "Thành phần", "Hướng dẫn sử dụng" |
| Kiểm duyệt đánh giá | Gửi đánh giá, vào Marketing > Pending Reviews duyệt |
| Chính hãng, blog, SEO | Chân trang; menu Cẩm nang; `/sitemap.xml` |
| Lọc theo loại da | Chăm sóc da > chọn loại da > Lọc sản phẩm |
| Mẫu thử trong giỏ | Thêm đủ 500.000 ₫, chọn tối đa 2 |

## Cài trên máy khác
Sau `glowlab:seed`, `glowlab:vietnamize`: chạy `glowlab:coursework`, `glowlab:images`, reindex.
Sitemap tạo ở Marketing > Site Map.

## Đã thử
Giỏ khách vãng lai: thiếu mức, đủ mức, xin 3 mẫu chỉ được 2, một quà, bớt hàng thì món miễn phí rời giỏ.
Đặt đơn qua API: mẫu thử khi chưa đủ mức bị từ chối; đơn đủ mức đặt được, giảm đúng 26.300 ₫.
Giá VIP và mã giảm giá (tính trên giỏ trong bộ nhớ). Lọc loại da, tab, trang bài viết 4 ngôn ngữ.
Đơn thử còn trong quản trị, tên "Test Dot18": 000000007 (đặt trước khi sửa lỗi giảm giá) và 000000009.

## Chưa kiểm tra
Đặt đơn bằng giao diện thanh toán, khách đăng nhập thật (VIP, mã), kiểm duyệt đánh giá, điện thoại thật,
giỏ hàng và form lọc ở cỡ điện thoại, giao diện sáng, Safari, Bật web.
Sao lưu: `~/Sites/magento-backups/2026-12-07-truoc-dot18/`.
