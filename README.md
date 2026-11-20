# 🏨 Hotel Manager (AuraStay PMS & Booking Engine)

[![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Architecture](https://img.shields.io/badge/Architecture-MVC%20Pure%20OOP-success)](https://vi.wikipedia.org/wiki/Model-view-controller)
[![Payment](https://img.shields.io/badge/Payment-VNPay%20Sandbox%202.1.0-blue)](https://sandbox.vnpayment.vn/)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

Hệ thống Quản lý Khách sạn & Đặt phòng Trực tuyến cao cấp (**Hotel Manager PMS**), được thiết kế và xây dựng theo mô hình kiến trúc **MVC (Model - View - Controller) thuần PHP hiện đại**. Hệ thống cung cấp giải pháp vận hành khách sạn toàn diện, từ trải nghiệm đặt phòng 3 mức giá cho khách hàng đến hệ thống quản trị lễ tân, sơ đồ buồng phòng thời gian thực và tích hợp cổng thanh toán trực tuyến **VNPay (HMAC-SHA512)**.

---

## 📌 Mục Lục
- [1. Tính Năng Nổi Bật](#-1-tính-năng-nổi-bật)
  - [Dành cho Khách hàng (Booking Engine)](#dành-cho-khách-hàng-booking-engine)
  - [Hệ thống Quản trị & Điều hành Khách sạn (Admin PMS)](#hệ-thống-quản-trị--điều-hành-khách-sạn-admin-pms)
- [2. Kiến Trúc & Công Nghệ](#-2-kiến-trúc--công-nghệ)
- [3. Cấu Trúc Thư Mục](#-3-cấu-trúc-thư-mục)
- [4. Hướng Dẫn Cài Đặt (Localhost)](#-4-hướng-dẫn-cài-đặt-localhost)
- [5. Hướng Dẫn Triển Khai VPS & Ngrok (Production/Cloud)](#-5-hướng-dẫn-triển-khai-vps--ngrok-productioncloud)
- [6. Cấu Hình Cổng Thanh Toán VNPay](#-6-cấu-hình-cổng-thanh-toán-vnpay)
- [7. Bản Quyền & Tác Giả](#-7-bản-quyền--tác-giả)

---

## 🌟 1. Tính Năng Nổi Bật

### Dành cho Khách hàng (Booking Engine)
* **Linh hoạt 3 hình thức lưu trú:**
  * ⏱️ **Thuê theo giờ:** Dành cho khách công tác nhanh, nghỉ ngơi ngắn hạn.
  * 🌙 **Thuê qua đêm:** Khung giờ nhận phòng từ 21:00 đến trả phòng 11:00 hôm sau.
  * ☀️ **Thuê cả ngày:** Khung giờ tiêu chuẩn quốc tế (Check-in 14:00 - Check-out 12:00).
* **Phân loại 2 hạng phòng chuẩn mực:**
  * **Hạng VIP:** Không gian sang trọng, hướng biển (Ocean View), diện tích rộng, bồn tắm nằm cao cấp.
  * **Hạng Standard:** Tiện nghi ấm cúng, tối ưu chi phí, hướng vườn hoặc nội thành.
* **Bộ lọc & Tìm kiếm thông minh:** Tìm phòng theo khoảng thời gian thực tế, số lượng khách, hạng phòng mong muốn.
* **Thanh toán trực tuyến VNPay:** Tích hợp trực tiếp cổng thanh toán điện tử VNPay Sandbox (hỗ trợ quét mã VNPAY-QR, thẻ ATM nội địa, thẻ quốc tế Visa/MasterCard/JCB).
* **Quản lý & Tra cứu đặt phòng:** Tra cứu thông tin vé phòng nhanh chóng qua mã đơn hàng duy nhất (`TXN_...`).
* **Đánh giá & Xếp hạng:** Cho phép khách hàng gửi phản hồi, xếp hạng sao (1 - 5 sao) và đóng góp ý kiến về chất lượng phục vụ.

### Hệ thống Quản trị & Điều hành Khách sạn (Admin PMS)
* **Dashboard Tổng quan:** Biểu đồ doanh thu trực quan, thống kê số lượng phòng trống, đơn đặt phòng mới và tỷ lệ lấp đầy phòng.
* **Sơ đồ Buồng phòng Thời gian thực (Housekeeping Room Matrix):**
  * Theo dõi tức thì trạng thái của từng phòng vật lý theo mã màu tiêu chuẩn:
    * 🟢 **Trống (Available):** Sẵn sàng đón khách mới.
    * 🔴 **Có khách đang lưu trú (Occupied):** Phòng đang được sử dụng.
    * 🟡 **Đang dọn dẹp (Cleaning):** Bộ phận buồng phòng đang xử lý vệ sinh.
    * ⚪ **Bảo trì kỹ thuật (Maintenance):** Phòng đang tạm dừng phục vụ để sửa chữa.
* **Quản lý Buồng phòng Vật lý (Room Management):**
  * Thêm phòng mới qua **Modal popup nổi** tối ưu không gian làm việc.
  * Tùy chỉnh độc lập 3 mức giá (theo giờ, qua đêm, cả ngày) cho từng phòng riêng biệt.
  * Chỉnh sửa thông tin phòng, tầng, sức chứa tối đa, hướng nhìn (view), loại giường, diện tích và thư viện ảnh.
* **Quản lý Đơn đặt phòng (Booking Management):**
  * Quản lý trạng thái đơn hàng (`Chờ thanh toán`, `Đã thanh toán`, `Đã nhận phòng`, `Đã hoàn tất`, `Đã hủy`).
  * Thực hiện thao tác Check-in / Check-out cho khách trực tiếp trên hệ thống PMS.
* **Kiểm duyệt Đánh giá (Review Moderation):** Duyệt hoặc ẩn các nhận xét của khách trước khi hiển thị ra trang chủ.
* **Tài khoản & Phân quyền (RBAC):** Quản lý tài khoản người dùng, phân tách quyền giữa Quản trị viên (`admin`) và Khách hàng (`customer`).
* **Cấu hình Khách sạn:** Tùy biến thông tin tên thương hiệu, hotline, địa chỉ, email và chính sách khách sạn.

---

## 🛠 2. Kiến Trúc & Công Nghệ

| Thành Phần | Công Nghệ Sử Dụng | Chi Tiết |
| :--- | :--- | :--- |
| **Backend** | PHP 8.0+ | Kiến trúc MVC thuần OOP, không dùng framework cồng kềnh, chuẩn PSR-4 Autoloading |
| **Database** | MySQL 8.0 / MariaDB 10.3+ | PDO Engine, Prepared Statements chống SQL Injection, ràng buộc Foreign Keys toàn vẹn |
| **Frontend** | Vanilla JS (ES6+), HTML5, CSS3 | Giao diện Responsive hiện đại, CSS Grid & Flexbox, Glassmorphism, Google Fonts (`Be Vietnam Pro`) |
| **Payment Gateway** | VNPay Sandbox API 2.1.0 | Xác thực chữ ký số HMAC-SHA512, tự động xử lý Return URL và IPN Webhook |
| **Server & Cloud** | Oracle Linux 8 / Nginx / Ngrok | Nginx 1.14+ (PHP-FPM), Systemd Service, Ngrok HTTPS Reverse Proxy |

---

## 📂 3. Cấu Trúc Thư Mục

```text
website hotel manager/
├── Controllers/              # Tầng điều khiển (Controllers xử lý nghiệp vụ)
│   ├── AdminBooking.php      # Quản trị đơn đặt phòng PMS
│   ├── AdminHotel.php        # Cấu hình thông tin khách sạn
│   ├── AdminHousekeeping.php # Sơ đồ buồng phòng thời gian thực
│   ├── AdminReport.php       # Báo cáo thống kê & doanh thu
│   ├── AdminReview.php       # Kiểm duyệt đánh giá của khách
│   ├── AdminRoom.php         # Quản lý danh mục & giá phòng vật lý
│   ├── AdminUser.php         # Quản lý tài khoản & phân quyền
│   ├── Auth.php              # Đăng ký, đăng nhập, phân quyền session
│   ├── Booking.php           # Luồng đặt phòng của khách hàng
│   ├── Home.php              # Trang chủ khách sạn
│   ├── Payment.php           # Điều hướng thanh toán VNPay (URL, Return, IPN)
│   └── Room.php              # Hiển thị danh sách & chi tiết phòng
├── Model/                    # Tầng dữ liệu (Database Models qua PDO)
│   ├── BookingModel.php
│   ├── HotelModel.php
│   ├── ReviewModel.php
│   ├── RoomModel.php
│   ├── RoomTypeModel.php
│   └── UserModel.php
├── Views/                    # Tầng giao diện hiển thị (Views)
│   ├── Layout/               # Header, Footer, Topbar, Sidebar dùng chung
│   ├── AdminRoomView.php     # Giao diện quản lý phòng & modal nổi
│   ├── AdminHousekeepingView.php # Giao diện sơ đồ buồng phòng Matrix
│   ├── BookingView.php       # Giao diện chọn hình thức thuê & đặt phòng
│   ├── HomeView.php          # Giao diện trang chủ khách sạn
│   ├── PaymentResultView.php # Màn hình thông báo kết quả thanh toán
│   └── ...
├── Core/                     # Bộ khung lõi hệ thống (System Core)
│   ├── App.php               # Bộ định tuyến URL MVC (Routing & Dispatching)
│   ├── Config.php            # Cấu hình CSDL, Base URL, VNPay Merchant Key
│   ├── Controller.php        # Base Controller cha
│   ├── Database.php          # Quản lý kết nối PDO Singleton
│   ├── Helper.php            # Tiện ích định dạng tiền VNĐ, ngày tháng, trạng thái
│   ├── Session.php           # Quản lý phiên làm việc & Flash Notifications
│   └── VNPay.php             # Xử lý sinh URL thanh toán & xác thực chữ ký HMAC-SHA512
├── Public/                   # Tài nguyên tĩnh công khai (CSS, JS, Ảnh, Fonts)
│   ├── css/                  # admin.css, client.css
│   ├── js/                   # main.js, booking.js
│   └── uploads/              # Thư mục lưu ảnh phòng tải lên
├── hotel_manager.sql         # File lược đồ CSDL & dữ liệu mẫu khởi tạo
├── index.php                 # Điểm khởi chạy duy nhất (Single Entry Point)
└── .htaccess                 # Cấu hình Rewrite URL Apache
```

---

## 💻 4. Hướng Dẫn Cài Đặt (Localhost)

### Bước 1: Yêu cầu môi trường
* Đã cài đặt **XAMPP / WampServer / Laragon** với PHP >= 8.0 và MySQL / MariaDB.
* Bật các tiện ích mở rộng trong `php.ini`: `pdo_mysql`, `openssl`, `curl`, `mbstring`.

### Bước 2: Clone mã nguồn
```bash
git clone https://github.com/NePreby/Hotel-Manager.git "hotel_manager"
cd hotel_manager
```
*(Hoặc copy thư mục vào `C:/xampp/htdocs/hotel_manager`)*

### Bước 3: Khởi tạo Cơ sở Dữ liệu
1. Mở trình quản lý phpMyAdmin (`http://localhost/phpmyadmin`).
2. Tạo mới một cơ sở dữ liệu có tên: `hotel_manager` (Bảng mã: `utf8mb4_unicode_ci`).
3. Import file `hotel_manager.sql` vào cơ sở dữ liệu vừa tạo.

### Bước 4: Cấu hình hệ thống
Mở file `Core/Config.php` và điều chỉnh thông số kết nối Database:
```php
public const DB_HOST = '127.0.0.1';
public const DB_NAME = 'hotel_manager';
public const DB_USER = 'root';
public const DB_PASS = '';
```

### Bước 5: Khởi chạy ứng dụng
Truy cập qua trình duyệt:
* **Giao diện Khách hàng:** `http://localhost/hotel_manager/`
* **Giao diện Quản trị PMS:** `http://localhost/hotel_manager/adminRoom`
* **Tài khoản đăng nhập mặc định:**
  * **Email:** `admin@hotelmanager.com`
  * **Mật khẩu:** `123456`

---

## ☁️ 5. Hướng Dẫn Triển Khai VPS & Ngrok (Production/Cloud)

Dự án đã được kiểm thử và cấu hình tối ưu để triển khai trên môi trường Linux (Oracle Linux 8 / Ubuntu) sử dụng **Nginx + PHP-FPM** kết hợp **Ngrok Systemd Service**.

### 1. Cấu hình VirtualHost Nginx
Tạo file cấu hình tại `/etc/nginx/conf.d/hotel.conf`:
```nginx
server {
    listen 8080;
    server_name _;
    root /var/www/hotel_manager;
    index index.php index.html;

    client_max_body_size 20M;

    location / {
        try_files $uri $uri/ /index.php?url=$uri&$args;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php-fpm/www.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_param HTTP_X_FORWARDED_PROTO $http_x_forwarded_proto;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

### 2. Thiết lập chạy ngầm Ngrok 24/7 (Systemd)
Tạo file dịch vụ `/etc/systemd/system/ngrok.service`:
```ini
[Unit]
Description=Ngrok Tunnel Service for Hotel Manager
After=network.target

[Service]
ExecStart=/usr/local/bin/ngrok http 8080 --log=stdout
Restart=always
RestartSec=10
User=root

[Install]
WantedBy=multi-user.target
```
Kích hoạt service:
```bash
sudo systemctl daemon-reload
sudo systemctl enable --now ngrok.service
```

---

## 💳 6. Cấu Hình Cổng Thanh Toán VNPay

Hệ thống tích hợp cổng thanh toán thử nghiệm **VNPay Sandbox 2.1.0**.

### Cấu hình trong `Core/Config.php`:
```php
public const VNP_TMN_CODE = 'OFJCAJU7'; // Mã Terminal ID được cấp
public const VNP_HASH_SECRET = 'UZTIHFIJBCMDUUVKTKBLXAYUIMLOWQRC'; // Chuỗi bí mật tạo mã băm SHA-512
public const VNP_URL = 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html';
```

### Thông tin Thẻ Test Thử Nghiệm Sandbox:
Để thanh toán thử nghiệm trên cổng VNPay Sandbox, chọn phương thức thanh toán **Ngân hàng NCB** và điền thông tin:

| Thông Tin Thẻ | Giá Trị Thử Nghiệm |
| :--- | :--- |
| **Ngân hàng** | NCB (Ngân hàng Quốc Dân) |
| **Số thẻ** | `9704198526191432198` |
| **Tên chủ thẻ** | `NGUYEN VAN A` |
| **Ngày phát hành** | `07/15` |
| **Mật khẩu OTP** | `123456` |

---

## 📄 7. Bản Quyền & Tác Giả

* **Phát triển bởi:** [NePreby](https://github.com/NePreby)
* **Được bảo hộ bởi:** Giấy phép mã nguồn mở [MIT License](LICENSE).
* Mọi đóng góp và báo cáo lỗi (Issues / Pull Requests) đều được chào đón!
