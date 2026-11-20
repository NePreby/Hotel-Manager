<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<!-- HERO SECTION TRANG VỀ CHÚNG TÔI -->
<section class="hero-section" style="height: 480px; min-height: 480px; background-image: url('<?= htmlspecialchars($hotel['thumbnail'] ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1600&auto=format&fit=crop&q=80') ?>');">
    <div class="hero-overlay" style="background: linear-gradient(180deg, rgba(15, 23, 42, 0.72) 0%, rgba(15, 23, 42, 0.9) 100%);"></div>
    <div class="hero-content" style="max-width: 850px; text-align: center; margin: 0 auto;">
        <span class="hero-subtitle">Biểu Tượng Nghỉ Dưỡng Thượng Lưu</span>
        <h1 class="hero-title" style="font-size: 44px; margin-bottom: 14px;">Về Hotel Manager</h1>
        <p class="hero-desc" style="font-size: 16px; margin: 0 auto; max-width: 720px;">
            Nơi hội tụ vẻ đẹp kiêu hãnh của biển trời nhiệt đới cùng chuẩn mực phục vụ 5 sao quốc tế, mang đến không gian tĩnh tại và riêng tư tuyệt đối cho kỳ nghỉ của bạn.
        </p>
    </div>
</section>

<!-- PHẦN 1: CÂU CHUYỆN THƯƠNG HIỆU & KIẾN TRÚC -->
<section class="container" style="margin-top: 80px;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center;">
        <div>
            <span class="section-subtitle">Hành Trình Khởi Nguồn</span>
            <h2 class="section-title" style="margin-bottom: 20px; font-size: 34px; line-height: 1.3;">Khát Vọng Kiến Tạo Kỳ Nghỉ Độc Bản Bên Bờ Đại Dương</h2>
            <p style="color: var(--text-muted); font-size: 15px; line-height: 1.7; margin-bottom: 16px;">
                Được xây dựng bên dải cát trắng mịn của bãi biển Non Nước, Hotel Manager là kết tinh của niềm đam mê kiến trúc nhiệt đới đương đại và văn hóa hiếu khách đậm đà bản sắc Việt Nam.
            </p>
            <p style="color: var(--text-muted); font-size: 15px; line-height: 1.7; margin-bottom: 20px;">
                Từng căn biệt thự và buồng phòng tại đây đều được thiết kế với tầm nhìn mở trọn vẹn ra đại dương, sử dụng vật liệu đá cẩm thạch tự nhiên, gỗ tếch cao cấp và hệ thống kính cản nhiệt để đảm bảo sự riêng tư, tĩnh tại và thoải mái tối đa cho quý khách.
            </p>

            <div style="border-left: 3px solid var(--secondary); padding-left: 18px; margin-top: 10px;">
                <p style="font-style: italic; color: var(--primary); font-size: 15px; line-height: 1.6; font-weight: 500;">
                    "Tại Hotel Manager, chúng tôi không chỉ cung cấp một nơi lưu trú, chúng tôi kiến tạo những khoảnh khắc gắn kết thiêng liêng và những ký ức nghỉ dưỡng bất tận."
                </p>
                <span style="font-size: 13px; color: var(--text-muted); font-weight: 600; display: block; margin-top: 6px;">— Ban Quản Trị Hotel Manager Resort</span>
            </div>
        </div>

        <div style="position: relative;">
            <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1000&auto=format&fit=crop&q=80" alt="Hotel Manager Architecture" style="width: 100%; height: 500px; object-fit: cover; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
            <div style="position: absolute; bottom: -20px; left: -20px; background: #FFFFFF; padding: 22px 26px; border-radius: 14px; box-shadow: var(--shadow-md); border-top: 4px solid var(--secondary); max-width: 280px;">
                <div style="font-size: 26px; font-weight: 800; color: var(--secondary);">500m</div>
                <div style="font-size: 14px; font-weight: 700; color: var(--primary); margin-top: 2px;">Bãi Biển Riêng Biệt Lập</div>
                <p style="font-size: 12.5px; color: var(--text-muted); margin-top: 4px;">Bảo vệ an ninh 24/7 tuyệt đối an tâm.</p>
            </div>
        </div>
    </div>
</section>

