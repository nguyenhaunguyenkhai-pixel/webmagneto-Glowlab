# Thiết kế: Đợt 8, quét da bằng camera và quy trình trực quan

Trạng thái: **đã duyệt, đã làm ngày 2026-12-03; còn chờ thử camera thật**

## Mục đích
Khách chưa biết da mình thuộc loại nào có một gợi ý để bắt đầu, và nhìn là hiểu thứ tự các bước dưỡng da.

## Mục tiêu
1. Trang **Quét da**: bật camera, đưa mặt vào khung phủ trên hình, chụp, nhận ước lượng.
2. Không có camera thì chọn một ảnh có sẵn trên máy; ảnh cũng chỉ xử lý trong trình duyệt.
3. Hiện ba chỉ số: độ bóng dầu, vùng đỏ, độ đều màu.
4. Hỏi thêm 2 câu: da thế nào vài giờ sau khi rửa mặt; có dễ đỏ, châm chích khi dùng đồ mới không.
5. Gợi ý một trong các loại da đang có, khách sửa được, rồi sang Routine Finder đã chọn sẵn.
6. Routine Finder hiện quy trình dạng dòng thời gian có số bước, ảnh, cách dùng ngắn, nút xem Sáng / Tối.

## Không làm
Mô hình AI nhận diện khuôn mặt hay da, VR, đo độ khô và lỗ chân lông từ ảnh, lưu ảnh hoặc kết quả trên máy chủ,
so sánh trước/sau, thêm mục menu mới, thêm sản phẩm mới (kể cả chống nắng).

## Các cách đã xét
| Cách | Được | Mất |
|---|---|---|
| **A: khung mặt cố định, tự đo màu và độ sáng (người dùng chọn)** | Không tải gì thêm | Khung không bám mặt, không có mô hình AI |
| B: MediaPipe nhận diện khuôn mặt trong trình duyệt | Lưới AR bám mặt | Phải tải thư viện và mô hình |
| C: dịch vụ phân tích da bên ngoài | Có thể chính xác hơn | Ảnh mặt rời khỏi máy, cần khóa API, tốn phí |

## Khách thấy gì
```
[ hình camera, khung bầu dục ]     Độ bóng dầu   ▓▓▓▓░
 [ Chụp ]  [ Chọn ảnh ]            Vùng đỏ       ▓▓░░░
                                   Đều màu       ▓▓▓░░
                                   Câu 1, câu 2
                                   Gợi ý: Da hỗn hợp [đổi]  [ Xem quy trình ]

[ Sáng | Tối ]   (1)──(2)──(3)──(4)──(5)
```

## Cách làm
| Phần | Việc |
|---|---|
| Camera | Chỉ bật khi khách bấm nút; tắt sau khi chụp hoặc rời trang |
| Đo | JavaScript đọc các vùng cố định trong khung (trán, mũi, hai má) |
| Kiểm tra ảnh | Quá tối, quá sáng, hoặc không giống có da trong khung: nhắc chụp lại, khách vẫn trả lời tay được |
| Gợi ý loại da | Quy tắc cố định từ 2 câu trả lời và độ bóng; hiện lý do ngắn |
| Sáng / Tối | Sáng: rửa mặt, toner, serum, kem dưỡng. Tối: cả 5 bước (người làm đề xuất) |
| Lối vào | Nút ở Routine Finder và ở dải quy trình trên trang chủ |

## Ràng buộc
- Gọi đúng là **ước lượng bằng màu và độ sáng của ảnh**, không dùng chữ "AI", không phải chẩn đoán y tế.
  Ghi rõ kết quả phụ thuộc ánh sáng, camera, trang điểm và có thể kém chính xác hơn với một số tông da.
- Ảnh không rời trình duyệt, không lưu lại. Trang nói điều này trước khi xin quyền camera.
- Đủ 4 ngôn ngữ; đọc được ở chế độ sáng, tối, trên điện thoại; dùng được bằng bàn phím.
- Thêm vào giỏ cả quy trình vẫn chạy như cũ.
- Sao lưu theme, module trước khi sửa.

## Hoàn thành khi
- Phần đo và quy tắc loại da có bài kiểm tra chạy bằng Node.
- Chọn ảnh thử (ảnh vẽ, không phải mặt người thật) ra đủ chỉ số, gợi ý, và sang đúng quy trình.
- Từ chối quyền camera thì trang vẫn dùng được qua chọn ảnh và trả lời tay.
- Nút Sáng / Tối đổi đúng các bước. Mã chép về `WEB MAGNETO2/GlowLab/`.
- **Bạn tự thử camera thật** ở bước cuối; người làm không thử được phần này.

## Người làm tự quyết
Ngưỡng đo, câu chữ, kiểu dòng thời gian, bố cục.

## Thêm khi làm
- Mã: `Controller/Scan`, `templates/scan.phtml`, `view/frontend/web/js/{skin,scan,daytime}.js`,
  `Test/Js/skin.test.js`; sửa `ViewModel/Routine.php`, `templates/routine.phtml`.
- Ngưỡng đo nằm trong `skin.js`, đặt theo ảnh vẽ. Cần chỉnh sau khi thử bằng mặt thật.
- Chạy kiểm tra: `bin/cli node app/code/GlowLab/Beauty/Test/Js/skin.test.js`.
- Sao lưu: `~/Sites/magento-backups/2026-12-03-dot8/`.

## Cài lại trên máy khác
Như các đợt trước. Camera chỉ chạy trên địa chỉ HTTPS (hoặc localhost).

## Chưa kiểm tra
Camera thật và khuôn mặt thật; độ đúng của ba chỉ số; trên điện thoại thật; bấm thêm cả quy trình vào giỏ
sau khi đổi giao diện (mã gửi đi không đổi); bản dịch chưa được người bản ngữ rà.
