# BẢN GIẢI THÍCH CHI TIẾT CẤU TRÚC MÃ NGUỒN VÀ CHỨC NĂNG (CODE STRUCTURE & DOCUMENTATION)
> **Dự án**: Hệ Thống Quản Lý & Đặt Phòng Khách Sạn (AuraStay Hotels & Resorts)  
> **Ngôn ngữ**: PHP 8.x thuần (Hướng đối tượng - OOP)  
> **Kiến trúc**: Mô hình MVC (Model - View - Controller)  
> **Cơ sở dữ liệu**: MySQL 5.7+ / 8.0+ (PDO, UTF8mb4, InnoDB)  
> **Cổng thanh toán**: VNPay Sandbox (Chuẩn ký số HMAC-SHA512)

---

## 1. TỔNG QUAN KIẾN TRÚC MVC VÀ LUỒNG DỮ LIỆU (REQUEST LIFECYCLE)

Toàn bộ các truy vấn từ trình duyệt của người dùng được định tuyến theo luồng thống nhất:
```mermaid
flowchart TD
    User([Khách hàng / Quản trị viên]) -->|Truy cập URL| Htaccess[.htaccess]
    Htaccess -->|Rewrite URL| Index[index.php - Entry Point]
    Index -->|Autoload & Init| App[Core/App.php - Router]
    App -->|Phân tích URL: controller/action/params| Controller[Controllers/...]
    Controller -->|Truy vấn & xử lý nghiệp vụ| Model[Model/...]
    Model -->|PDO Prepared Statements| MySQL[(Cơ sở dữ liệu MySQL)]
    MySQL -->|Trả về kết quả| Model
    Model -->|Dữ liệu Entity| Controller
    Controller -->|Nạp dữ liệu| View[Views/...]
    View -->|Render HTML/CSS/JS| User
```

---

## 2. CHI TIẾT THƯ MỤC CỐT LÕI (CORE/)

