<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<div class="container" style="margin-top: 60px; margin-bottom: 100px; max-width: 680px;">
    <div style="background: var(--surface); padding: 48px; border-radius: var(--radius-xl); border: 1px solid var(--border); box-shadow: var(--shadow-lg); text-align: center;">
        <?php if ($isSuccess): ?>
            <div style="width: 72px; height: 72px; background: #ECFDF5; color: #10B981; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 36px; margin: 0 auto 24px; border: 2px solid #A7F3D0;">
                ✓
            </div>
            <span class="badge badge-success" style="margin-bottom: 12px;">Giao Dịch Thành Công</span>
            <h1 style="font-size: 32px; color: var(--primary); margin-bottom: 12px;">Xác Nhận Đặt Phòng Thành Công!</h1>
            <p style="color: var(--text-muted); font-size: 15px; margin-bottom: 32px;">
                Cảm ơn quý khách đã tin tưởng lựa chọn AuraStay Hotels &amp; Resorts. Chúng tôi rất hân hạnh được chào đón quý khách.
            </p>

            <div style="background: var(--surface-dim); border-radius: var(--radius-md); padding: 24px; text-align: left; margin-bottom: 32px; font-size: 14px; display: flex; flex-direction: column; gap: 12px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Mã đặt phòng:</span>
                    <strong style="color: var(--primary); font-size: 16px;"><?= htmlspecialchars($bookingCode) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Tổng số tiền:</span>
                    <strong style="color: var(--secondary); font-size: 16px;"><?= Helper::formatVND($amount) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Phương thức:</span>
                    <span><?= htmlspecialchars(strtoupper($bankCode ?? 'VNPAY')) ?></span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Thời gian giao dịch:</span>
                    <span><?= date('d/m/Y H:i') ?></span>
                </div>
            </div>

            <div style="display: flex; gap: 16px; justify-content: center;">
                <a href="<?= $baseUrl ?>profile" class="btn btn-primary">Xem Lịch Sử Đặt Phòng</a>
                <a href="<?= $baseUrl ?>home" class="btn btn-outline">Về Trang Chủ</a>
            </div>
        <?php else: ?>
            <div style="width: 72px; height: 72px; background: #FEF2F2; color: #EF4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 36px; margin: 0 auto 24px; border: 2px solid #FECACA;">
                ✕
            </div>
            <span class="badge badge-danger" style="margin-bottom: 12px;">Giao Dịch Thất Bại</span>
            <h1 style="font-size: 32px; color: var(--primary); margin-bottom: 12px;">Thanh Toán Không Thành Công</h1>
            <p style="color: var(--text-muted); font-size: 15px; margin-bottom: 32px;">
                <?= htmlspecialchars($message ?? 'Giao dịch bị hủy hoặc phát sinh sự cố trong quá trình kết nối tới ngân hàng.') ?>
            </p>

            <div style="display: flex; gap: 16px; justify-content: center;">
                <a href="<?= $baseUrl ?>payment/create/<?= htmlspecialchars($bookingCode) ?>" class="btn btn-gold">Thử Thanh Toán Lại</a>
                <a href="<?= $baseUrl ?>home" class="btn btn-outline">Về Trang Chủ</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
