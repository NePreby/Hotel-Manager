# BẢN KẾ HOẠCH TRIỂN KHAI CHI TIẾT
## HỆ THỐNG QUẢN LÝ & ĐẶT PHÒNG KHÁCH SẠN (HOTEL MANAGEMENT SYSTEM)

- **Ngôn ngữ & Nền tảng**: PHP 8.x thuần (OOP) + MySQL (PDO) + Máy chủ Apache XAMPP
- **Kiến trúc**: Mô hình MVC (Model - View - Controller)
- **Thanh toán**: Cổng thanh toán VNPay Sandbox (chuẩn HMAC-SHA512)
- **Giao diện**: HTML5, Vanilla CSS3 (phong cách sang trọng, tối giản, hạn chế icon thừa), Vanilla JavaScript
- **Tài liệu**: Tích hợp sẵn file `docs/CODE_STRUCTURE.md` giải thích chi tiết từng file mã nguồn và chức năng

---

### MỤC LỤC
1. [Phân tích & Đáp ứng yêu cầu](#1-phân-tích--đáp-ứng-yêu-cầu)
2. [Thiết kế Cơ sở Dữ liệu (MySQL Schema)](#2-thiết-kế-cơ-sở-dữ-liệu-mysql-schema)
3. [Cấu trúc Thư mục Hệ thống MVC](#3-cấu-trúc-thư-mục-hệ-thống-mvc)
4. [Quy trình Tích hợp Cổng thanh toán VNPay](#4-quy-trình-tích-hợp-cổng-thanh-toán-vnpay)
5. [Định hướng Thiết kế Giao diện (UI/UX)](#5-định-hướng-thiết-kế-giao-diện-uiux)
6. [Lộ trình Triển khai Chi tiết theo từng Giai đoạn](#6-lộ-trình-triển-khai-chi-tiết-theo-từng-giai-đoạn)
7. [Kế hoạch Tài liệu hóa Mã nguồn (CODE_STRUCTURE.md)](#7-kế-hoạch-tài-liệu-hóa-mã-nguồn-code_structuremd)

---

### 1. PHÂN TÍCH & ĐÁP ỨNG YÊU CẦU

Dựa trên 2 tài liệu gốc [yeu-cau.md](file:///c:/xampp/htdocs/website%20hotel%20manager/yeu-cau.md) và [file_mau.md](file:///c:/xampp/htdocs/website%20hotel%20manager/file_mau.md):

#### A. Phân hệ Khách hàng (User / Guest / Customer)
- **Tài khoản**: Đăng ký, đăng nhập, đổi mật khẩu, cập nhật hồ sơ cá nhân.
- **Tìm kiếm & Bộ lọc nâng cao**:
  - Tìm theo địa điểm / vị trí.
  - Lọc theo mức giá (từ thấp đến cao hoặc khoảng giá min - max).
  - Lọc theo loại phòng (Standard, Superior, Deluxe, Suite, Family...).
  - Lọc theo tiện nghi (Wifi, bể bơi, bao ăn sáng, bãi đỗ xe...).
- **Chi tiết & Kiểm tra phòng trống**:
  - Xem thông tin chi tiết loại phòng, hình ảnh, diện tích, sức chứa (người lớn / trẻ em).
  - Chọn ngày nhận phòng (Check-in) và ngày trả phòng (Check-out).
  - Hệ thống kiểm tra tình trạng phòng theo thời gian thực (tránh trùng lịch đặt phòng / overbooking).
- **Quy trình Đặt phòng & Thanh toán**:
  - Nhập thông tin khách đặt, yêu cầu đặc biệt.
  - Chọn phương thức: **Thanh toán trực tuyến VNPay** hoặc **Thanh toán tại quầy**.
  - Xử lý mã hóa chữ ký số và xác nhận kết quả thanh toán.
- **Sau đặt phòng**:
  - Tra cứu lịch sử đặt phòng cá nhân.
  - Hủy phòng (nếu còn trong thời hạn chính sách).
  - Đánh giá chất lượng và gửi nhận xét (sao và bình luận) sau khi đã lưu trú.

#### B. Phân hệ Quản trị (Admin Dashboard)
- **Phân quyền người dùng (RBAC)**:
  - Phân chia vai trò: `admin` (quản trị viên tối cao), `staff` (nhân viên/lễ tân xử lý đơn), `customer` (khách hàng).
- **Quản lý Khách hàng**: Danh sách khách, khóa/mở tài khoản, xem lịch sử đặt phòng của từng khách.
- **Quản lý Khách sạn & Chi nhánh**: Cập nhật thông tin địa chỉ, hình ảnh đại diện, liên hệ.
- **Quản lý Loại phòng & Tiện nghi**: Tạo mới, sửa, xóa loại phòng, quản lý tiện nghi và album ảnh.
- **Quản lý Phòng vật lý**: Quản lý từng phòng cụ thể (số phòng, tầng, trạng thái: *Trống / Đang có khách / Đang dọn dẹp hoặc bảo trì*).
- **Quản lý Giá & Tình trạng phòng**: Cập nhật giá theo từng thời điểm.
- **Quản lý Đặt phòng & Hủy phòng**:
  - Xem danh sách đặt phòng toàn hệ thống.
  - Cập nhật trạng thái: *Chờ thanh toán, Đã thanh toán, Đã xác nhận, Đã nhận phòng (Check-in), Đã trả phòng (Check-out), Đã hủy*.
  - Tiếp nhận và xử lý yêu cầu hủy phòng.
- **Quản lý Đánh giá**: Kiểm duyệt, hiển thị hoặc ẩn các phản hồi từ khách hàng.
- **Thống kê & Báo cáo**:
  - Thống kê doanh thu theo ngày, tháng, năm.
  - Thống kê doanh thu theo phương thức thanh toán.
  - Tính toán tỷ lệ sử dụng/lấp đầy phòng (*Occupancy Rate*).

---

### 2. THIẾT KẾ CƠ SỞ DỮ LIỆU (MYSQL SCHEMA)

Hệ thống sử dụng cơ sở dữ liệu MySQL (Engine InnoDB, UTF8mb4):

1. **`users`**: Quản lý tài khoản
   - `id` (INT PK AI), `full_name` (VARCHAR), `email` (VARCHAR UNIQUE), `phone` (VARCHAR), `password_hash` (VARCHAR), `role` (ENUM: 'admin', 'staff', 'customer'), `status` (ENUM: 'active', 'locked'), `created_at`, `updated_at`.
2. **`hotels`**: Thông tin khách sạn
   - `id` (INT PK AI), `name` (VARCHAR), `address` (VARCHAR), `city` (VARCHAR), `phone` (VARCHAR), `email` (VARCHAR), `description` (TEXT), `thumbnail` (VARCHAR), `created_at`.
3. **`room_types`**: Danh mục loại phòng
   - `id` (INT PK AI), `hotel_id` (INT FK), `name` (VARCHAR), `description` (TEXT), `base_price` (DECIMAL 12,2), `capacity_adults` (INT), `capacity_children` (INT), `bed_type` (VARCHAR), `size_m2` (INT), `created_at`.
4. **`rooms`**: Phòng vật lý thực tế
   - `id` (INT PK AI), `room_type_id` (INT FK), `room_number` (VARCHAR), `floor` (INT), `status` (ENUM: 'available', 'occupied', 'maintenance'), `created_at`.
5. **`amenities`**: Danh mục tiện nghi
   - `id` (INT PK AI), `name` (VARCHAR), `code` (VARCHAR UNIQUE).
6. **`room_type_amenities`**: Bảng trung gian liên kết tiện nghi và loại phòng
   - `room_type_id` (INT FK), `amenity_id` (INT FK) - PK composite.
7. **`room_images`**: Album ảnh loại phòng
   - `id` (INT PK AI), `room_type_id` (INT FK), `image_url` (VARCHAR), `is_primary` (TINYINT).
8. **`bookings`**: Đơn đặt phòng
   - `id` (INT PK AI), `booking_code` (VARCHAR UNIQUE), `user_id` (INT FK NULLABLE cho khách vãng lai), `customer_name` (VARCHAR), `customer_email` (VARCHAR), `customer_phone` (VARCHAR), `total_amount` (DECIMAL 12,2), `payment_status` (ENUM: 'unpaid', 'paid', 'refunded'), `booking_status` (ENUM: 'pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'), `special_requests` (TEXT), `created_at`, `updated_at`.
9. **`booking_details`**: Chi tiết ngày đặt và phòng được gán
   - `id` (INT PK AI), `booking_id` (INT FK), `room_type_id` (INT FK), `room_id` (INT FK NULLABLE), `check_in` (DATE), `check_out` (DATE), `price_per_night` (DECIMAL 12,2), `nights` (INT), `subtotal` (DECIMAL 12,2).
10. **`payments`**: Nhật ký thanh toán
    - `id` (INT PK AI), `booking_id` (INT FK), `payment_method` (ENUM: 'vnpay', 'cash'), `transaction_id` (VARCHAR), `vnp_response_code` (VARCHAR), `amount` (DECIMAL 12,2), `status` (ENUM: 'success', 'failed', 'pending'), `created_at`.
11. **`reviews`**: Đánh giá của khách hàng
    - `id` (INT PK AI), `booking_id` (INT FK), `user_id` (INT FK), `room_type_id` (INT FK), `rating` (TINYINT 1-5), `comment` (TEXT), `status` (ENUM: 'approved', 'hidden'), `created_at`.

---

### 3. CẤU TRÚC THƯ MỤC HỆ THỐNG MVC

```
website hotel manager/
│
├── Core/
│   ├── App.php                         # Bộ định tuyến Router (xử lý Controller, Action, Params từ URL)
│   ├── Controller.php                  # Base Controller (nạp view, model, getBaseUrl, checkAuth, checkAdmin)
│   ├── DB.php                          # Lớp kết nối PDO Singleton, quản lý cấu hình kết nối CSDL MySQL
│   ├── Helper.php                      # Các hàm tiện ích: format tiền VNĐ, ngày tháng, sanitize XSS
│   └── VNPay.php                       # Thư viện xử lý URL thanh toán, tạo hash SHA512 và xác thực IPN
│
├── Controllers/
│   ├── Home.php                        # Trang chủ: banner sang trọng, thanh tìm kiếm nhanh, phòng nổi bật
│   ├── Auth.php                        # Xác thực: Đăng nhập, đăng ký, đăng xuất, đổi mật khẩu
│   ├── Room.php                        # Danh sách phòng, bộ lọc (giá, loại, tiện nghi), chi tiết phòng
│   ├── Booking.php                     # Đặt phòng: chọn ngày, kiểm tra phòng trống, tạo đơn hàng
│   ├── Payment.php                     # Xử lý thanh toán VNPay (tạo URL, Return URL, IPN Webhook)
│   ├── Profile.php                     # Hồ sơ cá nhân, lịch sử đặt phòng & hủy phòng của khách
│   ├── Review.php                      # Gửi nhận xét và xếp hạng sao sau kỳ nghỉ
│   ├── Dashboard.php                   # Bảng điều khiển Quản trị: thống kê doanh thu, tỷ lệ lấp đầy phòng
│   ├── AdminRoom.php                   # Quản lý khách sạn, loại phòng, số phòng, giá và tình trạng phòng
│   ├── AdminBooking.php                # Quản lý toàn bộ đơn đặt phòng, duyệt đơn, check-in, check-out
│   ├── AdminUser.php                   # Quản lý danh sách khách hàng và nhân viên, phân quyền
│   ├── AdminReview.php                 # Kiểm duyệt hoặc ẩn các đánh giá của khách hàng
│   └── AdminReport.php                 # Báo cáo thống kê chi tiết theo ngày/tháng/năm
│
├── Model/
│   ├── UserModel.php                   # Tương tác bảng users (đăng nhập, đăng ký, băm mật khẩu bcrypt)
│   ├── HotelModel.php                  # Tương tác bảng hotels (thông tin khách sạn, chi nhánh)
│   ├── RoomTypeModel.php               # Tương tác bảng room_types (loại phòng, giá cơ bản, sức chứa)
│   ├── RoomModel.php                   # Tương tác bảng rooms (phòng vật lý, thuật toán kiểm tra phòng trống)
│   ├── AmenityModel.php                # Tương tác bảng amenities & tiện nghi phòng
│   ├── BookingModel.php                # Tương tác bảng bookings & booking_details, quản lý trạng thái
│   ├── PaymentModel.php                # Tương tác bảng payments, lưu vết giao dịch VNPay
│   └── ReviewModel.php                 # Tương tác bảng reviews (lấy đánh giá, tính điểm trung bình)
│
├── Views/
│   ├── Layout/
│   │   ├── ClientHeader.php            # Header và Navbar sang trọng dành cho khách hàng
│   │   ├── ClientFooter.php            # Footer và thông tin liên hệ dành cho khách hàng
│   │   ├── Sidebar.php                 # Thanh điều hướng bên trái trang quản trị Admin
│   │   └── Topbar.php                  # Thanh tiêu đề, thông báo & hồ sơ quản trị Admin
│   ├── HomeView.php                    # Giao diện trang chủ và tìm kiếm
│   ├── LoginView.php                   # Giao diện đăng nhập tài khoản
│   ├── RegisterView.php                # Giao diện đăng ký tài khoản khách hàng
│   ├── RoomListView.php                # Giao diện danh sách phòng & bộ lọc đa tiêu chí
│   ├── RoomDetailView.php              # Giao diện chi tiết phòng, album ảnh và form chọn ngày
│   ├── BookingView.php                 # Giao diện xác nhận đặt phòng & chọn phương thức VNPay
│   ├── PaymentResultView.php           # Giao diện kết quả thanh toán thành công / thất bại
│   ├── HistoryView.php                 # Giao diện lịch sử đặt phòng & hủy đơn của khách
│   ├── DashboardView.php               # Giao diện tổng quan thống kê và biểu đồ Admin
│   ├── AdminRoomView.php               # Giao diện quản lý phòng & giá
│   ├── AdminBookingView.php            # Giao diện quản lý đặt phòng, xử lý check-in/out
│   ├── AdminUserView.php               # Giao diện quản lý tài khoản & phân quyền
│   ├── AdminReviewView.php             # Giao diện duyệt đánh giá
│   └── AdminReportView.php             # Giao diện báo cáo doanh thu & tỷ lệ sử dụng phòng
│
├── Public/
│   ├── css/
│   │   ├── client.css                  # CSS giao diện khách (tinh tế, sang trọng, tối giản, ít icon)
│   │   └── admin.css                   # CSS bảng quản trị (kế thừa phong cách Dashboard của Lab9)
│   ├── js/
│   │   ├── client.js                   # Xử lý chọn ngày, tính tổng tiền, validate form
│   │   └── admin.js                    # Biểu đồ doanh thu và thao tác bảng quản trị
│   ├── images/                         # Thư viện ảnh phòng khách sạn và logo
│   └── uploads/                        # Thư mục lưu ảnh tải lên từ form quản trị
│
├── database/
│   ├── schema.sql                      # File SQL tạo 11 bảng CSDL chuẩn InnoDB
│   └── seed_data.sql                   # File SQL nạp dữ liệu mẫu ban đầu (admin, phòng, tiện nghi)
│
├── docs/
│   └── CODE_STRUCTURE.md               # Tài liệu .md giải thích chi tiết từng file mã nguồn & hàm
│
├── .htaccess                           # Rewrite URL thân thiện trỏ về index.php?url=$1
├── index.php                           # Entry Point khởi tạo Session, nạp Core và chạy $app = new App()
├── file_mau.md
└── yeu-cau.md
```

---

### 4. QUY TRÌNH TÍCH HỢP CỔNG THANH TOÁN VNPAY

1. **Khởi tạo thanh toán (`vnpay_create_payment`)**:
   - Khi khách chọn thanh toán VNPay trên màn hình xác nhận đặt phòng, Controller tạo bản ghi `bookings` với trạng thái `pending` và `unpaid`.
   - Thu thập các tham số: `vnp_Version`, `vnp_TmnCode`, `vnp_Amount` (nhân 100), `vnp_CurrCode='VND'`, `vnp_TxnRef`, `vnp_OrderInfo`, `vnp_ReturnUrl`, `vnp_IpAddr`, `vnp_CreateDate`.
   - Sắp xếp mảng tham số theo thứ tự alphabet, tạo chuỗi hash data và sinh mã băm `vnp_SecureHash` bằng thuật toán HMAC-SHA512 với `vnp_HashSecret`.
   - Chuyển hướng trình duyệt khách hàng sang URL thanh toán của VNPay Sandbox.
2. **Xử lý khi khách quay lại website (`Return URL`)**:
   - Nhận các tham số phản hồi qua GET.
   - Kiểm tra tính toàn vẹn chữ ký `vnp_SecureHash`.
   - Nếu chữ ký hợp lệ và `vnp_ResponseCode == '00'`, thông báo giao dịch thành công và hiển thị hóa đơn đặt phòng.
3. **Xử lý thông báo tức thời máy chủ (`IPN URL - Webhook`)**:
   - Tiếp nhận request ngầm từ máy chủ VNPay.
   - Xác thực chữ ký và kiểm tra số tiền khớp với đơn đặt hàng trong cơ sở dữ liệu.
   - Cập nhật trạng thái `bookings` sang `confirmed`, `payment_status` sang `paid` và lưu vết vào bảng `payments`.
   - Trả lời mã JSON chuẩn `{ "RspCode": "00", "Message": "Confirm Success" }` cho VNPay.

---

### 5. ĐỊNH HƯỚNG THIẾT KẾ GIAO DIỆN (UI/UX)
*Tuân thủ tiêu chí: "Giao diện thiết kế đẹp, không sử dụng ai quá mức, hạn chế sử dụng icon"*

- **Màu sắc chủ đạo**:
  - Tông màu khách sạn sang trọng (Boutique & Luxury): Nền trắng kem `#FBFBFB`, điểm nhấn vàng đồng `#B89758`, xanh sẫm quý phái `#1A2A3A`, chữ than chì `#2B2B2B`.
- **Typography & Trình bày**:
  - Dùng kiểu chữ serif thanh lịch cho tiêu đề và sans-serif dễ đọc cho văn bản chi tiết.
  - Hạn chế tối đa icon vụn vặt; sử dụng nhãn chữ (Labels), đường kẻ mảnh, typography rõ nét và khoảng trắng hợp lý để phân cấp thông tin trực quan.
- **Bố cục**:
  - Banner hình ảnh khách sạn chất lượng cao, khung tìm kiếm nhanh đặt ngay tầm mắt.
  - Thẻ phòng rộng rãi, đầy đủ thông tin: diện tích, loại giường, sức chứa, giá/đêm và nút "Xem chi tiết / Đặt ngay".
  - Hoàn toàn responsive trên máy tính bảng và điện thoại di động.

---

### 6. LỘ TRÌNH TRIỂN KHAI CHI TIẾT THEO TỪNG GIAI ĐOẠN

| Giai đoạn | Nội dung công việc | Kết quả bàn giao |
| :--- | :--- | :--- |
| **Giai đoạn 1** | **Khởi tạo Kiến trúc & Cơ sở dữ liệu**<br>- Viết file `database/schema.sql` và `seed_data.sql`.<br>- Thiết lập cấu trúc thư mục MVC chuẩn.<br>- Viết Core: `App.php`, `Controller.php`, `Database.php`, `Session.php`, `Helper.php`.<br>- Cấu hình rewrite URL qua `.htaccess`. | CSDL import thành công trên phpMyAdmin, khung MVC chạy ổn định với routing `/`. |
| **Giai đoạn 2** | **Xác thực & Phân quyền (Auth & RBAC)**<br>- Xây dựng Model `User.php` (băm mật khẩu `password_hash`).<br>- Xây dựng `AuthController.php` (Đăng ký, Đăng nhập, Đăng xuất).<br>- Xây dựng `Middleware.php` chặn route theo vai trò `admin`, `staff`, `customer`.<br>- Giao diện trang Đăng nhập & Đăng ký sang trọng. | Đăng ký/đăng nhập hoạt động tốt, phân quyền ngăn chặn truy cập trái phép. |
| **Giai đoạn 3** | **Phân hệ Tìm kiếm & Chi tiết Phòng**<br>- Xây dựng Model `RoomType.php`, `Room.php`, `Amenity.php`.<br>- Xây dựng `HomeController.php` và giao diện trang chủ.<br>- Xây dựng `RoomController.php` xử lý bộ lọc (giá, loại phòng, tiện nghi) và kiểm tra phòng trống theo ngày nhận/trả.<br>- Giao diện trang chi tiết phòng đầy đủ thông tin. | Khách tìm kiếm, lọc phòng và xem phòng trống theo thời gian thực chính xác. |
| **Giai đoạn 4** | **Quy trình Đặt phòng & Tích hợp VNPay**<br>- Xây dựng Model `Booking.php`, `BookingDetail.php`, `Payment.php`.<br>- Xây dựng `BookingController.php`: kiểm tra khóa phòng, lưu đơn.<br>- Xây dựng `PaymentController.php`: tạo URL thanh toán VNPay Sandbox, xử lý Return URL và IPN webhook.<br>- Màn hình thông báo kết quả thanh toán. | Đặt phòng và thanh toán VNPay Sandbox thành công, tự động cập nhật trạng thái đơn. |
| **Giai đoạn 5** | **Bảng điều khiển Quản trị (Admin Dashboard)**<br>- Giao diện Layout Admin tinh tế, trực quan.<br>- Quản lý phòng và tình trạng phòng vật lý (`AdminRoomController`).<br>- Quản lý danh sách đặt phòng, thực hiện Check-in / Check-out / Hủy đơn (`AdminBookingController`).<br>- Quản lý tài khoản người dùng (`AdminUserController`).<br>- Báo cáo thống kê: Doanh thu theo thời gian, tỷ lệ lấp đầy phòng (`Occupancy Rate`) (`AdminReportController`). | Quản trị viên quản lý toàn bộ nghiệp vụ khách sạn một cách trực quan, dễ dàng. |
| **Giai đoạn 6** | **Đánh giá, Lịch sử Đơn & Tài liệu hóa**<br>- Quản lý đơn cá nhân và gửi đánh giá phản hồi (`ProfileController`, `ReviewController`).<br>- Quản trị duyệt đánh giá (`AdminReviewController`).<br>- Biên soạn toàn diện tài liệu [docs/CODE_STRUCTURE.md](file:///c:/xampp/htdocs/website%20hotel%20manager/docs/CODE_STRUCTURE.md) giải thích cặn kẽ từng file code và chức năng. | Hệ thống hoàn thiện 100% tính năng kèm tài liệu chi tiết theo đúng yêu cầu đề bài. |
| **Giai đoạn 7** | **Kiểm thử Toàn diện & Tối ưu Bảo mật**<br>- Kiểm tra lỗ hổng SQL Injection (Prepared Statements), XSS, CSRF.<br>- Kiểm tra kiểm soát tranh chấp đặt phòng (tránh overbooking).<br>- Kiểm tra Responsive và trải nghiệm người dùng trên các thiết bị. | Hệ thống hoạt động trơn tru, bảo mật và sẵn sàng đưa vào vận hành. |

---

### 7. KẾ HOẠCH TÀI LIỆU HÓA MÃ NGUỒN (CODE_STRUCTURE.MD)

Tài liệu [docs/CODE_STRUCTURE.md](file:///c:/xampp/htdocs/website%20hotel%20manager/docs/CODE_STRUCTURE.md) sẽ được viết chi tiết theo cấu trúc:
1. **Tổng quan kiến trúc**: Sơ đồ luồng xử lý Request từ `public/index.php` qua Router -> Controller -> Model -> View.
2. **Chi tiết từng thư mục**:
   - `app/config/`: Giải thích vai trò của từng file cấu hình và các hằng số.
   - `app/core/`: Giải thích chi tiết hoạt động của lớp Router, Base Controller, PDO Wrapper, Session Manager.
   - `app/models/`: Danh sách các hàm trong từng Model (tham số nhận vào, kết quả trả về, truy vấn SQL tương ứng).
   - `app/controllers/`: Danh sách các Action trong từng Controller và luồng xử lý nghiệp vụ.
   - `app/views/`: Danh sách các template hiển thị và cách truyền dữ liệu từ Controller vào View.
3. **Hướng dẫn cài đặt & vận hành**:
   - Các bước import database trên XAMPP.
   - Cấu hình thông số Virtual Host hoặc Base URL.
   - Cấu hình thông số VNPay Sandbox để thử nghiệm thanh toán.
