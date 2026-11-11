<?php
use Core\Config;
$baseUrl = Config::getBaseUrl();
?>
    <footer class="client-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="brand-logo">
                        <span class="brand-name" style="color: #FFFFFF;">Aura<span style="color: var(--secondary);">Stay</span></span>
                        <span class="brand-tagline">Hotels &amp; Resorts</span>
                    </div>
                    <p>Hệ thống khách sạn và khu nghỉ dưỡng thượng lưu độc bản. Nơi kỳ nghỉ thượng lưu mở lối cho những trải nghiệm bất tận.</p>
                </div>

                <div class="footer-col">
                    <h4>Điểm Đến Nổi Bật</h4>
                    <ul class="footer-links">
                        <li><a href="<?= $baseUrl ?>room?city=Đà Nẵng">Aura Oceanfront Đà Nẵng</a></li>
                        <li><a href="<?= $baseUrl ?>room?city=Phú Quốc">Aura Sanctuary Phú Quốc</a></li>
                        <li><a href="<?= $baseUrl ?>room?city=Sa Pa">Aura Heritage Sapa</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Đặc Quyền Hội Viên</h4>
                    <ul class="footer-links">
                        <li><a href="<?= $baseUrl ?>auth/register">Gia nhập AuraClub</a></li>
                        <li><a href="<?= $baseUrl ?>profile">Tra cứu điểm thưởng</a></li>
                        <li><a href="<?= $baseUrl ?>profile">Lịch sử đặt phòng</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Liên Hệ &amp; Dịch Vụ</h4>
                    <ul class="footer-links">
                        <li><a href="tel:18008899">Hotline: 1800 8899 (24/7)</a></li>
                        <li><a href="mailto:concierge@aurastay.com">concierge@aurastay.com</a></li>
                        <li><a href="<?= $baseUrl ?>auth/login">Cổng Đăng Nhập Nhân Viên</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> AuraStay Hotels &amp; Resorts. Bảo lưu mọi quyền.</p>
                <p>Thanh toán bảo mật chuẩn quốc tế PCI-DSS &amp; Cổng thanh toán trực tuyến VNPay.</p>
            </div>
        </div>
    </footer>

    <script src="<?= $baseUrl ?>Public/js/client.js"></script>
</body>
</html>
