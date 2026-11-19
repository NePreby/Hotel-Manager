# KẾ HOẠCH LÀM VNPAY — Hotel-Manager (AuraStay)

Repo: `NePreby/Hotel-Manager` — bản local: `~/workspace/hotel-manager`
Ngày lập: 2026-11-19. Trạng thái code VNPay hiện tại: đã có khung, chưa test chạy thật.

## 1. Hiện trạng code (đã đọc kỹ)

- `Core/Config.php`: VNPay Sandbox, `VNP_TMN_CODE = 2QXUI4B4`, hash secret là bộ test chuẩn public của VNPay, `VNP_URL = sandbox.vnpayment.vn/paymentv2/vpcpay.html`, `VNP_API_URL` đã khai báo nhưng **chưa dùng ở đâu**.
- `Core/VNPay.php`: `createPaymentUrl()` tạo link pay (amount × 100, `vnp_TxnRef = booking_code`, HMAC-SHA512, sort alphabet) — đúng chuẩn; `validateSignature()` kiểm tra chữ ký trả về; `getResponseMessage()` dịch mã lỗi.
- `Controllers/Payment.php`: `create()` → redirect sang VNPay; `vnpay_return()` → check chữ ký + `vnp_ResponseCode == '00'` thì set booking `paid` + `confirmed` và ghi log `payments`; ngược lại ghi log `failed`. `result()` chỉ hiển thị.
- `Controllers/Booking.php::store()`: tạo booking `unpaid`/`pending` (VNPay) hoặc `confirmed` (tiền mặt), tính tiền = `base_price × số đêm`, chống overbooking bằng transaction.
- Bảng `payments` đã có đủ trường: `transaction_id`, `vnp_response_code`, `vnp_bank_code`, `amount`, `status`, `raw_response`.

## 2. Lỗ hổng phải sửa trước khi test thật

| # | Vấn đề | Mức độ |
|---|--------|--------|
| 1 | **Không có IPN endpoint.** Chỉ có Return URL (trình duyệt khách redirect về). Khách đóng tab / mất mạng lúc trả về là đơn vẫn `unpaid` dù VNPay đã trừ tiền. VNPay bắt buộc có IPN để chốt trạng thái. | Bắt buộc |
| 2 | **Không đối chiếu số tiền.** `vnpay_return()` lấy `vnp_Amount` từ VNPay nhưng không so với `bookings.total_amount`. Kẻ giả return có thể đổi amount. | Bắt buộc |
| 3 | **Không chống xử lý trùng.** Return/IPN gọi lại lần 2 vẫn `updatePaymentStatus` + ghi thêm 1 dòng log `success`. Cần: nếu booking đã `paid` thì bỏ qua, chỉ trả kết quả. | Bắt buộc |
| 4 | **Chỉ check `vnp_ResponseCode`, không check `vnp_TransactionStatus`.** Theo chuẩn VNPay phải check cả 2 đều `00`. | Nên sửa |
| 5 | **Không có `vnp_ExpireDate`.** Link thanh toán không hết hạn — đơn treo có thể bị thanh toán muộn sau khi phòng đã bán cho người khác. | Nên sửa |
| 6 | **Secrets hardcode trong `Config.php` và đã commit lên git.** Key thật sau này phải đưa ra `.env` / biến môi trường, không commit. | Trước khi lên production |
| 7 | **`Payment::create()` không kiểm tra quyền sở hữu đơn.** Ai biết `booking_code` cũng tạo được link thanh toán cho đơn đó. | Nên sửa |
| 8 | Return URL lấy từ `HTTP_HOST` (`getBaseUrl()`). Chạy localhost thì VNPay redirect về được (qua trình duyệt khách), nhưng IPN thì VNPay gọi thẳng server — cần URL công khai (ngrok/serveo/tên miền + HTTPS). | Khi test IPN |

## 3. Các giai đoạn

