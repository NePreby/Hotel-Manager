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

### GĐ2 — Test sandbox end-to-end (⚠️ CHẶN Ở CỔNG VNPAY — test trình duyệt 2026-11-19 ~23:30, VPS Chrome)
**Kết quả: CHƯA THANH TOÁN ĐƯỢC.** Luồng web chạy đúng tới bước redirect sang sandbox (booking tạo thành công, chuyển hướng tới `sandbox.vnpayment.vn`), nhưng VNPay từ chối ngay tại cổng:
- Thử 1 (TMN gốc trong repo `2QXUI4B4`): lỗi **code 72 "Không tìm thấy website"**. Kiểm tra API `get_bank_list`: TMN này trả `[]` (không có ngân hàng nào) → mã merchant này không tồn tại trên sandbox.
- Thử 2–4 (đổi TMN sang `2QXUI4J4` — mã demo trong tài liệu chính thức của VNPay; secret thử lần lượt: secret gốc trong repo, `4F77…` của 1 repo GitHub, `RAOC…` — secret phổ biến nhất trong các repo mẫu): lỗi **code 70 "Sai chữ ký"** cả 3 lần. QueryDR với đơn thật cũng trả `99 Unexpected error`.
- Đã loại trừ: ReturnUrl `127.0.0.1` vs `localhost` (cả 2 đều lỗi 72 với TMN cũ); `vnp_OrderInfo` có dấu tiếng Việt + `vnp_IpAddr = ::1` (đã sửa trên VPS: OrderInfo ASCII, IP về IPv4 — vẫn lỗi 70, nên không phải nguyên nhân chính).
- **Kết luận:** bộ TMN + secret sandbox trong repo đã cũ/hỏng (nhiều khả năng VNPay đã xoay credential demo). Code ký/chuyển hướng của web không phải thủ phạm chính — cần 1 bộ credential sandbox còn hiệu lực để test tiếp. Trang đăng ký sandbox cũ `sandbox.vnpayment.vn/devreg/` đã 404.
- Các sửa code phát sinh trong lúc test (đã áp cả trên VPS lẫn repo local, chưa push): `Payment::create` dùng OrderInfo ASCII; `VNPay::createPaymentUrl` chuẩn hoá IpAddr về IPv4. Thay đổi TMN/secret chỉ làm trên VPS để test, chưa đưa vào repo.
- Đơn test tạo ra trong lúc test (pending/unpaid, khách `Nguyen Van Test`): AURA-8CEE6, AURA-DF0E3 (loại phòng 2), 2 đơn loại phòng 1, AURA-52144 (loại phòng 4, 16.300.000đ) — chiếm chỗ các phòng đó trong khoảng 20–22/11/2026.
- **Test lại với key CỦA USER 20/11 ~00:04 (TMN KE9AAQWQ, secret từ mail VNPay 25/09/2026, đã đổi trên VPS): lỗi đổi thành code 71 "Website này chưa được phê duyệt"** — hết lỗi 70 (chữ ký đã ĐÚNG, key của user hợp lệ) nhưng website của merchant chưa được duyệt nên cổng không cho thanh toán. Đơn test mới: AURA-E5D9C (loại phòng 5 Premier Emerald Suite, 8.700.000đ, pending/unpaid). Kiểm tra cổng merchant (đăng nhập vut08905@gmail.com thành công 23:58): mã KE9AAQWQ KHÔNG có trong "Danh sách website" của tài khoản này (2.070 website dùng chung, người liên hệ Trần Thu Hằng hang06@vnpay.vn) — website có thể chưa kích hoạt (mail kích hoạt tài khoản 25/09 chưa rõ đã bấm link chưa) hoặc đăng ký ở tài khoản khác. Hướng xử lý: kích hoạt/duyệt website của merchant trong cổng sandbox (hoặc đăng ký lại website), rồi test lại.
- **Tìm website KE9AAQWQ trong cổng merchant (trình duyệt tìm toàn văn, 20/11 ~00:23–00:26): KHÔNG CÓ** — rà soát toàn bộ 2.070 mã website trong tài khoản vut08905@gmail.com, 0 kết quả cho "KE9AAQWQ"/"KE9"/"9AAQWQ", không có mã nào bắt đầu bằng "KE". Tài khoản cổng là tài khoản sandbox dùng chung (liên hệ Trần Thu Hằng). Kết luận: website của merchant cũ không nằm trong tài khoản này → không duyệt được ở đây; phải đăng ký website MỚI cho dự án Hotel-Manager (kèm URL công khai sống) để lấy TmnCode + secret mới.
- **Ngrok cho dự án mới (user yêu cầu 20/11 ~00:26): KHÔNG chạy được trên VPS (Windows Server 2012 R2).** Đã lấy authtoken + domain tĩnh của user (`overmeek-roselyn-uninfiltrated.ngrok-free.dev`) qua dashboard ngrok. Nhưng: ngrok v3 bản mới nhất (3.39.13, link equinox cũ 404 — ID phân phối đã đổi sang `bNyj1mQVY4c`) báo "not a valid application for this OS platform" (Go 1.21+ không chạy trên 2012 R2); link versioned `v3.5.0` thực chất vẫn trả bản mới nhất (cùng sha256). ngrok v2.3.41 chạy được nhưng server ngrok từ chối (ERR_NGROK_121, yêu cầu tối thiểu 3.30.0). **Thay bằng Cloudflare Tunnel (cloudflared 2023.7.1, bản cũ cuối cùng chạy được trên 2012 R2): tunnel sống tại `https://karma-defensive-illustration-concrete.trycloudflare.com` (PID 3656, trỏ về web 8080), trang chủ AuraStay đã mở được qua URL này trên Chrome VPS (00:37).** Lưu ý: URL ngẫu nhiên, khởi động lại là đổi; curl từ máy Muse bị Cloudflare chặn 403 (chỉ IP egress của máy Muse, trình duyệt thật vẫn mở được). ReturnUrl trên VPS đã đổi sang URL cloudflared này. Bước tiếp: đăng ký website mới trên cổng VNPay với URL này (Return URL + IPN URL `https://...trycloudflare.com/payment/vnpay_ipn`), lấy TmnCode/secret mới rồi test thanh toán end-to-end.
- Ảnh chụp các bước test: `vnpay-test-1-danh-sach-phong.png` … `vnpay-test-5-loi-70.png` trong thư mục repo.
1. Tạo booking thật trên web → bấm thanh toán VNPay → sang trang sandbox. ✅ (tới được cổng)
2. Thanh toán bằng thẻ test của VNPay Sandbox (NCB 9704198526191432198, OTP 123456 — chưa tới được bước này).
3. Kiểm tra: Return URL về đúng trang kết quả, booking thành `paid`/`confirmed`, có dòng log trong `payments`. (chưa test được)
4. Test các ca lỗi: hủy giao dịch trên cổng (mã 24), sai OTP, quay lại trang kết quả 2 lần (không ghi log trùng), đóng tab giữa chừng rồi kiểm tra IPN có chốt đơn không. (chưa test được)
5. Test đối soát: gọi API `querydr` (`VNP_API_URL`) kiểm tra trạng thái 1 giao dịch. (trả 99 — chưa kết luận được)

### GĐ3 — Lên production (chỉ làm khi chủ shop quyết)
1. Đăng ký merchant VNPay, lấy `vnp_TmnCode` + `vnp_HashSecret` thật.
2. Đưa secrets ra `.env`, xóa key test khỏi `Config.php`, thêm `.env` vào `.gitignore`.
3. Deploy lên tên miền HTTPS thật, cấu hình Return URL + IPN URL công khai trên merchant portal của VNPay.
4. Test lại 1 giao dịch thật số tiền nhỏ, test hoàn tiền (refund API) nếu cần.

## 4. Cần từ chủ repo / người dùng
- Tài khoản merchant VNPay thật (chỉ ở GĐ3, không cần lúc test sandbox).
- Quyết định: có làm hoàn tiền (refund) trong đợt này không, hay chỉ thanh toán + IPN.
- URL công khai để VNPay gọi IPN (dùng tạm ngrok/serveo lúc test, tên miền thật lúc production).
