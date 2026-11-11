# BỘ THIẾT KẾ GIAO DIỆN HỆ THỐNG QUẢN LÝ & ĐẶT PHÒNG KHÁCH SẠN (AURASTAY)
> **Dự án Stitch MCP**: `projects/1962161514357823384`  
> **Bộ nhận diện & Design System**: **AuraStay** (`assets/5db4ac0b66024b2f90033aec159eff5b`)  
> **Ngôn ngữ thiết kế**: Editorial Luxury & Architectural Minimalism (Tối giản thượng lưu, hạn chế tối đa icon vụn vặt, chú trọng Typography và Breathing Space).  
> **Bảng màu chủ đạo**:
> - **Chính (Primary)**: Deep Obsidian Navy (`#0F172A`)
> - **Điểm nhấn (Secondary)**: Champagne Gold (`#C5A059`)
> - **Nền (Neutral / Background)**: Pearl White (`#F8FAFC` & `#FFFFFF`)
> - **Bề mặt phụ (Surface)**: Soft Slate Container (`#F1F5F9` / `#E2E8F0`)
> - **Kiểu chữ (Typography)**: *Playfair Display* (Tiêu đề, trích dẫn, tên phòng) & *Plus Jakarta Sans* (Nội dung, bộ lọc, bảng dữ liệu, form input).

---

## DANH SÁCH 10 MÀN HÌNH ĐÃ THIẾT KẾ TRÊN STITCH

### PHÂN HỆ KHÁCH HÀNG (CUSTOMER PORTAL)

#### 1. Trang chủ & Tìm kiếm Khách sạn (Home Page & Discovery)
- **Mã màn hình Stitch**: `d7f53477d12a40648a32e20e5cbc2734`
- **Tương ứng MVC View**: `Views/HomeView.php`
- **Kích thước**: 2560 x 9786 (Desktop)
- **Điểm nổi bật**:
  - Banner Hero nghỉ dưỡng cao cấp với thanh tìm kiếm nhanh đa chức năng (Địa điểm, Ngày nhận/trả phòng, Số lượng khách).
  - Khám phá các khu nghỉ dưỡng & biệt thự tiêu biểu với thẻ thông tin sang trọng.
  - Bộ sưu tập trải nghiệm độc bản, đánh giá từ khách thượng lưu và cam kết dịch vụ cao cấp.
