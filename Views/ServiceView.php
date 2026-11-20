<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<!-- HERO SECTION TRANG DỊCH VỤ -->
<section class="hero-section" style="height: 480px; min-height: 480px; background-image: url('https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?w=1600&auto=format&fit=crop&q=80');">
    <div class="hero-overlay" style="background: linear-gradient(180deg, rgba(15, 23, 42, 0.7) 0%, rgba(15, 23, 42, 0.88) 100%);"></div>
    <div class="hero-content" style="max-width: 850px; text-align: center; margin: 0 auto;">
        <span class="hero-subtitle">Đặc Quyền Nghỉ Dưỡng Vượt Trội 5 Sao</span>
        <h1 class="hero-title" style="font-size: 44px; margin-bottom: 14px;">Dịch Vụ &amp; Tiện Ích Đẳng Cấp Thượng Lưu</h1>
        <p class="hero-desc" style="font-size: 16px; margin: 0 auto; max-width: 720px;">
            Đắm mình trong không gian thư giãn tuyệt đối với ẩm thực phong vị quốc tế, liệu trình spa thảo mộc độc bản và dịch vụ quản gia phục vụ 24/7 tại Hotel Manager.
        </p>
    </div>
</section>

<!-- PHẦN 1: ẨM THỰC THƯỢNG HẠNG (FINE DINING & BARS) -->
<section class="container" style="margin-top: 80px;">
    <div class="section-header" style="text-align: center;">
        <span class="section-subtitle">Tinh Hoa Ẩm Thực Á - Âu</span>
        <h2 class="section-title">Hệ Thống Nhà Hàng &amp; Quầy Bar Đẳng Cấp</h2>
        <p style="color: var(--text-muted); font-size: 15px; max-width: 650px; margin: 10px auto 0;">
            Hành trình vị giác thăng hoa cùng các đầu bếp tài hoa và nguồn hải sản tươi ngon bậc nhất miền duyên hải.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 30px;">
        <div class="stay-card" style="box-shadow: var(--shadow-sm);">
            <div class="stay-card-media" style="height: 240px;">
                <img src="https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?w=800&auto=format&fit=crop&q=80" alt="The Ocean Pavilion" class="stay-card-img">
                <span class="stay-card-badge">06:30 - 22:30</span>
            </div>
            <div class="stay-card-body">
                <span class="stay-card-hotel">Nhà hàng ven biển</span>
                <h3 class="stay-card-title">The Ocean Pavilion</h3>
                <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6; margin-bottom: 16px;">
                    Không gian mở đón gió biển trong lành, phục vụ buffet sáng thượng hạng và các món hải sản cao cấp như tôm hùm nướng bơ tỏi, cua huỳnh đế và rượu vang trắng danh tiếng.
                </p>
                <div style="font-size: 13px; color: var(--primary); font-weight: 600;">
                    &bull; Hải sản tươi sống &bull; Bữa sáng hoàng gia &bull; Bàn tiệc biển lãng mạn
                </div>
            </div>
        </div>

        <div class="stay-card" style="box-shadow: var(--shadow-sm);">
            <div class="stay-card-media" style="height: 240px;">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800&auto=format&fit=crop&q=80" alt="Horizon Sky Lounge" class="stay-card-img">
                <span class="stay-card-badge">16:00 - 00:00</span>
            </div>
            <div class="stay-card-body">
                <span class="stay-card-hotel">Tầng Thượng Ngắm Hoàng Hôn</span>
                <h3 class="stay-card-title">Horizon Sky Lounge &amp; Bar</h3>
                <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6; margin-bottom: 16px;">
                    Thưởng thức các loại cocktail đặc chế độc quyền mang hương vị trái cây nhiệt đới, hòa cùng giai điệu Jazz và ngắm trọn vẹn đường chân trời khi hoàng hôn buông xuống.
                </p>
                <div style="font-size: 13px; color: var(--primary); font-weight: 600;">
                    &bull; Signature Cocktails &bull; Nhạc Acoustic cuối tuần &bull; Tầm nhìn 360 độ
                </div>
            </div>
        </div>

        <div class="stay-card" style="box-shadow: var(--shadow-sm);">
            <div class="stay-card-media" style="height: 240px;">
                <img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?w=800&auto=format&fit=crop&q=80" alt="In-Villa Dining" class="stay-card-img">
                <span class="stay-card-badge">24/7 Phục Vụ</span>
            </div>
            <div class="stay-card-body">
                <span class="stay-card-hotel">Tại Biệt Thự &amp; Phòng Nghỉ</span>
                <h3 class="stay-card-title">Ẩm Thực Phục Vụ Tại Phòng (In-Room)</h3>
                <p style="color: var(--text-muted); font-size: 14px; line-height: 1.6; margin-bottom: 16px;">
                    Trải nghiệm khay floating breakfast độc đáo nổi trên hồ bơi riêng của biệt thự, hoặc yêu cầu đầu bếp tổ chức tiệc nướng BBQ riêng tư ngay trong khuôn viên vườn phòng.
                </p>
                <div style="font-size: 13px; color: var(--primary); font-weight: 600;">
                    &bull; Bữa sáng nổi Floating Breakfast &bull; BBQ riêng tại villa &bull; Phục vụ 24/7
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PHẦN 2: THƯ GIÃN & SỨC KHỎE (LOTUS SPA & FITNESS) -->
<section style="background: #F1F5F9; padding: 80px 0; margin-top: 90px;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center;">
            <div style="position: relative;">
                <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=1000&auto=format&fit=crop&q=80" alt="Lotus Spa" style="width: 100%; height: 460px; object-fit: cover; border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
                <div style="position: absolute; bottom: -20px; right: -20px; background: #FFFFFF; padding: 20px 24px; border-radius: 12px; box-shadow: var(--shadow-md); border-left: 4px solid var(--secondary);">
                    <div style="font-size: 20px; font-weight: 700; color: var(--primary);">Lotus Holistic Spa</div>
                    <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">Liệu trình thảo mộc Đông y &amp; Tinh dầu hữu cơ</p>
                </div>
            </div>

            <div>
                <span class="section-subtitle">Tái Tạo Thân - Tâm - Trí</span>
                <h2 class="section-title" style="margin-bottom: 20px; font-size: 34px;">Lotus Spa &amp; Trung Tâm Thể Thao Biển</h2>
                <p style="color: var(--text-muted); font-size: 15px; line-height: 1.7; margin-bottom: 20px;">
                    Lấy cảm hứng từ triết lý tĩnh tại phương Đông, Lotus Spa mang đến không gian hương thơm thảo mộc tự nhiên, tiếng sóng biển êm dịu và bàn tay điêu luyện của các chuyên gia trị liệu giàu kinh nghiệm.
                </p>

                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div style="display: flex; gap: 14px; align-items: flex-start;">
                        <span style="color: var(--secondary); font-size: 20px; line-height: 1;">✦</span>
                        <div>
                            <strong style="color: var(--primary); font-size: 15px;">Xông Hơi Đá Muối Himalaya &amp; Ngâm Thảo Dược:</strong>
                            <p style="font-size: 13.5px; color: var(--text-muted); margin-top: 2px;">Thanh lọc cơ thể, giải tỏa căng thẳng và hỗ trợ tuần hoàn máu tối ưu.</p>
                        </div>
                    </div>

                    <div style="display: flex; gap: 14px; align-items: flex-start;">
                        <span style="color: var(--secondary); font-size: 20px; line-height: 1;">✦</span>
                        <div>
                            <strong style="color: var(--primary); font-size: 15px;">Phòng Gym Technogym View Biển Trọn Vẹn:</strong>
                            <p style="font-size: 13.5px; color: var(--text-muted); margin-top: 2px;">Trang thiết bị máy tập thông minh nhập khẩu từ Ý, mở cửa miễn phí cho khách lưu trú.</p>
                        </div>
                    </div>

                    <div style="display: flex; gap: 14px; align-items: flex-start;">
                        <span style="color: var(--secondary); font-size: 20px; line-height: 1;">✦</span>
                        <div>
                            <strong style="color: var(--primary); font-size: 15px;">Yoga Chào Bình Minh Bên Bờ Biển:</strong>
                            <p style="font-size: 13.5px; color: var(--text-muted); margin-top: 2px;">Lớp học hướng dẫn hằng ngày lúc 06:00 sáng với huấn luyện viên quốc tế.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PHẦN 3: HỒ BƠI VÔ CỰC & BÃI BIỂN RIÊNG TƯ -->
