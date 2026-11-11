<?php
use Core\Config;
use Core\Helper;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<div class="auth-wrapper">
    <!-- CỘT TRÁI: SHOWCASE THƯƠNG HIỆU -->
    <div class="auth-hero" style="background-image: url('https://images.unsplash.com/photo-1582719508461-905c673771fd?w=1200&auto=format&fit=crop&q=80');">
        <div class="auth-hero-overlay"></div>
        <div class="auth-hero-content">
            <span class="hero-subtitle">Gia Nhập Cộng Đồng Thượng Lưu</span>
            <h2 style="font-size: 38px; color: #FFFFFF; line-height: 1.25; margin-bottom: 20px;">
                Đặc quyền cá nhân hóa cho từng chuyến hành trình.
            </h2>
            <p style="color: rgba(255,255,255,0.85); font-size: 15px; line-height: 1.8;">
                Trở thành hội viên Hotel Manager Club để nhận ngay ưu đãi nâng hạng phòng, quyền ưu tiên nhận phòng sớm và tích lũy điểm thưởng đổi các đêm nghỉ miễn phí trên toàn hệ thống.
            </p>
        </div>
        <div style="position: relative; z-index: 2; font-size: 12px; color: rgba(255,255,255,0.6);">
            Bảo mật thông tin khách hàng tuyệt đối theo tiêu chuẩn quốc tế
        </div>
    </div>

    <!-- CỘT PHẢI: FORM ĐĂNG KÝ -->
    <div class="auth-form-side">
        <div class="auth-form-card">
            <div class="auth-tab-nav">
                <a href="<?= $baseUrl ?>auth/login" class="auth-tab-btn" style="text-align: center;">Đăng Nhập</a>
                <button type="button" class="auth-tab-btn active">Đăng Ký</button>
            </div>

            <div style="margin-bottom: 28px;">
                <h2 style="font-size: 26px; margin-bottom: 6px;">Tạo Tài Khoản Hội Viên</h2>
                <p style="color: var(--text-muted); font-size: 14px;">Chỉ mất chưa đầy 1 phút để bắt đầu hành trình nghỉ dưỡng thượng lưu.</p>
            </div>

            <form action="<?= $baseUrl ?>auth/register" method="POST">
                <?= Helper::csrfField() ?>

                <div class="form-group">
                    <label class="form-label">Họ và Tên</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Nguyễn Hoàng Nam" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Địa Chỉ Email</label>
                    <input type="email" name="email" class="form-control" placeholder="nam.nguyen@example.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Số Điện Thoại</label>
                    <input type="tel" name="phone" class="form-control" placeholder="0912 345 678" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Mật Khẩu</label>
                        <input type="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Xác Nhận Mật Khẩu</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Nhập lại mật khẩu" required>
                    </div>
                </div>

                <div class="form-group" style="display: flex; align-items: flex-start; gap: 8px;">
                    <input type="checkbox" id="terms" required style="margin-top: 4px; accent-color: var(--secondary);">
                    <label for="terms" style="font-size: 13px; color: var(--text-muted); line-height: 1.4;">
                        Tôi đồng ý với Điều khoản dịch vụ và Chính sách bảo mật của Hotel Manager.
                    </label>
                </div>

                <button type="submit" class="btn btn-gold btn-block" style="padding: 14px; margin-top: 8px;">
                    Tạo Tài Khoản Thành Viên
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
