# Sơ đồ Mermaid — Dự án Hotel Manager (AuraStay, PHP MVC + MySQL)

> Nguồn dữ liệu thật: Controllers/Models/Core/Views trong `C:\hotel-manager` và 11 bảng
> trong DB `hotel_manager` (đối chiếu ngày 24/11/2026). Các enum, khóa ngoại và tên
> bảng/cột trong sơ đồ ERD lấy đúng từ schema thật.
> Cách dùng: dán từng khối ```mermaid vào https://mermaid.live (xuất PNG/SVG)
> rồi chèn vào file tài liệu, hoặc mở trực tiếp trên GitHub/GitLab (tự render).

---

## 2.3. Sơ đồ Use Case

### 2.3.1. Sơ đồ Use Case tổng quát

```mermaid
flowchart LR
    subgraph HT["HỆ THỐNG HOTEL MANAGER"]
        direction LR
        UC1["Tìm kiếm / lọc phòng"]
        UC2["Xem chi tiết phòng"]
        UC3["Đăng ký / Đăng nhập"]
        UC4["Đặt phòng"]
        UC5["Xác minh CCCD"]
        UC6["Thanh toán VNPay"]
        UC7["Đánh giá sau lưu trú"]
        UC8["Quản lý đơn & Check-in/out"]
        UC9["Duyệt hồ sơ CCCD"]
        UC10["Quản lý phòng & giá"]
        UC11["Cấu hình khách sạn"]
        UC12["Báo cáo doanh thu"]
        UC13["Kiểm duyệt đánh giá"]
    end
    Guest(["Khách vãng lai"]) --> UC1
    Guest --> UC2
    Guest --> UC3
    Cust(["Khách hàng"]) --> UC4
    Cust --> UC5
    Cust --> UC6
    Cust --> UC7
    Cust -.->|"kế thừa"| Guest
    Staff(["Lễ tân (Staff)"]) --> UC8
    Staff --> UC9
    Staff --> UC10
    Admin(["Quản trị viên (Admin)"]) --> UC11
    Admin --> UC12
    Admin --> UC13
    UC4 -.->|"include"| UC5
    UC4 -.->|"include"| UC6
    UC4 -.->|"extend"| UC7
```

> Ghi chú: Khách vãng lai chỉ xem/tìm phòng; khách hàng cần xác minh CCCD
> trước khi đặt phòng.

### 2.3.2. Use Case — Khách hàng đặt phòng (chi tiết)

```mermaid
flowchart LR
    subgraph HT["HỆ THỐNG HOTEL MANAGER — Đặt phòng"]
        UC1["Tìm kiếm / lọc phòng"]
        UC2["Xem chi tiết phòng"]
        UC3["Chọn loại đặt: theo giờ / qua đêm / theo ngày"]
        UC4["Nhập thông tin liên hệ"]
        UC5["Xác minh CCCD"]
        UC6["Thanh toán VNPay"]
        UC7["Thanh toán tiền mặt"]
        UC8["Xem lịch sử đặt phòng"]
        UC9["Đánh giá sau lưu trú"]
    end
    Cust(["Khách hàng"]) --> UC1
    Cust --> UC2
    Cust --> UC3
    Cust --> UC4
    Cust --> UC8
    Cust --> UC9
    UC3 --> UC5
    UC5 --> UC6
    UC5 --> UC7
    UC6 -.->|"thanh toán online"| UC8
    UC9 -.->|"chỉ sau khi Check-out"| UC8