<section class="container" style="margin-top: 90px;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center;">
        <div>
            <span class="section-subtitle">Tuyệt Tác Mặt Nước</span>
            <h2 class="section-title" style="margin-bottom: 20px; font-size: 34px;">Hồ Bơi Vô Cực &amp; Bãi Tắm Riêng Biệt Lập</h2>
            <p style="color: var(--text-muted); font-size: 15px; line-height: 1.7; margin-bottom: 20px;">
                Tận hưởng làn nước mát trong lành nối liền với đường chân trời biển Đông. Hotel Manager sở hữu bãi cát trắng mịn riêng tư 500m với an ninh 24/7, mang đến không gian nghỉ dưỡng an tâm tuyệt đối.
            </p>

            <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 12px; margin-bottom: 24px;">
                <li style="display: flex; align-items: center; gap: 10px; font-size: 14.5px; color: var(--text-main);">
                    <svg width="18" height="18" fill="none" stroke="var(--secondary)" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    Hồ bơi nước mặn công nghệ điện phân muối khoáng, an toàn cho làn da
                </li>
                <li style="display: flex; align-items: center; gap: 10px; font-size: 14.5px; color: var(--text-main);">
                    <svg width="18" height="18" fill="none" stroke="var(--secondary)" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    Lều Cabana nghỉ dưỡng cao cấp với khăn tắm êm ái và nước detox phục vụ tận nơi
                </li>
                <li style="display: flex; align-items: center; gap: 10px; font-size: 14.5px; color: var(--text-main);">
                    <svg width="18" height="18" fill="none" stroke="var(--secondary)" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    Trải nghiệm chèo ván đứng SUP, thuyền Kayak và lặn ngắm rạn san hô tự nhiên
                </li>
            </ul>

            <a href="<?= $baseUrl ?>room" class="btn btn-gold" style="padding: 12px 30px;">Đặt Phòng Để Trải Nghiệm</a>
        </div>

        <div>
            <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1000&auto=format&fit=crop&q=80" alt="Infinity Pool Hotel Manager" style="width: 100%; height: 460px; object-fit: cover; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
        </div>
    </div>
