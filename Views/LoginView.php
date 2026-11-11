<?php
use Core\Config;
use Core\Helper;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<div class="auth-wrapper">
    <!-- CỘT TRÁI: SHOWCASE THƯƠNG HIỆU THƯỢNG LƯU -->
    <div class="auth-hero" style="background-image: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1200&auto=format&fit=crop&q=80');">
        <div class="auth-hero-overlay"></div>
        <div class="auth-hero-content">
            <span class="hero-subtitle">AuraStay Sanctuary Club</span>
            <h2 style="font-size: 38px; color: #FFFFFF; line-height: 1.25; margin-bottom: 20px;">
                Nơi kỳ nghỉ thượng lưu mở lối cho những trải nghiệm bất tận.
            </h2>
            <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 32px;">
                <div style="display: flex; align-items: center; gap: 10px; color: rgba(255,255,255,0.9); font-size: 14px;">
                    <span style="color: var(--secondary);">◆</span> Đặc quyền tích lũy điểm thưởng AuraPoints
                </div>
                <div style="display: flex; align-items: center; gap: 10px; color: rgba(255,255,255,0.9); font-size: 14px;">
                    <span style="color: var(--secondary);">◆</span> Ưu đãi độc quyền -15% cho thành viên hạng Elite
                </div>
                <div style="display: flex; align-items: center; gap: 10px; color: rgba(255,255,255,0.9); font-size: 14px;">
                    <span style="color: var(--secondary);">◆</span> Dịch vụ hỗ trợ quản gia riêng Concierge 24/7
                </div>
            </div>
        </div>
        <div style="position: relative; z-index: 2; font-size: 12px; color: rgba(255,255,255,0.6);">
            Giải thưởng Khách sạn Nghỉ dưỡng Xuất sắc Châu Á 2024
        </div>
    </div>

    <!-- CỘT PHẢI: FORM ĐĂNG NHẬP -->
    <div class="auth-form-side">
        <div class="auth-form-card">
            <div class="auth-tab-nav">
                <button type="button" class="auth-tab-btn active" data-tab="tab-login">Đăng Nhập</button>
                <a href="<?= $baseUrl ?>auth/register" class="auth-tab-btn" style="text-align: center;">Đăng Ký</a>
            </div>

            <div style="margin-bottom: 28px;">
                <h2 style="font-size: 26px; margin-bottom: 6px;">Chào Mừng Trở Lại</h2>
                <p style="color: var(--text-muted); font-size: 14px;">Vui lòng nhập thông tin để truy cập tài khoản hội viên của quý khách.</p>
            </div>

            <form action="<?= $baseUrl ?>auth/login" method="POST">
                <?= Helper::csrfField() ?>

                <div class="form-group">
                    <label class="form-label">Email Hoặc Tên Đăng Nhập</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@aurastay.com hoặc email cá nhân" required>
                </div>

                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: baseline;">
                        <label class="form-label">Mật Khẩu</label>
                        <a href="#" style="font-size: 12px; color: var(--secondary);">Quên mật khẩu?</a>
                    </div>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" id="remember" name="remember" style="accent-color: var(--secondary);">
                    <label for="remember" style="font-size: 13px; color: var(--text-muted); cursor: pointer;">Ghi nhớ đăng nhập trên thiết bị này</label>
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="padding: 14px; margin-top: 8px;">
                    Đăng Nhập Vào AuraStay
                </button>
            </form>

            <div style="margin-top: 36px; padding-top: 24px; border-top: 1px dashed var(--border); text-align: center;">
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 8px;">Dành cho cán bộ &amp; lễ tân khách sạn:</p>
                <p style="font-size: 12px; color: #94A3B8;">Tài khoản Admin mặc định: <code>admin@aurastay.com</code> / Mật khẩu: <code>admin123</code></p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