```

### 2.3.3. Use Case — Lễ tân (Staff)

```mermaid
flowchart LR
    subgraph HT["HỆ THỐNG HOTEL MANAGER — Lễ tân"]
        UC1["Xem danh sách đơn đặt phòng"]
        UC2["Xác nhận đơn (Pending → Confirmed)"]
        UC3["Check-in (Confirmed → Checked-in)"]
        UC4["Check-out (Checked-in → Checked-out)"]
        UC5["Hủy đơn đặt phòng"]
        UC6["Duyệt hồ sơ CCCD"]
        UC7["Quản lý phòng & giá"]
        UC8["Cập nhật trạng thái phòng"]
    end
    Staff(["Lễ tân (Staff)"]) --> UC1
    Staff --> UC2
    Staff --> UC3
    Staff --> UC4
    Staff --> UC5
    Staff --> UC6
    Staff --> UC7
    Staff --> UC8
    UC3 -.->|"đổi trạng thái phòng"| UC8
    UC4 -.->|"đổi trạng thái phòng"| UC8
```

### 2.3.4. Use Case — Quản trị viên (Admin)

```mermaid
flowchart LR
    subgraph HT["HỆ THỐNG HOTEL MANAGER — Quản trị"]
        UC1["Quản lý tài khoản & phân quyền"]
        UC2["Quản lý phòng & loại phòng"]
        UC3["Quản lý khách sạn & tiện nghi"]
        UC4["Quản lý đơn đặt phòng"]
        UC5["Quản lý thanh toán"]
        UC6["Kiểm duyệt đánh giá"]
        UC7["Báo cáo doanh thu"]
        UC8["Cấu hình khách sạn"]
    end
    Admin(["Quản trị viên (Admin)"]) --> UC1
    Admin --> UC2
    Admin --> UC3
    Admin --> UC4
    Admin --> UC5
    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
    UC6 -.->|"Ẩn / Duyệt"| UC6
```

---

## 2.4. Sơ đồ thực thể — quan hệ (ERD)

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : "đặt"
    USERS ||--o{ REVIEWS : "viết"
    HOTELS ||--o{ ROOM_TYPES : "có"
    ROOM_TYPES ||--o{ ROOMS : "gồm"
    ROOM_TYPES ||--o{ ROOM_IMAGES : "có ảnh"
    ROOM_TYPES ||--o{ BOOKING_DETAILS : "được đặt"
    ROOM_TYPES ||--o{ REVIEWS : "được đánh giá"
    ROOM_TYPES }o--o{ AMENITIES : "có"
    ROOMS ||--o{ BOOKING_DETAILS : "được đặt"
    ROOMS ||--o{ REVIEWS : "được đánh giá"
    BOOKINGS ||--o{ BOOKING_DETAILS : "gồm"
    BOOKINGS ||--o{ PAYMENTS : "thanh toán"
    BOOKINGS ||--o{ REVIEWS : "phát sinh"

    USERS {
        int id PK
        string full_name
        string email
        string phone
        string password_hash
        string role "admin, staff, customer"
        string status "active, locked"
        string avatar
        string membership_tier
        int points
        datetime created_at
    }
    HOTELS {
        int id PK
        string name
        string address
        string city
        string phone
        string email
        text description
        string thumbnail
        int star_rating
        string status "active, inactive"
    }
    ROOM_TYPES {
        int id PK
        int hotel_id FK
        string name
        text description
        decimal base_price
        int capacity_adults
        int capacity_children
        string bed_type
        int size_m2
        string view_direction
        string status "active, inactive"
    }
    ROOMS {
        int id PK
        int room_type_id FK
        string name
        string room_code "VD STD-101"
        string room_number "VD P.101"
        int floor
        int max_guests
        decimal price_per_hour
        decimal price_overnight
        decimal price_per_day
        string image_url
        string bed_type
        int size_m2
        string view_direction
        string status "available, occupied, cleaning, maintenance"
        string notes "tối đa 255 ký tự"
    }
    ROOM_IMAGES {
        int id PK
        int room_type_id FK
        string image_url
        int is_primary
        string caption
    }
    AMENITIES {
        int id PK
        string name
        string code
        string category
    }
    ROOM_TYPE_AMENITIES {
        int room_type_id PK_FK
        int amenity_id PK_FK
    }
    BOOKINGS {
        int id PK
        string booking_code
        int user_id FK
        string customer_name
        string customer_email
        string customer_phone
        decimal total_amount
        string payment_status "unpaid, paid, refunded"
        string booking_status "pending, confirmed, checked_in, checked_out, cancelled"
        text special_requests
        string payment_method "vnpay, cash"
        string booking_type "hourly, overnight, daily"
        int rental_hours
        string check_in_time
        string check_out_time
        datetime created_at
    }
    BOOKING_DETAILS {
        int id PK
        int booking_id FK
        int room_type_id FK
        int room_id FK
        date check_in
        date check_out
        datetime check_in_datetime
        datetime check_out_datetime
        decimal price_per_night
        int nights
        string booking_type
        int rental_hours
        decimal subtotal
    }
    PAYMENTS {
        int id PK
        int booking_id FK
        string payment_method "vnpay, cash"
        string transaction_id
        string vnp_txn_ref
        string vnp_response_code
        string vnp_bank_code
        string vnp_card_type
        decimal amount
        string status "success, failed, pending"
        text raw_response
        string vnp_pay_date
    }
    REVIEWS {
        int id PK
        int booking_id FK
        int user_id FK
        int room_type_id FK
        int room_id FK
        int rating
        string title
        text comment
        string status "approved, hidden"
    }
```