<!-- PHẦN 2: 4 GIÁ TRỊ CỐT LÕI (CORE VALUES) -->
<section style="background: #F8FAFC; padding: 80px 0; margin-top: 90px; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
    <div class="container">
        <div class="section-header" style="text-align: center;">
            <span class="section-subtitle">Cam Kết Dịch Vụ</span>
            <h2 class="section-title">Những Giá Trị Tạo Nên Đẳng Cấp Hotel Manager</h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px;">
            <div style="background: #FFFFFF; padding: 32px 24px; border-radius: 14px; border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
                <div style="font-size: 32px; color: var(--secondary); margin-bottom: 14px;">✦</div>
                <h3 style="font-size: 19px; color: var(--primary); margin-bottom: 10px;">Vị Trí Kim Cương</h3>
                <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">
                    Tọa lạc ngay mặt tiền đường ven biển Võ Nguyên Giáp, kết nối nhanh chóng tới sân bay quốc tế và phố cổ Hội An trong chưa đầy 20 phút.
                </p>
            </div>

            <div style="background: #FFFFFF; padding: 32px 24px; border-radius: 14px; border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
                <div style="font-size: 32px; color: var(--secondary); margin-bottom: 14px;">✦</div>
                <h3 style="font-size: 19px; color: var(--primary); margin-bottom: 10px;">Kiến Trúc Sinh Thái Xanh</h3>
                <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">
                    Hơn 60% diện tích khuôn viên là cây xanh nhiệt đới, cam kết 100% không rác thải nhựa dùng một lần và tái tạo năng lượng xanh.
                </p>
            </div>

            <div style="background: #FFFFFF; padding: 32px 24px; border-radius: 14px; border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
                <div style="font-size: 32px; color: var(--secondary); margin-bottom: 14px;">✦</div>
                <h3 style="font-size: 19px; color: var(--primary); margin-bottom: 10px;">Quản Gia Phục Vụ Chu Toàn</h3>
                <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">
                    Đội ngũ nhân sự tận tâm, chuyên nghiệp, luôn sẵn sàng lắng nghe và cá nhân hóa dịch vụ theo từng yêu cầu khắt khe nhất của khách hàng.
                </p>
            </div>

            <div style="background: #FFFFFF; padding: 32px 24px; border-radius: 14px; border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
                <div style="font-size: 32px; color: var(--secondary); margin-bottom: 14px;">✦</div>
                <h3 style="font-size: 19px; color: var(--primary); margin-bottom: 10px;">Bảo Mật &amp; Riêng Tư</h3>
                <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">
                    Hệ thống an ninh khép kín, kiểm soát thẻ từ và lối đi nội bộ riêng biệt dành cho các gia đình và chính khách cần sự kín đáo tối thượng.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- PHẦN 3: CON SỐ TỰ HÀO (KEY STATS) -->
<section class="container" style="margin-top: 80px; margin-bottom: 80px;">
    <div style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); border-radius: var(--radius-xl); padding: 50px 30px; box-shadow: var(--shadow-lg);">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; text-align: center;">
            <div>
                <div style="font-size: 42px; font-weight: 800; color: var(--secondary); font-family: var(--font-heading);">5 ★</div>
                <div style="color: #FFFFFF; font-size: 15px; font-weight: 700; margin-top: 6px;">Tiêu Chuẩn Quốc Tế</div>
                <p style="color: #94A3B8; font-size: 13px; margin-top: 4px;">Chứng nhận dịch vụ nghỉ dưỡng cao cấp</p>
            </div>

            <div>
                <div style="font-size: 42px; font-weight: 800; color: var(--secondary); font-family: var(--font-heading);">20</div>
                <div style="color: #FFFFFF; font-size: 15px; font-weight: 700; margin-top: 6px;">Buồng Phòng VIP &amp; Standard</div>
                <p style="color: #94A3B8; font-size: 13px; margin-top: 4px;">Thiết kế sang trọng, tầm nhìn biển thoáng đạt</p>
            </div>

            <div>
                <div style="font-size: 42px; font-weight: 800; color: var(--secondary); font-family: var(--font-heading);">99.8%</div>
                <div style="color: #FFFFFF; font-size: 15px; font-weight: 700; margin-top: 6px;">Đánh Giá Hài Lòng</div>
                <p style="color: #94A3B8; font-size: 13px; margin-top: 4px;">Từ hơn 10.000 lượt khách trải nghiệm</p>
            </div>

            <div>
                <div style="font-size: 42px; font-weight: 800; color: var(--secondary); font-family: var(--font-heading);">24/7</div>
                <div style="color: #FFFFFF; font-size: 15px; font-weight: 700; margin-top: 6px;">Chăm Sóc &amp; Quản Gia</div>
                <p style="color: #94A3B8; font-size: 13px; margin-top: 4px;">Đồng hành trong suốt chuyến đi</p>
            </div>
        </div>
    </div>