### GĐ0 — Môi trường (đang làm)
- Cài PHP 8.3 + MariaDB (MySQL) trên VM, `php -S 127.0.0.1:8000` trỏ vào repo.
- Import `database/schema.sql` → `seed_data.sql` → `add_20_hotels.sql` vào DB `hotel_manager` (user `root`, pass trống — khớp `Config.php`).
- Kiểm tra đăng nhập admin mẫu `admin@aurastay.com` / `admin123`, chạy thử luồng đặt phòng bằng tiền mặt (không qua VNPay).

### GĐ1 — Sửa code VNPay (theo bảng mục 2) — ✅ XONG 2026-11-19, nhánh `vutoan`
1. ✅ `Payment::vnpay_ipn()`: validate chữ ký → tìm booking → đã `paid` → check amount → check `ResponseCode` + `TransactionStatus` → cập nhật + log → trả JSON `RspCode` (`01`/`02`/`04`/`97`/`00`).
2. ✅ `vnpay_return()`: thêm check amount + đã paid + `TransactionStatus`; chữ ký sai thì không ghi log.
3. ✅ `vnp_ExpireDate` (+15 phút) khi tạo link (`Core/VNPay.php`).
4. ✅ Check quyền sở hữu đơn ở `Payment::create()` (chủ đơn hoặc admin/staff; đơn khách vãng lai `user_id NULL` thì mã đơn là bí mật).
5. ✅ **Bug phát hiện thêm khi test:** `VNPay::validateSignature()` cũ tính cả tham số `url` do router rewrite đưa vào `$_GET` (`?url=payment/vnpay_return`) nên chữ ký luôn sai — cả trên `php -S` lẫn Apache `.htaccess` thật. Đã sửa: chỉ tính các tham số `vnp_*` (đúng chuẩn VNPay).
6. ✅ `Config::getVnpIpnUrl()` mới (URL khai báo trên Merchant Portal VNPay); `PaymentModel::hasPaymentLog()` chống log trùng.
- Test trên VPS (2026-11-19 22:2x, `C:\temp\vnpay_test.php` + ownership test): **16/16 PASS** (return success/replay/sai amount/code 24, IPN 00/02/97/01/04/failed-txn) + **3/3 ownership** (đơn người khác → về profile, đơn của mình + đơn khách vãng lai → sang sandbox VNPay). Dữ liệu test đã tự xóa.

### GĐ2 — Test sandbox end-to-end (chưa làm — cần trình duyệt + thẻ test VNPay)
1. Tạo booking thật trên web → bấm thanh toán VNPay → sang trang sandbox.
2. Thanh toán bằng thẻ test của VNPay Sandbox (lấy theo tài liệu sandbox tại thời điểm test, không dùng thẻ thật).
3. Kiểm tra: Return URL về đúng trang kết quả, booking thành `paid`/`confirmed`, có dòng log trong `payments`.
4. Test các ca lỗi: hủy giao dịch trên cổng (mã 24), sai OTP, quay lại trang kết quả 2 lần (không ghi log trùng), đóng tab giữa chừng rồi kiểm tra IPN có chốt đơn không.
5. Test đối soát: gọi API `querydr` (`VNP_API_URL`) kiểm tra trạng thái 1 giao dịch.

### GĐ3 — Lên production (chỉ làm khi chủ shop quyết)
1. Đăng ký merchant VNPay, lấy `vnp_TmnCode` + `vnp_HashSecret` thật.
2. Đưa secrets ra `.env`, xóa key test khỏi `Config.php`, thêm `.env` vào `.gitignore`.
3. Deploy lên tên miền HTTPS thật, cấu hình Return URL + IPN URL công khai trên merchant portal của VNPay.
4. Test lại 1 giao dịch thật số tiền nhỏ, test hoàn tiền (refund API) nếu cần.

## 4. Cần từ chủ repo / người dùng
- Tài khoản merchant VNPay thật (chỉ ở GĐ3, không cần lúc test sandbox).
- Quyết định: có làm hoàn tiền (refund) trong đợt này không, hay chỉ thanh toán + IPN.
- URL công khai để VNPay gọi IPN (dùng tạm ngrok/serveo lúc test, tên miền thật lúc production).