- **Xem trước**: [Ảnh chụp Screenshot](https://lh3.googleusercontent.com/aida/AEtjO1WwFFpwTX8nwU4v56rVIV2eLYIRoHTrFhGE4tNeHW0EO6nlWwbFPxRWt8YoMCRakmhjgkL0HwZ0foFZFX-_yOoqYfDRK7xDpTWo4wMNXcnyYB6X_WrVhBdr0xZGeiSP56uuL7a0mPl3d5amyZxFXZ4teYfhkReT3k9AQ0ppKlt1fhuDv7aJXffssh8ehuxaSUvNfhZger0NAwm_s2aIPjmW5ZBi-X7sUjNq-k6ZEsnK7V59oIrhz8FVnlY)
- **Mã nguồn HTML**: [Tải HTML từ Stitch](https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1ZDkyNmU3MzhhYmEwMWVlNjkyMzA2MWJkNGJjEgsSBxCX0_Pf1RoYAZIBIwoKcHJvamVjdF9pZBIVQhMxOTYyMTYxNTE0MzU3ODIzMzg0&filename=&opi=89354086)

---

#### 2. Kết quả Tìm kiếm & Bộ lọc Đa tiêu chí (Search & Filter)
- **Mã màn hình Stitch**: `d1efe4e682664288908493c894765882`
- **Tương ứng MVC View**: `Views/RoomListView.php`
- **Kích thước**: 2560 x 4720 (Desktop)
- **Điểm nổi bật**:
  - Bộ lọc bên trái chi tiết: Khoảng giá (min-max slider), loại phòng (Standard, Superior, Deluxe, Suite, Villa), tiện nghi (Wifi, hồ bơi riêng, bữa sáng, đưa đón VIP), xếp hạng sao.
  - Danh sách thẻ phòng dạng ngang và lưới: Hiển thị diện tích ($m^2$), loại giường, số khách, điểm đánh giá và giá niêm yết theo đêm.
  - Tích hợp nhãn tình trạng phòng trực quan (*Còn 2 phòng trống / Đặt nhiều nhất*).
- **Xem trước**: [Ảnh chụp Screenshot](https://lh3.googleusercontent.com/aida/AEtjO1WoLSQyyqGGqnYS0jQ2EvQJE4Q42n9utbqbQeRnc6MYyvKGmAiF8_i-btMeEhb4lX_2wqQ-L78qnrhzDV9HJsrkqvTSWikeGJSH-wwXyHK5zU8Xi2SqtTxBwuTY4DDrjRbLaJm-ckwg5hF8tXx_8l5ez7IPatZjiLclhNimg7ZiMEiIl8_kUWxqNIYtgyg8DC5a4xNpOQAToHmzyAqghd1SkkA6RraIYNuSu1eBK6jgR2tpBia73qjSswA)
- **Mã nguồn HTML**: [Tải HTML từ Stitch](https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1ZDkyNjVlY2Y5OTgwOTEwNGY3MGU2MGNlZjQzEgsSBxCX0_Pf1RoYAZIBIwoKcHJvamVjdF9pZBIVQhMxOTYyMTYxNTE0MzU3ODIzMzg0&filename=&opi=89354086)

---

#### 3. Chi tiết Khách sạn & Chọn Loại phòng (Hotel & Room Detail)
- **Mã màn hình Stitch**: `d4d96c1498ed4d8da97d0bedb6fa5e93`
- **Tương ứng MVC View**: `Views/RoomDetailView.php`
- **Kích thước**: 2560 x 10804 (Desktop)
- **Điểm nổi bật**:
  - Album ảnh đa góc chụp chuẩn tạp chí kiến trúc nghỉ dưỡng.
  - Thông số chi tiết buồng phòng: Tiện nghi độc quyền, chính sách nhận/trả phòng, dịch vụ quản gia.
  - Khung Sticky Booking Dock cố định: Cho phép khách chọn ngày nhận/trả phòng, tự động tính tổng số đêm và hiển thị số tiền thanh toán theo thời gian thực.
  - Danh sách đánh giá xác thực từ các khách hàng trước đó.
- **Xem trước**: [Ảnh chụp Screenshot](https://lh3.googleusercontent.com/aida/AEtjO1WV7AZ-2xuIvPJ-UW59YznYU9tXl638fABtXlVqtQIQh6kIprVlVzpulCRE7U9pMYy7FWBR6UxWYsXNhGul13PNSZpY2y7cxrpNMdAQq-UJiGUu9xRB08d9ZFlTCgjkjrde3a2flXxuRkfJLjtlsEBB0ecw9Iq5n9Ky884v9QUSw52vLdOUbV8aM979bEEWr93PNI9moq4BrQCcu0FeWqf03Xtk-kaECBhOd1aTG0mOQpnXPn1K2cplWBs)
- **Mã nguồn HTML**: [Tải HTML từ Stitch](https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1ZDkyNjk2YWZkOGIwN2M0ZWI5NDgyMDI2NTIwEgsSBxCX0_Pf1RoYAZIBIwoKcHJvamVjdF9pZBIVQhMxOTYyMTYxNTE0MzU3ODIzMzg0&filename=&opi=89354086)

---

#### 4. Thanh toán & Xác nhận Đặt phòng (Checkout & VNPay Payment)
- **Mã màn hình Stitch**: `d406e5134ae144f59e202f009b4fa9c4`
- **Tương ứng MVC View**: `Views/BookingView.php` & `Views/PaymentResultView.php`
- **Kích thước**: 2560 x 6240 (Desktop)
- **Điểm nổi bật**:
  - Tóm tắt đặt phòng rõ ràng: Mã đơn hàng, hình ảnh phòng, số đêm, chi tiết phụ phí, thuế GTGT.
  - Form thông tin khách lưu trú: Tên, SĐT, Email, Yêu cầu đặc biệt (phòng không hút thuốc, nhận phòng sớm...).
  - Tích hợp cổng thanh toán trực tuyến **VNPay (HMAC-SHA512)** hoặc **Thanh toán tại quầy**.
  - Quy trình bảo mật với huy hiệu PCI-DSS, chính sách hoàn hủy miễn phí.
- **Xem trước**: [Ảnh chụp Screenshot](https://lh3.googleusercontent.com/aida/AEtjO1V16BMr5JGKMbBvK3CeLNAm3NfUT1NVU2HcYylCLlBk_8Ox4bP60PTQfDTXbxdWEOIun-Z7BC3hSvqzHkza1CEzI9_MtvKdPpLaYkaaSc7y0wBaORB-RcliaRLzVY6zGrSKZGoeTEmU2C789wzLCIF1PEkHJU3EovnX_GpTlynHtTCn0MFD_Dz8_35dsQ7DMrK3jRTs_U6hSg43vS2oFsl14tH8KdE-1rSuTl1QhFdGX5djU20zFX93bAQ)
- **Mã nguồn HTML**: [Tải HTML từ Stitch](https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1ZDkyNjUzODkzZmUwMWVlNjYxZGFmMGFmMzQxEgsSBxCX0_Pf1RoYAZIBIwoKcHJvamVjdF9pZBIVQhMxOTYyMTYxNTE0MzU3ODIzMzg0&filename=&opi=89354086)

---

#### 5. Đăng nhập & Đăng ký Tài khoản (Login & Register)
- **Mã màn hình Stitch**: `6ca378758667485484d8b9f086d06762`
- **Tương ứng MVC View**: `Views/LoginView.php` & `Views/RegisterView.php`
- **Kích thước**: 2560 x 2048 (Desktop)
- **Điểm nổi bật**:
  - Thiết kế Split-Screen đối xứng: Cột trái là hình ảnh nghệ thuật resort hoàng hôn ven biển với ánh đèn lung linh và trích dẫn thương hiệu; cột phải là khu vực đăng nhập/đăng ký tinh gọn.
  - Tab chuyển đổi mượt mà giữa Đăng nhập và Đăng ký.
  - Tích hợp liên kết chuyển đến cổng quản trị viên (`Admin & Staff Portal`).
  - Hạn chế tối đa icon rườm rà, sử dụng nhãn chữ sắc nét và viền mạ vàng tinh tế.
- **Xem trước**: [Ảnh chụp Screenshot](https://lh3.googleusercontent.com/aida/AEtjO1VTsHAoYoIgYwHBVgpV4qCIxPy6Cs_5JFapdX7-KD3jBT3lL78oQ-mnMDQca0ng63OUkcJPRsxTI6lPVKS7-SU-ZNYalFD3nK4skhw2GlqglRJ4Eh3SnwD7yM47RFehYDH5oW-URT8vIGskZIdtfRbdrkvkNJxzJoG_he1o8VlklVXsfm9wTgD_I7M1tJjnNJ13vyjtmT2AzJfGvEUvNOEjCIwtkvR1Ojx0Yw1KgiaUTMESfldq_NjeRw)
- **Mã nguồn HTML**: [Tải HTML từ Stitch](https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzNjYWFjYTVmMTE3MjRiMWE5NTNmMDA4NWUyMDdlN2Q4EgsSBxCX0_Pf1RoYAZIBIwoKcHJvamVjdF9pZBIVQhMxOTYyMTYxNTE0MzU3ODIzMzg0&filename=&opi=96797242)

---

#### 6. Hồ sơ Cá nhân, Lịch sử Đặt phòng & Đánh giá (Profile, Booking History & Reviews)
- **Mã màn hình Stitch**: `c6ddc383b26d4350b70b5638f9e437cb`
- **Tương ứng MVC View**: `Views/HistoryView.php` & `Views/Profile.php`
- **Kích thước**: 2560 x 4472 (Desktop)
- **Điểm nổi bật**:
  - Thẻ thông tin thành viên AuraClub sang trọng: Tên khách hàng, cấp bậc thẻ (Aura Gold Elite), điểm thưởng tích lũy.
  - Quản lý chuyến đi theo tab: *Tất cả, Sắp tới, Đã hoàn thành, Đã hủy*.
  - Đầy đủ nút nghiệp vụ: Xem chi tiết hóa đơn, Hủy đặt phòng (nếu đủ điều kiện chính sách), và nút "Đánh giá & Nhận xét".
  - Khu vực gửi đánh giá chất lượng lưu trú (Post-stay Review): Chấm sao 5 mức độ, nhận xét chất lượng phòng/phục vụ, kèm tùy chọn gửi ảnh thực tế.
- **Xem trước**: [Ảnh chụp Screenshot](https://lh3.googleusercontent.com/aida/AEtjO1Vvvo4aQPmAYfdM4Yp-hZLUj8cK8ZRMx_ig1KOL9N9queOGHpfT_9eIp4eoHx10bKiyQcgNUXQSGPjdhFTWQdZ7ZRnCFWbnZue1Vpw5X3EZrABR3mJ7Ofs_-W6Jq49DzFd5FTynW14ZYBp5hKkrKOMev2qYqb9W5F5PYGgACb3uWpX7-L2m3v7YcZqnomRrtLtOESAZGnIMUSfBoNFddEmq-zQUWL0JTOgT1M6CWvPOk4orZQOyd72U-_o)
- **Mã nguồn HTML**: [Tải HTML từ Stitch](https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzM5ZDMwYjJiZDVmODQwODJhNmQzNGIzOGUwNDIyMzg1EgsSBxCX0_Pf1RoYAZIBIwoKcHJvamVjdF9pZBIVQhMxOTYyMTYxNTE0MzU3ODIzMzg0&filename=&opi=96797242)

---

### PHÂN HỆ QUẢN TRỊ VIÊN (ADMIN & STAFF DASHBOARD)

#### 7. Bảng điều khiển Quản trị Tổng quan (Admin Overview Dashboard)
- **Mã màn hình Stitch**: `2635667438b04204ae138beb065cc138`
- **Tương ứng MVC View**: `Views/DashboardView.php`
- **Kích thước**: 2560 x 5552 (Desktop)
- **Điểm nổi bật**:
  - Thẻ KPI thống kê: Doanh thu theo tháng/năm, Tỷ lệ lấp đầy phòng (Occupancy Rate), Số lượt đặt phòng mới, Số lượt khách lưu trú.
  - Biểu đồ biến động doanh thu trực quan.
  - Danh sách đơn đặt phòng chờ xử lý và lịch trình khách nhận phòng (Check-in) trong ngày.
- **Xem trước**: [Ảnh chụp Screenshot](https://lh3.googleusercontent.com/aida/AEtjO1U4zLGu8BQmwHlHRHdbGDIWIP-Pi1qKhoz1PvirxYYW2kUcL3f3uThK0vFe0Naxkw5moKK8zwOMhQCRL0L_bYmtqaLvUFQSxfg70frjNalq0Zc7sPA6VIjsSNb5l8fI9SmQ9uGJvcrCjCFPobJF3vG1417faSqxf0C3MrpqN1lwkda0pG2-wkjE0omuqjb6hmCqha-yweHJ5RGyBY7kIQ_4u1vWKCHfaENNvxAbs-srJ3ixIc6Jz698uls)
- **Mã nguồn HTML**: [Tải HTML từ Stitch](https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1ZDkyN2Y0MDIzYWIwNTIyOWQ1ODc5MzE5NTYwEgsSBxCX0_Pf1RoYAZIBIwoKcHJvamVjdF9pZBIVQhMxOTYyMTYxNTE0MzU3ODIzMzg0&filename=&opi=89354086)

---

#### 8. Quản lý Phòng & Sơ đồ Buồng phòng Trực quan (Room Grid & Management)
- **Mã màn hình Stitch**: `cd1cfb10dcd4439ab380f5c4094f9fae`
- **Tương ứng MVC View**: `Views/AdminRoomView.php`
- **Kích thước**: 2560 x 5180 (Desktop)
- **Điểm nổi bật**:
  - Sơ đồ ma trận buồng phòng vật lý theo từng tầng.
  - Mã màu trạng thái: Xanh (Trống / Sẵn sàng đón khách), Đỏ/Cam (Đang có khách lưu trú), Vàng (Đang dọn dẹp / Chờ bàn giao), Xám (Bảo trì / Sửa chữa).
  - Thao tác nhanh: Chuyển đổi trạng thái phòng trực tiếp, thêm phòng mới, điều chỉnh giá theo mùa.
- **Xem trước**: [Ảnh chụp Screenshot](https://lh3.googleusercontent.com/aida/AEtjO1WdvVLQAE0jH4vOvZgniwxfD5qNZQxDdB42AByPSl5kqRaQ0MVknM0GpEn1pRnO-6S61UZbWhp013wO_YBUaIRErPZlywrFyM-w0-8JmEaiin3QusdYyZpHypZiu7mgVkfP4o-djawdKIa7qxpYKZN8oBDk_wl3xgZphZzZOSqIeTjnoTK_IOYuVG-P2sdBAm9kirEAUdgElSAsV5GEcBlF-AeInNO87DhGXhntb5MRH5U-YvWJNXmjLZQ)
- **Mã nguồn HTML**: [Tải HTML từ Stitch](https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1ZDkyN2YxZWM2M2IwNTAzYzFmOGQzMTdmYTIyEgsSBxCX0_Pf1RoYAZIBIwoKcHJvamVjdF9pZBIVQhMxOTYyMTYxNTE0MzU3ODIzMzg0&filename=&opi=89354086)

---

#### 9. Quản lý Đặt phòng & Lưu trú (Booking & Check-in/Check-out Management)
- **Mã màn hình Stitch**: `4ad12320fb96483191a741069e4c745c`
- **Tương ứng MVC View**: `Views/AdminBookingView.php`
- **Kích thước**: 2560 x 5088 (Desktop)
- **Điểm nổi bật**:
  - Bảng dữ liệu quản lý toàn diện danh sách đặt phòng với bộ lọc trạng thái: *Chờ thanh toán, Đã thanh toán, Đã xác nhận, Đã Check-in, Đã Check-out, Đã hủy*.
  - Thao tác nhanh cho nhân viên lễ tân: Xác nhận đơn, Gán số phòng vật lý, Xử lý Check-in / Check-out, In biên lai thanh toán.
  - Theo dõi trạng thái đối soát cổng thanh toán VNPay và tiền mặt.
- **Xem trước**: [Ảnh chụp Screenshot](https://lh3.googleusercontent.com/aida/AEtjO1Vsp_gwBNAuJBXyXWG8UlqYGq1nzpWqG20BKA0YVRYiJE7YsLQ9LUa5HNXkEehMQRDJ9d8u6GOXgD6dswILsGKvJV8sB_StCfOX76DXocueBazaEMxVNFIS5oexhIvrrqzx2C-OqMybeFhruLNk24bjx2_zHnHddnXQlN1m3sTMe_n47xwM1u5j6NUSN9YcdsUmJZWaNR706VoaKSaGESw1vsolPYjaSWcw6GLLQEAelZ9LuT4WSHZbag)
- **Mã nguồn HTML**: [Tải HTML từ Stitch](https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1ZDkyN2VlZWRlYjYwNTAzYzkyZjhiMmMwMTk3EgsSBxCX0_Pf1RoYAZIBIwoKcHJvamVjdF9pZBIVQhMxOTYyMTYxNTE0MzU3ODIzMzg0&filename=&opi=89354086)

---

#### 10. Báo cáo Thống kê Doanh thu & Tài chính (Financial & Occupancy Analytics)
- **Mã màn hình Stitch**: `8fd77c6308b14110886537d3466d5224`
- **Tương ứng MVC View**: `Views/AdminReportView.php`
- **Kích thước**: 2560 x 5752 (Desktop)
- **Điểm nổi bật**:
  - Báo cáo phân tích doanh thu chi tiết theo ngày, tuần, tháng, quý và theo loại phòng.
  - Thống kê tỷ trọng thanh toán qua VNPay và tiền mặt tại quầy.
  - Phân tích hiệu suất buồng phòng (RevPAR - Revenue per Available Room, ADR - Average Daily Rate).
  - Tùy chọn xuất báo cáo Excel/PDF phục vụ công tác kế toán và quản lý.
- **Xem trước**: [Ảnh chụp Screenshot](https://lh3.googleusercontent.com/aida/AEtjO1UrFJxdPFXORODLnaepk1Wyvqp_4ZC18tny-KJopPuspd1zQHVNPgTdVgUEdIJSSwEDeKCGsCGTXAxDXWFgx40NB2R__1rqx15Ryv159Fb03pch_eReY6-6GRW3oCI9Ji7Ay9nsIA3kGHxKMETh3OvXgEvVqbcMNFI-suPvGfNJHqXhB0Nq_v2a5D821YcHSHGF5VU99reLRGae7dCMNiIxCtrhVDN7njcTBB8KflBaauv3ddcd_YQ5yIc)
- **Mã nguồn HTML**: [Tải HTML từ Stitch](https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1ZDkyN2UyNzQ2NmYwODlhZjcyNjIyMTdmZjQ5EgsSBxCX0_Pf1RoYAZIBIwoKcHJvamVjdF9pZBIVQhMxOTYyMTYxNTE0MzU3ODIzMzg0&filename=&opi=89354086)