</section>

<!-- PHẦN 4: VỊ TRÍ ĐẮC ĐỊA & HƯỚNG DẪN DI CHUYỂN -->
<section class="container" style="margin-bottom: 90px;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center;">
        <div>
            <span class="section-subtitle">Vị Trí Đắc Địa</span>
            <h2 class="section-title" style="margin-bottom: 18px; font-size: 34px;">Tâm Điểm Kết Nối Di Sản Miền Trung</h2>
            <p style="color: var(--text-muted); font-size: 15px; line-height: 1.7; margin-bottom: 24px;">
                Tọa lạc tại địa chỉ: <strong><?= htmlspecialchars($hotel['address'] ?? 'Võ Nguyên Giáp, Ngũ Hành Sơn, Đà Nẵng') ?></strong>. Khách sạn nằm trên cung đường biển triệu đô, là cầu nối thuận tiện để khám phá các di sản văn hóa thế giới.
            </p>

            <div style="display: flex; flex-direction: column; gap: 14px;">
                <div style="display: flex; justify-content: space-between; padding: 12px 16px; background: #FFFFFF; border: 1px solid var(--border); border-radius: 8px;">
                    <span style="font-weight: 600; color: var(--primary);">✈ Sân bay Quốc tế Đà Nẵng</span>
                    <span style="color: var(--secondary); font-weight: 700;">15 phút lái xe</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 12px 16px; background: #FFFFFF; border: 1px solid var(--border); border-radius: 8px;">
                    <span style="font-weight: 600; color: var(--primary);">🏛 Phố cổ Hội An (Di sản UNESCO)</span>
                    <span style="color: var(--secondary); font-weight: 700;">20 phút lái xe</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 12px 16px; background: #FFFFFF; border: 1px solid var(--border); border-radius: 8px;">
                    <span style="font-weight: 600; color: var(--primary);">⛰ Danh thắng Ngũ Hành Sơn</span>
                    <span style="color: var(--secondary); font-weight: 700;">5 phút di chuyển</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 12px 16px; background: #FFFFFF; border: 1px solid var(--border); border-radius: 8px;">
                    <span style="font-weight: 600; color: var(--primary);">⛩ Bán đảo Sơn Trà &amp; Chùa Linh Ứng</span>
                    <span style="color: var(--secondary); font-weight: 700;">20 phút lái xe</span>
                </div>
            </div>
        </div>

        <div style="background: #FFFFFF; padding: 32px; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 20px; color: var(--primary); margin-bottom: 14px;">Thông Tin Đón Tiếp &amp; Hỗ Trợ</h3>
            <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6; margin-bottom: 20px;">
                Bộ phận lễ tân và nhân viên điều phối của Hotel Manager luôn túc trực 24/7 để hỗ trợ quý khách làm thủ tục nhận phòng sớm, sắp xếp xe đưa đón sân bay và đặt trước bàn tiệc biển.
            </p>
            <div style="font-size: 14px; display: flex; flex-direction: column; gap: 10px; margin-bottom: 24px;">
                <div><strong style="color: var(--primary);">Hotline hỗ trợ:</strong> <a href="tel:<?= htmlspecialchars($hotel['phone'] ?? '18008899') ?>" style="color: var(--secondary); font-weight: 700;"><?= htmlspecialchars($hotel['phone'] ?? '1800 8899') ?></a> (Miễn cước 24/7)</div>
                <div><strong style="color: var(--primary);">Email concierge:</strong> <a href="mailto:<?= htmlspecialchars($hotel['email'] ?? 'concierge@hotelmanager.com') ?>" style="color: var(--primary);"><?= htmlspecialchars($hotel['email'] ?? 'concierge@hotelmanager.com') ?></a></div>
                <div><strong style="color: var(--primary);">Giờ nhận phòng (Check-in):</strong> 14:00 &bull; <strong style="color: var(--primary);">Giờ trả phòng (Check-out):</strong> 12:00</div>
            </div>
            <a href="<?= $baseUrl ?>room" class="btn btn-gold btn-block" style="text-align: center; height: 46px; line-height: 46px; padding: 0; font-weight: 700;">Khám Phá Các Hạng Phòng Nghỉ</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