---

## 2.5. Sơ đồ lớp (Class Diagram — kiến trúc MVC)

### 2.5.1. Sơ đồ lớp tổng quát

```mermaid
classDiagram
    class App {
        +route()
        +dispatch()
    }
    class Controller {
        +view()
        +redirect()
        +json()
    }
    class DB {
        +query()
        +fetch()
        +fetchAll()
        +lastInsertId()
    }
    class Session {
        +set()
        +get()
        +destroy()
    }
    class VNPay {
        +createPaymentUrl()
        +validateSignature()
    }
    class AuthController {
        +login()
        +register()
        +logout()
    }
    class HomeController {
        +index()
        +roomList()
        +roomDetail()
    }
    class BookingController {
        +create()
        +store()
        +history()
    }
    class PaymentController {
        +createVnpayUrl()
        +vnpayReturn()
        +vnpayIpn()
    }
    class AdminRoomController {
        +index()
        +store()
        +update()
        +delete()
    }
    class AdminBookingController {
        +index()
        +confirm()
        +checkIn()
        +checkOut()
        +cancel()
    }
    class AdminUserController {
        +index()
        +updateRole()
        +lockUnlock()
    }
    class AdminReportController {
        +revenue()
    }
    class AdminReviewController {
        +index()
        +approve()
        +hide()
    }
    App --> Controller
    App --> DB
    Controller <|-- AuthController
    Controller <|-- HomeController
    Controller <|-- BookingController
    Controller <|-- PaymentController
    Controller <|-- AdminRoomController
    Controller <|-- AdminBookingController
    Controller <|-- AdminUserController
    Controller <|-- AdminReportController
    Controller <|-- AdminReviewController
    PaymentController --> VNPay
    Controller --> Session
    Controller --> DB
```

### 2.5.2. Sơ đồ lớp Model (ánh xạ 1-1 với bảng CSDL)