### 2.1. [Core/Config.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Core/Config.php)
- **Chức năng**: Lưu trữ toàn bộ các hằng số cấu hình hệ thống, kết nối cơ sở dữ liệu và cổng thanh toán VNPay.
- **Hằng số & Hàm chính**:
  - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_CHARSET`: Thông số kết nối MySQL (`hotel_manager`).
  - `getBaseUrl()`: Tự động phát hiện đường dẫn gốc của website (hỗ trợ cả môi trường XAMPP cục bộ và hosting thực tế).
  - `VNP_TMN_CODE`, `VNP_HASH_SECRET`, `VNP_URL`: Thông số kết nối môi trường Sandbox của VNPay.
  - `getVnpReturnUrl()`: URL điều hướng sau khi khách thanh toán thành công tại VNPay (`payment/vnpay_return`).

### 2.2. [Core/DB.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Core/DB.php)
- **Chức năng**: Lớp tương tác CSDL áp dụng mẫu thiết kế **Singleton** kết hợp thư viện PDO, ngăn ngừa kết nối lặp và phòng chống tấn công SQL Injection.
- **Hàm chính**:
  - `getConnection()`: Khởi tạo và tái sử dụng đối tượng PDO duy nhất.
  - `fetchAll($sql, $params)`: Thực thi câu lệnh `SELECT` và trả về danh sách nhiều dòng dưới dạng mảng kết hợp.
  - `fetchOne($sql, $params)`: Thực thi `SELECT` và trả về duy nhất 1 dòng bản ghi.
  - `execute($sql, $params)`: Thực thi các câu lệnh `INSERT`, `UPDATE`, `DELETE` và trả về số dòng bị ảnh hưởng.
  - `lastInsertId()`: Lấy ID tự tăng vừa được chèn vào bảng.
  - `beginTransaction()`, `commit()`, `rollBack()`: Quản lý giao dịch dữ liệu đảm bảo tính toàn vẹn (ACID).

### 2.3. [Core/Session.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Core/Session.php)
- **Chức năng**: Quản lý phiên làm việc của người dùng, cơ chế thông báo tạm thời (Flash messages) và phân quyền vai trò (RBAC).
- **Hàm chính**:
  - `start()`, `set($key, $val)`, `get($key)`, `remove($key)`: Thao tác an toàn với `$_SESSION`.
  - `setFlash($type, $msg)`, `getFlash($type)`: Thiết lập và tiêu hủy thông báo thành công/lỗi sau khi hiển thị 1 lần.
  - `loginUser($user)`: Lưu định danh người dùng đăng nhập (đã loại bỏ mã băm mật khẩu khỏi session).
  - `user()`, `isLoggedIn()`: Kiểm tra trạng thái đăng nhập.
  - `isAdmin()`, `isStaffOrAdmin()`: Kiểm tra quyền quản trị tối cao (`admin`) hoặc nhân viên (`staff`).

### 2.4. [Core/Helper.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Core/Helper.php)
- **Chức năng**: Tập hợp các hàm tiện ích tái sử dụng toàn hệ thống.
- **Hàm chính**:
  - `formatVND($amount)`: Định dạng tiền tệ Việt Nam (ví dụ: `1.500.000 ₫`).
  - `formatDate($datetime, $format)`: Định dạng ngày tháng thân thiện (mặc định `d/m/Y`).
  - `calculateNights($checkIn, $checkOut)`: Tính toán số đêm lưu trú giữa 2 ngày nhận và trả phòng.
  - `sanitize($data)`: Làm sạch ký tự đặc biệt phòng chống tấn công Cross-Site Scripting (XSS).
  - `generateBookingCode()`: Tạo mã đặt phòng độc nhất ngẫu nhiên (ví dụ: `AURA-89231`).
  - `generateCsrfToken()`, `verifyCsrfToken($token)`, `csrfField()`: Sinh và xác thực thẻ CSRF bảo vệ biểu mẫu POST.
  - `redirect($path)`: Chuyển hướng trình duyệt.

### 2.5. [Core/VNPay.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Core/VNPay.php)
- **Chức năng**: Thư viện chuẩn hóa giao thức kết nối cổng thanh toán điện tử VNPay Sandbox.
- **Hàm chính**:
  - `createPaymentUrl($bookingCode, $amount, $orderInfo, $bankCode)`: Sắp xếp tham số theo alphabet, tạo chuỗi băm và mã hóa chữ ký số HMAC-SHA512.
  - `validateSignature($getData)`: Kiểm tra tính hợp lệ và toàn vẹn của gói tin phản hồi từ máy chủ VNPay.
  - `getResponseMessage($responseCode)`: Dịch mã phản hồi (Response Code) của VNPay sang thông điệp tiếng Việt thân thiện.

### 2.6. [Core/Controller.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Core/Controller.php)
- **Chức năng**: Lớp Controller cơ sở (Base Controller) cung cấp các phương thức nền tảng cho toàn bộ các Controller khác kế thừa.
- **Hàm chính**:
  - `model($modelName)`: Tự động khởi tạo đối tượng Model tương ứng.
  - `view($viewName, $data)`: Giải nén mảng tham số và nạp template hiển thị giao diện.
  - `json($data, $statusCode)`: Xuất phản hồi chuẩn định dạng JSON phục vụ AJAX/API.
  - `requireAuth()`: Ngăn chặn và chuyển hướng người dùng chưa đăng nhập.
  - `requireAdmin()`, `requireStaffOrAdmin()`: Chặn các truy cập trái thẩm quyền vào trang quản trị.

### 2.7. [Core/App.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Core/App.php)
- **Chức năng**: Bộ định tuyến Router của hệ thống. Tách phân tích URL từ `index.php?url=controller/action/params` để gọi đúng Controller, Action và truyền mảng tham số.

---

## 3. CHI TIẾT THƯ MỤC MÔ HÌNH DỮ LIỆU (MODEL/)

### 3.1. [Model/UserModel.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Model/UserModel.php)
- **Chức năng**: Tương tác với bảng `users` (Đăng ký, Đăng nhập, Băm mật khẩu Bcrypt an toàn, Quản trị viên).
- **Hàm chính**:
  - `findByEmail($email)`: Tìm kiếm tài khoản theo email.
  - `findById($id)`: Lấy thông tin hồ sơ theo ID.
  - `register($name, $email, $phone, $password, $role)`: Tạo tài khoản mới với mật khẩu mã hóa `password_hash`.
  - `verifyPassword($password, $hash)`: Xác thực mật khẩu thông qua `password_verify`.
  - `getAllUsers($role)`: Lấy danh sách tài khoản phục vụ phân quyền quản trị.
  - `updateStatus($userId, $status)`: Khóa hoặc mở khóa tài khoản người dùng (`active` / `locked`).
  - `updateProfile($userId, $name, $phone)`: Cập nhật thông tin cá nhân khách hàng.

### 3.2. [Model/HotelModel.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Model/HotelModel.php)
- **Chức năng**: Tương tác bảng `hotels`. Quản lý thông tin chi nhánh, địa chỉ, hotline và ảnh bìa các khu nghỉ dưỡng.
- **Hàm chính**: `getAll()`, `getById($id)`, `update($id, $data)`.

### 3.3. [Model/RoomTypeModel.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Model/RoomTypeModel.php)
- **Chức năng**: Quản lý danh mục loại phòng (`room_types`), giá theo đêm, sức chứa người lớn/trẻ em, kích thước buồng phòng.
- **Hàm chính**:
  - `getAllWithFilter($filters)`: Lọc đa tiêu chí theo địa điểm, giá tối đa, khách sạn, số lượng khách lưu trú.
  - `getById($id)`: Lấy chi tiết loại phòng kèm thông tin chi nhánh khách sạn.
  - `getImages($roomTypeId)`: Lấy album hình ảnh buồng phòng.
  - `getAmenities($roomTypeId)`: Lấy danh mục tiện ích được gán cho loại phòng.
  - `create($data)`, `update($id, $data)`: Quản lý thêm/sửa loại phòng từ trang quản trị.

### 3.4. [Model/RoomModel.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Model/RoomModel.php)
- **Chức năng**: Quản lý từng phòng vật lý cụ thể (`rooms`) và thuật toán cốt lõi kiểm tra phòng trống thời gian thực.
- **Hàm chính**:
  - `getAllWithDetails()`: Lấy danh sách toàn bộ phòng vật lý phục vụ sơ đồ buồng phòng.
  - `countAvailableRooms($roomTypeId, $checkIn, $checkOut)`: **Thuật toán chống Overbooking** — Đếm số phòng vật lý khả dụng trừ đi số phòng đã được đặt trùng khoảng thời gian lưu trú `(bd.check_in < :checkOut AND bd.check_out > :checkIn)`.
  - `findAvailableRoomToAssign(...)`: Tự động tìm số phòng trống phù hợp để gán cho đơn đặt phòng mới.
  - `updateStatus($roomId, $status)`: Cập nhật tình trạng buồng phòng (`available`, `occupied`, `cleaning`, `maintenance`).
  - `create($data)`: Thêm buồng phòng mới vào hệ thống.

### 3.5. [Model/AmenityModel.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Model/AmenityModel.php)
- **Chức năng**: Quản lý danh mục tiện nghi (`amenities`) và liên kết nhiều-nhiều với loại phòng qua bảng trung gian `room_type_amenities`.
- **Hàm chính**: `getAll()`, `syncRoomAmenities($roomTypeId, $amenityIds)`.

### 3.6. [Model/BookingModel.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Model/BookingModel.php)
- **Chức năng**: Quản lý toàn diện quy trình đơn đặt phòng (`bookings` & `booking_details`), lưu vết lịch trình và xử lý hủy phòng.
- **Hàm chính**:
  - `createBooking($booking, $detail)`: Tạo đơn hàng trong **Database Transaction**, tự động gán phòng trống khả dụng.
  - `getByCode($code)`: Tra cứu đơn hàng theo mã đơn (ví dụ: `AURA-89231`).
  - `getByUserId($userId)`: Lấy danh sách lịch sử đặt phòng của một khách hàng cụ thể.
  - `getAllForAdmin($status)`: Lấy toàn bộ đơn hàng lọc theo trạng thái phục vụ bộ phận lễ tân và quản lý.
  - `updateBookingStatus($id, $status)`, `updatePaymentStatus($id, $status)`: Cập nhật trạng thái đơn và thanh toán.
  - `cancelBooking($id, $userId)`: Xử lý yêu cầu hủy phòng từ khách hàng hoặc quản trị viên.
  - `getDashboardStats()`: Tính toán các chỉ số kinh doanh then chốt (Tổng doanh thu, tỷ lệ lấp đầy phòng - Occupancy Rate, số phòng đang có khách).

### 3.7. [Model/PaymentModel.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Model/PaymentModel.php)
- **Chức năng**: Lưu vết nhật ký thanh toán (`payments`), mã giao dịch đối soát từ ngân hàng và thống kê doanh thu.
- **Hàm chính**:
  - `logPayment($data)`: Ghi nhận nhật ký thanh toán kèm mã phản hồi VNPay và mã giao dịch ngân hàng.
  - `getRecentPayments($limit)`: Lấy nhật ký giao dịch gần đây phục vụ đối soát kế toán.
  - `getMonthlyRevenue()`: Thống kê doanh thu thực tế theo 12 tháng trong năm hiện tại.

### 3.8. [Model/ReviewModel.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Model/ReviewModel.php)
- **Chức năng**: Quản lý đánh giá số sao (1-5 sao) và nhận xét của khách sau lưu trú (`reviews`).
- **Hàm chính**:
  - `getApprovedByRoomType($roomTypeId)`: Lấy các đánh giá đã duyệt để hiển thị công khai trên website.
  - `createReview($data)`: Khách hàng gửi đánh giá trải nghiệm buồng phòng và dịch vụ quản gia.
  - `getAllForAdmin()`: Quản trị viên xem danh sách toàn bộ phản hồi từ khách.
  - `updateStatus($id, $status)`: Kiểm duyệt hiển thị hoặc ẩn đánh giá (`approved` / `hidden`).

---

## 4. CHI TIẾT THƯ MỤC ĐIỀU KHIỂN (CONTROLLERS/)

| Tên File Controller | URL Truy Cập | Chức Năng Chính |
| :--- | :--- | :--- |
| [Controllers/Home.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/Home.php) | `/` hoặc `/home` | Hiển thị trang chủ, banner tìm kiếm nhanh và danh mục phòng nổi bật. |
| [Controllers/Auth.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/Auth.php) | `/auth/login`, `/auth/register`, `/auth/logout` | Xử lý đăng nhập, đăng ký tài khoản hội viên, xác thực mật khẩu và đăng xuất. |
| [Controllers/Room.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/Room.php) | `/room`, `/room/detail/{id}`, `/room/check` | Danh sách phòng kèm bộ lọc đa tiêu chí, chi tiết buồng phòng và API kiểm tra phòng trống. |
| [Controllers/Booking.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/Booking.php) | `/booking`, `/booking/store` | Màn hình xác nhận đặt phòng, kiểm tra chống overbooking và chuyển tiếp thanh toán. |
| [Controllers/Payment.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/Payment.php) | `/payment/create/{code}`, `/payment/vnpay_return`, `/payment/result` | Xử lý tạo URL thanh toán VNPay Sandbox, xác thực chữ ký số HMAC-SHA512 khi khách quay lại. |
| [Controllers/Profile.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/Profile.php) | `/profile`, `/profile/cancel/{id}`, `/profile/update` | Quản lý thông tin hội viên, tra cứu lịch sử đặt phòng và gửi yêu cầu hủy đơn. |
| [Controllers/Review.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/Review.php) | `/review/submit` | Tiếp nhận đánh giá số sao và bình luận của khách sau kỳ nghỉ. |
| [Controllers/Dashboard.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/Dashboard.php) | `/dashboard` | Bảng điều khiển quản trị tổng quan, thống kê doanh thu, tỷ lệ phòng và hoạt động. |
| [Controllers/AdminRoom.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/AdminRoom.php) | `/adminRoom`, `/adminRoom/update_status`, `/adminRoom/store` | Quản lý sơ đồ buồng phòng vật lý theo tầng, chuyển đổi trạng thái và thêm phòng mới. |
| [Controllers/AdminBooking.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/AdminBooking.php) | `/adminBooking`, `/adminBooking/update_status`, `/adminBooking/assign_room` | Quản lý đơn hàng, xử lý thủ tục Check-in, Check-out, gán phòng vật lý và duyệt hủy. |
| [Controllers/AdminUser.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/AdminUser.php) | `/adminUser`, `/adminUser/toggle_status` | Quản lý danh sách người dùng, phân quyền nhân viên/khách và khóa tài khoản vi phạm. |
| [Controllers/AdminReview.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/AdminReview.php) | `/adminReview`, `/adminReview/toggle_status` | Kiểm duyệt hiển thị hoặc ẩn các đánh giá của khách hàng. |
| [Controllers/AdminReport.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Controllers/AdminReport.php) | `/adminReport` | Báo cáo tài chính chi tiết theo từng tháng và nhật ký đối soát thanh toán. |

---

## 5. CHI TIẾT THƯ MỤC GIAO DIỆN (VIEWS/)

### 5.1. Thành phần Dùng Chung (Layout/)
- [Views/Layout/ClientHeader.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/Layout/ClientHeader.php): Header sang trọng với Logo AuraStay mạ vàng, menu điều hướng và thanh người dùng.
- [Views/Layout/ClientFooter.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/Layout/ClientFooter.php): Chân trang khách sạn 5 sao với thông tin liên hệ, bản quyền và chính sách bảo mật.
- [Views/Layout/Sidebar.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/Layout/Sidebar.php): Thanh điều hướng màu Obsidian Navy dành riêng cho trang quản trị.
- [Views/Layout/Topbar.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/Layout/Topbar.php): Thanh tiêu đề trang và thông tin nhân viên/quản trị viên đăng nhập.

### 5.2. Màn hình Khách Hàng (Client Views)
- [Views/HomeView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/HomeView.php): Trang chủ mang phong cách nghỉ dưỡng thượng lưu, thanh tìm kiếm nhanh đa chức năng.
- [Views/RoomListView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/RoomListView.php): Danh sách phòng kèm bộ lọc đa tiêu chí bên trái (giá, loại phòng, sức chứa, địa điểm).
- [Views/RoomDetailView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/RoomDetailView.php): Chi tiết buồng phòng, album ảnh, tiện nghi và thanh đặt phòng cố định (Sticky Booking Dock).
- [Views/BookingView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/BookingView.php): Biểu mẫu nhập thông tin khách và lựa chọn cổng thanh toán trực tuyến VNPay.
- [Views/PaymentResultView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/PaymentResultView.php): Biên lai thông báo kết quả thanh toán thành công hoặc thất bại.
- [Views/LoginView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/LoginView.php) & [Views/RegisterView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/RegisterView.php): Giao diện đăng nhập / đăng ký dạng Split-Screen đối xứng chuẩn thượng lưu.
- [Views/HistoryView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/HistoryView.php): Thẻ hồ sơ thành viên AuraClub, danh sách chuyến đi và modal đánh giá sau lưu trú.

### 5.3. Màn hình Quản Trị Viên (Admin Views)
- [Views/DashboardView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/DashboardView.php): Thẻ KPI thống kê doanh thu, tỷ lệ phòng và hoạt động gần đây.
- [Views/AdminRoomView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/AdminRoomView.php): Sơ đồ buồng phòng phân màu theo trạng thái (Trống, Đang có khách, Dọn dẹp, Bảo trì).
- [Views/AdminBookingView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/AdminBookingView.php): Quản lý danh sách đặt phòng và nút nghiệp vụ Check-in, Check-out, gán phòng.
- [Views/AdminUserView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/AdminUserView.php): Quản trị danh sách người dùng và khóa/mở khóa tài khoản.
- [Views/AdminReviewView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/AdminReviewView.php): Danh sách kiểm duyệt đánh giá của khách hàng.
- [Views/AdminReportView.php](file:///c:/xampp/htdocs/website%20hotel%20manager/Views/AdminReportView.php): Báo cáo doanh thu theo tháng và nhật ký đối soát tài chính.

---

## 6. TÀI NGUYÊN TĨNH (PUBLIC/)
- [Public/css/client.css](file:///c:/xampp/htdocs/website%20hotel%20manager/Public/css/client.css): Bộ Design System hoàn chỉnh của AuraStay (Obsidian Navy `#0F172A`, Champagne Gold `#C5A059`, font serif *Playfair Display* & sans *Plus Jakarta Sans*).
- [Public/css/admin.css](file:///c:/xampp/htdocs/website%20hotel%20manager/Public/css/admin.css): Giao diện quản trị hiện đại, bố cục sidebar cố định và thẻ KPI trực quan.
- [Public/js/client.js](file:///c:/xampp/htdocs/website%20hotel%20manager/Public/js/client.js): Xử lý tính toán giá tiền tự động khi chọn ngày nhận/trả và chuyển đổi tab.
- [Public/js/admin.js](file:///c:/xampp/htdocs/website%20hotel%20manager/Public/js/admin.js): Hỗ trợ các tương tác xác nhận thao tác quan trọng trên bảng quản trị.

---

## 7. CƠ SỞ DỮ LIỆU (DATABASE/)
- [database/schema.sql](file:///c:/xampp/htdocs/website%20hotel%20manager/database/schema.sql): Script tạo 11 bảng CSDL chuẩn InnoDB (`users`, `hotels`, `room_types`, `rooms`, `amenities`, `room_type_amenities`, `room_images`, `bookings`, `booking_details`, `payments`, `reviews`).
- [database/seed_data.sql](file:///c:/xampp/htdocs/website%20hotel%20manager/database/seed_data.sql): Dữ liệu mẫu toàn diện gồm:
  - Tài khoản Admin: `admin@aurastay.com` / Mật khẩu: `admin123`
  - Tài khoản Lễ tân: `staff@aurastay.com` / Mật khẩu: `admin123`
  - Tài khoản Khách hàng: `khachhang@gmail.com` / Mật khẩu: `admin123`
  - **Mạng lưới 20 Khách sạn & Khu nghỉ dưỡng thượng lưu toàn quốc** (Hà Nội, TP.HCM, Đà Nẵng, Phú Quốc, Sa Pa, Nha Trang, Hội An, Hạ Long, Đà Lạt, Ninh Bình, Huế, Quy Nhơn, Côn Đảo, Mũi Né, Vũng Tàu, Phú Yên, Mai Châu, Cát Bà, Cần Thơ, Đắk Lắk).
  - 25 hạng buồng phòng & biệt thự cao cấp, 29 phòng vật lý thực tế, 27+ hình ảnh chất lượng cao chuẩn tạp chí kiến trúc nghỉ dưỡng, tiện nghi, đơn đặt và đánh giá mẫu.
- [database/add_20_hotels.sql](file:///c:/xampp/htdocs/website%20hotel%20manager/database/add_20_hotels.sql): File script SQL độc lập dùng để nạp bổ sung trực tiếp 17 khách sạn, hạng phòng và album ảnh mới mà không ảnh hưởng tới dữ liệu khách hàng hoặc đơn hàng hiện có trên hệ thống.

---

## 8. HƯỚNG DẪN CÀI ĐẶT & VẬN HÀNH TRÊN XAMPP

1. **Khởi động XAMPP**: Mở **XAMPP Control Panel**, nhấn **Start** cho cả **Apache** và **MySQL**.
2. **Nhập Cơ sở Dữ liệu**:
   - Truy cập trình duyệt: `http://localhost/phpmyadmin`
   - Tạo cơ sở dữ liệu mới mang tên: `hotel_manager` (Bảng mã: `utf8mb4_unicode_ci`).
   - Chọn tab **Import (Nhập)** &rarr; Chọn file [database/schema.sql](file:///c:/xampp/htdocs/website%20hotel%20manager/database/schema.sql) &rarr; Nhấn **Execute (Thực hiện)**.
   - Tiếp tục chọn tab **Import** &rarr; Chọn file [database/seed_data.sql](file:///c:/xampp/htdocs/website%20hotel%20manager/database/seed_data.sql) &rarr; Nhấn **Execute**.
3. **Trải nghiệm Hệ thống**:
   - Giao diện Khách hàng: `http://localhost/website%20hotel%20manager/`
   - Giao diện Đăng nhập Quản trị: `http://localhost/website%20hotel%20manager/auth/login` (Tài khoản: `admin@aurastay.com` / Mật khẩu: `admin123`).
