<?php
use Core\Config;
$baseUrl = Config::getBaseUrl();
?>
    <footer class="client-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="brand-logo">
                        <span class="brand-name" style="color: #FFFFFF;">Hotel <span style="color: var(--secondary);">Manager</span></span>
                        <span class="brand-tagline">Luxury Hotel &amp; Resort</span>
                    </div>
                    <p>Khách sạn và khu nghỉ dưỡng 5 sao quốc tế độc bản. Nơi kiến tạo những khoảnh khắc nghỉ dưỡng riêng tư, thượng lưu và khó quên bên bờ biển.</p>
                </div>

                <div class="footer-col">
                    <h4>Hạng Phòng Nổi Bật</h4>
                    <ul class="footer-links">
                        <li><a href="<?= $baseUrl ?>room">Presidential Oceanfront Villa</a></li>
                        <li><a href="<?= $baseUrl ?>room">Grand Sunset Pool Villa</a></li>
                        <li><a href="<?= $baseUrl ?>room">Deluxe Ocean View Sanctuary</a></li>
                        <li><a href="<?= $baseUrl ?>room">Superior Garden Terrace</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Đặc Quyền Hội Viên</h4>
                    <ul class="footer-links">
                        <li><a href="<?= $baseUrl ?>auth/register">Đăng ký Hội viên thân thiết</a></li>
                        <li><a href="<?= $baseUrl ?>profile">Tra cứu điểm thưởng &amp; ưu đãi</a></li>
                        <li><a href="<?= $baseUrl ?>profile">Lịch sử đặt phòng của tôi</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Liên Hệ &amp; Đặt Phòng</h4>
                    <ul class="footer-links">
                        <li><a href="tel:18008899">Hotline: 1800 8899 (24/7)</a></li>
                        <li><a href="mailto:concierge@hotelmanager.com">concierge@hotelmanager.com</a></li>
                        <li><span style="color: #94A3B8; font-size: 13px;">Võ Nguyên Giáp, Ngũ Hành Sơn, Đà Nẵng</span></li>
                        <li style="margin-top: 10px;"><a href="<?= $baseUrl ?>auth/login" style="color: var(--secondary);">Cổng Đăng Nhập Quản Trị PMS</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Hotel Manager. Bảo lưu mọi quyền.</p>
                <p>Thanh toán bảo mật chuẩn quốc tế PCI-DSS &amp; Cổng thanh toán trực tuyến VNPay.</p>
            </div>
        </div>
    </footer>

    <script src="<?= $baseUrl ?>Public/js/client.js"></script>
</body>
</html>