```mermaid
classDiagram
    class UserModel {
        +int id
        +string full_name
        +string email
        +string role
        +string status
        +findByEmail()
        +create()
        +updateRole()
    }
    class RoomModel {
        +int id
        +string room_code
        +string room_number
        +int floor
        +int max_guests
        +decimal price_per_hour
        +decimal price_overnight
        +decimal price_per_day
        +string status
        +search()
        +create()
        +update()
        +delete()
    }
    class RoomTypeModel {
        +int id
        +int hotel_id
        +string name
        +decimal base_price
        +all()
        +find()
    }
    class BookingModel {
        +int id
        +string booking_code
        +int user_id
        +decimal total_amount
        +string payment_status
        +string booking_status
        +create()
        +addDetail()
        +updateStatus()
    }
    class PaymentModel {
        +int id
        +int booking_id
        +string vnp_txn_ref
        +decimal amount
        +string status
        +create()
        +markPaid()
    }
    class ReviewModel {
        +int id
        +int booking_id
        +int user_id
        +int rating
        +string status
        +create()
        +approve()
        +hide()
    }
    class HotelModel {
        +int id
        +string name
        +string address
        +int star_rating
        +find()
        +update()
    }
    class AmenityModel {
        +int id
        +string name
        +string code
        +all()
    }
    UserModel "1" --> "0..*" BookingModel
    UserModel "1" --> "0..*" ReviewModel
    RoomTypeModel "1" --> "0..*" RoomModel
    RoomModel "1" --> "0..*" BookingModel
    BookingModel "1" --> "0..*" PaymentModel
    BookingModel "1" --> "0..*" ReviewModel
    HotelModel "1" --> "0..*" RoomTypeModel
    RoomTypeModel "0..*" --> "0..*" AmenityModel
```

---

## 2.6. Sơ đồ tuần tự (Sequence Diagram)

### 2.6.1. Đăng nhập và phân quyền

```mermaid
sequenceDiagram
    actor KH as Khách hàng
    participant UI as LoginView
    participant Auth as AuthController
    participant UM as UserModel
    participant DB as MySQL
    participant SS as Session
    KH->>UI: Nhập email và mật khẩu, bấm Đăng nhập
    UI->>Auth: POST auth/login
    Auth->>UM: findByEmail(email)
    UM->>DB: SELECT users WHERE email
    DB-->>UM: Trả về user
    UM-->>Auth: user
    Auth->>Auth: Kiểm tra password_hash và status
    alt Đăng nhập thành công
        Auth->>SS: Lưu user_id và role
        Auth-->>KH: Chuyển hướng theo role (admin, staff, customer)
    else Sai mật khẩu hoặc tài khoản bị khóa
        Auth-->>KH: Báo lỗi, ở lại trang đăng nhập
    end
```

### 2.6.2. Tìm kiếm và xem chi tiết phòng

```mermaid
sequenceDiagram
    actor Guest as Khách vãng lai
    participant UI as RoomListView
    participant Home as HomeController
    participant RM as RoomModel
    participant DB as MySQL
    Guest->>UI: Chọn hạng phòng, tầng, nhập từ khóa
    UI->>Home: GET roomList (room_type, floor, keyword)
    Home->>RM: search(room_type, floor, keyword)
    RM->>DB: SELECT rooms JOIN room_types WHERE status
    DB-->>RM: Danh sách phòng
    RM-->>Home: Danh sách phòng
    Home-->>Guest: Hiển thị danh sách (20 phòng)
    Guest->>UI: Bấm xem chi tiết một phòng
    UI->>Home: GET roomDetail(id)
    Home->>RM: find(id)
    RM->>DB: SELECT room, room_images, amenities
    DB-->>RM: Chi tiết phòng
    RM-->>Home: Chi tiết phòng
    Home-->>Guest: Hiển thị giá 3 mức, ảnh, tiện nghi
```

### 2.6.3. Đặt phòng (theo giờ / qua đêm / theo ngày)

```mermaid
sequenceDiagram
    actor KH as Khách hàng
    participant UI as BookingView
    participant BK as BookingController
    participant BM as BookingModel
    participant RM as RoomModel
    participant DB as MySQL
    KH->>UI: Chọn phòng, loại đặt, ngày giờ, bấm Đặt phòng
    UI->>BK: POST booking/store
    BK->>RM: Kiểm tra phòng còn trống
    RM->>DB: SELECT rooms WHERE id và status
    DB-->>RM: available
    RM-->>BK: Phòng trống
    BK->>BK: Tính tiền (giờ, qua đêm, ngày)
    BK->>BM: create(booking)
    BM->>DB: INSERT bookings (pending, unpaid)
    DB-->>BM: booking_id
    BM->>DB: INSERT booking_details (room, giá, số đêm, giờ thuê)
    DB-->>BM: OK
    BK-->>KH: Tạo đơn thành công, chuyển sang thanh toán
```