</section>

<!-- PHẦN 4: DỊCH VỤ CÁ NHÂN HÓA (BUTLER & LIMOUSINE) -->
<section class="container" style="margin-top: 100px; margin-bottom: 80px;">
    <div class="section-header" style="text-align: center;">
        <span class="section-subtitle">Dịch Vụ Quản Gia &amp; Đưa Đón</span>
        <h2 class="section-title">Chăm Sóc Chu Toàn Từng Khoảnh Khắc</h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px;">
        <div style="background: #FFFFFF; padding: 32px 28px; border-radius: 14px; border: 1px solid var(--border); box-shadow: var(--shadow-sm); text-align: center;">
            <div style="width: 64px; height: 64px; background: var(--secondary-light); color: var(--secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px;">
                <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
            <h3 style="font-size: 19px; color: var(--primary); margin-bottom: 8px;">Quản Gia Cá Nhân 24/7</h3>
            <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">
                Hỗ trợ sắp xếp lịch trình, chuẩn bị hành lý, đặt tiệc và phục vụ riêng biệt theo sở thích cá nhân của từng vị khách.
            </p>
        </div>

        <div style="background: #FFFFFF; padding: 32px 28px; border-radius: 14px; border: 1px solid var(--border); box-shadow: var(--shadow-sm); text-align: center;">
            <div style="width: 64px; height: 64px; background: var(--secondary-light); color: var(--secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px;">
                <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
            </div>
            <h3 style="font-size: 19px; color: var(--primary); margin-bottom: 8px;">Xe Limousine Đưa Đón</h3>
            <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">
                Dịch vụ xe sang đưa đón tận nơi từ sân bay quốc tế Đà Nẵng về khách sạn kèm nước uống và khăn ướt thảo dược cao cấp.
            </p>
        </div>

        <div style="background: #FFFFFF; padding: 32px 28px; border-radius: 14px; border: 1px solid var(--border); box-shadow: var(--shadow-sm); text-align: center;">
            <div style="width: 64px; height: 64px; background: var(--secondary-light); color: var(--secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px;">
                <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
            </div>
            <h3 style="font-size: 19px; color: var(--primary); margin-bottom: 8px;">Tiệc Cưới Biển &amp; Hội Nghị</h3>
            <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">
                Không gian tổ chức lễ cưới lãng mạn ngoài bãi biển và phòng đại tiệc Ballroom sang trọng dành cho các sự kiện tầm cỡ.
            </p>
        </div>
    </div>
</section>

<!-- CALL TO ACTION BANNER -->
<section class="container" style="margin-bottom: 90px;">
    <div style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); border-radius: var(--radius-xl); padding: 60px 40px; text-align: center; color: #FFFFFF; box-shadow: var(--shadow-lg); border: 1px solid rgba(197, 160, 89, 0.3);">
        <span style="color: var(--secondary); font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Kỳ Nghỉ Thượng Lưu Đang Chờ Đón Bạn</span>
        <h2 style="font-size: 36px; margin: 12px 0 18px; color: #FFFFFF;">Khám Phá Các Hạng Phòng &amp; Biệt Thự Tại Hotel Manager</h2>
        <p style="color: #94A3B8; font-size: 16px; max-width: 650px; margin: 0 auto 30px;">
            Đăng ký lưu trú trực tuyến để nhận ngay ưu đãi giảm 10% cùng đặc quyền miễn phí trà chiều và xe limousine đón tiễn sân bay.
        </p>
        <a href="<?= $baseUrl ?>room" class="btn btn-gold" style="padding: 14px 40px; font-size: 15px; font-weight: 700;">Đặt Phòng Ngay Hôm Nay</a>
    </div>
</section>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