### 2.6.4. Thanh toán VNPay (Return + IPN)

```mermaid
sequenceDiagram
    actor KH as Khách hàng
    participant PM as PaymentController
    participant VN as VNPay (Core)
    participant GW as Cổng VNPay
    participant PM2 as PaymentModel
    participant DB as MySQL
    KH->>PM: Chọn thanh toán VNPay
    PM->>VN: createPaymentUrl(amount, booking_code)
    VN-->>PM: URL thanh toán (kèm chữ ký, ExpireDate 15 phút)
    PM-->>KH: Chuyển hướng sang cổng VNPay
    KH->>GW: Nhập thẻ và xác nhận thanh toán
    GW-->>PM: Trả về vnpay_return (vnp_ResponseCode, vnp_TxnRef)
    PM->>VN: validateSignature (chỉ tính tham số vnp_)
    alt Chữ ký đúng và ResponseCode bằng 00
        PM->>PM2: markPaid (payments.status success)
        PM2->>DB: UPDATE payments, bookings (paid, confirmed)
        PM-->>KH: Hiển thị Đặt phòng thành công
    else Chữ ký sai hoặc thanh toán thất bại
        PM->>PM2: Ghi payments.status failed
        PM-->>KH: Hiển thị Thanh toán thất bại
    end
    GW->>PM: IPN gọi ngầm vnpay_ipn (chống trùng lặp)
    PM->>VN: validateSignature và kiểm tra số tiền
    PM->>PM2: Cập nhật trạng thái nếu chưa cập nhật
```

### 2.6.5. Lễ tân Check-in / Check-out

```mermaid
sequenceDiagram
    actor LT as Lễ tân (Staff)
    participant UI as AdminBookingView
    participant AB as AdminBookingController
    participant BM as BookingModel
    participant RM as RoomModel
    participant DB as MySQL
    LT->>UI: Mở danh sách đơn đặt phòng
    UI->>AB: GET adminBooking
    AB->>BM: Lấy đơn theo trạng thái
    BM->>DB: SELECT bookings JOIN booking_details
    DB-->>BM: Danh sách đơn
    BM-->>AB: Danh sách đơn
    AB-->>LT: Hiển thị đơn (pending, confirmed...)
    LT->>UI: Bấm Check-in trên đơn đã xác nhận
    UI->>AB: POST checkIn(booking_id)
    AB->>BM: updateStatus (confirmed thành checked_in)
    BM->>DB: UPDATE bookings
    AB->>RM: Đổi trạng thái phòng thành occupied
    RM->>DB: UPDATE rooms SET status
    AB-->>LT: Check-in thành công, phòng chuyển sang Có khách
    LT->>UI: Bấm Check-out khi khách trả phòng
    UI->>AB: POST checkOut(booking_id)
    AB->>BM: updateStatus (checked_in thành checked_out)
    AB->>RM: Đổi trạng thái phòng thành cleaning
    AB-->>LT: Check-out thành công, phòng chuyển sang Đang dọn dẹp
```

### 2.6.6. Duyệt hồ sơ CCCD

```mermaid
sequenceDiagram
    actor KH as Khách hàng
    actor LT as Lễ tân (Staff)
    participant UI as ProfileView
    participant AU as AdminUserController
    participant UM as UserModel
    participant DB as MySQL
    KH->>UI: Tải lên ảnh CCCD, gửi xác minh
    UI->>AU: POST verifyCCCD
    AU->>UM: Lưu hồ sơ, đặt trạng thái chờ duyệt
    UM->>DB: UPDATE users (CCCD pending)
    LT->>UI: Mở danh sách hồ sơ chờ duyệt
    UI->>AU: GET pendingCCCD
    AU->>UM: Lấy hồ sơ chờ duyệt
    UM->>DB: SELECT users WHERE CCCD pending
    DB-->>UM: Danh sách hồ sơ
    UM-->>AU: Danh sách hồ sơ
    AU-->>LT: Hiển thị hồ sơ CCCD
    alt Lễ tân duyệt
        LT->>AU: POST approve
        AU->>UM: Đặt CCCD đã xác minh
        UM->>DB: UPDATE users
        AU-->>KH: Được phép đặt phòng
    else Lễ tân từ chối
        LT->>AU: POST reject
        AU->>UM: Đặt CCCD bị từ chối
        AU-->>KH: Yêu cầu tải lại CCCD
    end
```

### 2.6.7. Đánh giá sau lưu trú và kiểm duyệt

```mermaid
sequenceDiagram
    actor KH as Khách hàng
    actor AD as Quản trị viên
    participant UI as ReviewView
    participant RV as ReviewController
    participant AR as AdminReviewController
    participant RM as ReviewModel
    participant DB as MySQL
    KH->>UI: Viết đánh giá sau khi Check-out
    UI->>RV: POST review/store
    RV->>RM: create(review)
    RM->>DB: INSERT reviews (status chờ duyệt)
    DB-->>RM: OK
    RV-->>KH: Gửi đánh giá thành công, chờ duyệt
    AD->>UI: Mở danh sách đánh giá chờ duyệt
    UI->>AR: GET adminReview
    AR->>RM: Lấy đánh giá chờ duyệt
    RM->>DB: SELECT reviews JOIN users, rooms
    DB-->>RM: Danh sách đánh giá
    RM-->>AR: Danh sách đánh giá
    AR-->>AD: Hiển thị đánh giá
    alt Admin duyệt
        AD->>AR: POST approve
        AR->>RM: approve()
        RM->>DB: UPDATE reviews SET approved
        AR-->>KH: Đánh giá hiển thị công khai
    else Admin ẩn
        AD->>AR: POST hide
        AR->>RM: hide()
        RM->>DB: UPDATE reviews SET hidden
    end
```

---

## 2.7. Sơ đồ hoạt động (Activity Diagram)

### 2.7.1. Quy trình đặt phòng và thanh toán

```mermaid
flowchart TD
    A(["Khách mở trang danh sách phòng"]) --> B["Tìm kiếm / lọc theo hạng, tầng, từ khóa"]
    B --> C["Xem chi tiết phòng (giá 3 mức, ảnh, tiện nghi)"]
    C --> D{"Đã đăng nhập?"}
    D -- Chưa --> E["Đăng nhập / Đăng ký"]
    E --> D
    D -- Rồi --> F{"Đã xác minh CCCD?"}
    F -- Chưa --> G["Tải lên CCCD, chờ lễ tân duyệt"]
    G --> F
    F -- Rồi --> H["Chọn loại đặt: giờ / qua đêm / ngày"]
    H --> I["Nhập ngày giờ, thông tin liên hệ"]
    I --> J["Hệ thống tính tổng tiền"]
    J --> K{"Chọn phương thức thanh toán"}
    K -- VNPay --> L["Chuyển sang cổng VNPay"]
    L --> M{"Thanh toán thành công?"}
    M -- Không --> N["Báo lỗi, giữ đơn ở trạng thái unpaid"]
    M -- Có --> O["Cập nhật paid + confirmed"]
    K -- Tiền mặt --> P["Tạo đơn pending, unpaid"]
    O --> Q(["Hoàn tất: gửi mã đơn cho khách"])
    P --> Q
```

### 2.7.2. Quy trình Check-in / Check-out của lễ tân

```mermaid
flowchart TD
    A(["Lễ tân mở danh sách đơn"]) --> B{"Trạng thái đơn"}
    B -- Pending --> C["Xác nhận đơn (Confirmed)"]
    B -- Confirmed --> D["Khách đến nhận phòng"]
    D --> E["Check-in: đơn thành Checked-in"]
    E --> F["Phòng chuyển sang Occupied"]
    B -- Checked-in --> G["Khách trả phòng"]
    G --> H["Check-out: đơn thành Checked-out"]
    H --> I["Phòng chuyển sang Cleaning"]
    I --> J["Dọn phòng xong: chuyển sang Available"]
    B -- Quá hạn / Khách hủy --> K["Hủy đơn (Cancelled)"]
    K --> L["Phòng giữ nguyên Available"]
```

---

## 2.8. Sơ đồ trạng thái (State Diagram)

### 2.8.1. Trạng thái phòng

```mermaid
stateDiagram-v2
    [*] --> Available : Phòng mới tạo
    Available --> Occupied : Check-in
    Available --> Maintenance : Báo hỏng / bảo trì
    Occupied --> Cleaning : Check-out
    Cleaning --> Available : Dọn phòng xong
    Maintenance --> Available : Sửa xong
    Cleaning --> Maintenance : Phát hiện hỏng khi dọn
```

### 2.8.2. Trạng thái đặt phòng và thanh toán

```mermaid
stateDiagram-v2
    [*] --> Pending : Tạo đơn
    Pending --> Confirmed : Xác nhận / Thanh toán thành công
    Pending --> Cancelled : Hủy đơn
    Confirmed --> CheckedIn : Lễ tân Check-in
    Confirmed --> Cancelled : Hủy đơn
    CheckedIn --> CheckedOut : Lễ tân Check-out
    CheckedOut --> [*]

    state ThanhToan {
        [*] --> Unpaid
        Unpaid --> Paid : VNPay thành công
        Unpaid --> Unpaid : VNPay thất bại
        Paid --> Refunded : Hoàn tiền
    }
```

---

## 2.9. Sơ đồ kiến trúc hệ thống

```mermaid
flowchart TB
    subgraph Client["Trình duyệt (Chrome)"]
        UI["Giao diện: Home, RoomList, RoomDetail, Booking, Admin"]
    end
    subgraph Server["Máy chủ VPS (Windows Server 2012 R2)"]
        direction TB
        WS["PHP Built-in Server (port 8080) + Router"]
        RT["Core/App.php — Router"]
        CT["Controllers (16)"]
        MD["Models (8)"]
        CR["Core: DB, Session, VNPay, Helper, Config"]
        DB[("MySQL / MariaDB 10.6 — hotel_manager (11 bảng)")]
    end
    subgraph Ext["Dịch vụ ngoài"]
        VN["Cổng thanh toán VNPay"]
    end
    UI -->|"HTTP"| WS
    WS --> RT
    RT --> CT
    CT --> MD
    CT --> CR
    MD --> DB
    CR --> DB
    CT -->|"Tạo URL thanh toán, IPN"| VN
    VN -->|"Return URL, IPN"| CT
```

### 2.9.1. Luồng dữ liệu mức 0 (DFD — Context Diagram)

```mermaid
flowchart LR
    Guest(["Khách vãng lai"]) -->|"Tìm kiếm, xem phòng"| SYS[("HỆ THỐNG HOTEL MANAGER")]
    SYS -->|"Danh sách phòng, chi tiết phòng"| Guest
    Cust(["Khách hàng"]) -->|"Đặt phòng, thanh toán, đánh giá"| SYS
    SYS -->|"Xác nhận đơn, mã đơn, hóa đơn"| Cust
    Staff(["Lễ tân (Staff)"]) -->|"Xác nhận đơn, Check-in/out, duyệt CCCD"| SYS
    SYS -->|"Danh sách đơn, hồ sơ CCCD"| Staff
    Admin(["Quản trị viên (Admin)"]) -->|"Quản lý phòng, tài khoản, cấu hình"| SYS
    SYS -->|"Báo cáo doanh thu, thống kê"| Admin
    SYS -->|"Yêu cầu thanh toán"| VNPay["Cổng VNPay"]
    VNPay -->|"Kết quả giao dịch, IPN"| SYS
    SYS <-->|"Đọc / ghi"| DB[("CSDL hotel_manager")]
```
