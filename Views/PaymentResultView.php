<?php
use Core\Helper;
use Core\Config;

$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';

// Xử lý định dạng thời gian thanh toán VNPay (YmdHis)
$formattedPayDate = date('d/m/Y H:i:s');
if (!empty($payDate) && strlen($payDate) === 14) {
    $y = substr($payDate, 0, 4);
    $m = substr($payDate, 4, 2);
    $d = substr($payDate, 6, 2);
    $h = substr($payDate, 8, 2);
    $i = substr($payDate, 10, 2);
    $s = substr($payDate, 12, 2);
    $formattedPayDate = "$d/$m/$y $h:$i:$s";
}
?>

<div class="container" style="margin-top: 60px; margin-bottom: 100px; max-width: 680px;">
    <div style="background: var(--surface); padding: 48px; border-radius: var(--radius-xl); border: 1px solid var(--border); box-shadow: var(--shadow-lg); text-align: center;">
        <?php if ($isSuccess): ?>
            <div style="width: 76px; height: 76px; background: #ECFDF5; color: #10B981; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 38px; margin: 0 auto 20px; border: 2px solid #A7F3D0;">
                ✓
            </div>
            <span class="badge badge-success" style="margin-bottom: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Thanh Toán Trực Tuyến Thành Công</span>
            <h1 style="font-size: 28px; color: var(--primary); margin-bottom: 12px;">Xác Nhận Đặt Phòng Thành Công!</h1>
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 28px; line-height: 1.6;">
                Cảm ơn quý khách <strong><?= htmlspecialchars($booking['customer_name'] ?? 'Quý khách') ?></strong> đã tin tưởng lựa chọn Hotel Manager. Đơn đặt phòng của quý khách đã được chuyển sang trạng thái <strong>Đã xác nhận & Đã thanh toán</strong>.
            </p>

            <div style="background: var(--surface-dim); border-radius: var(--radius-md); padding: 24px; text-align: left; margin-bottom: 32px; font-size: 14px; display: flex; flex-direction: column; gap: 12px; border: 1px solid var(--border);">
                <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed var(--border); padding-bottom: 10px;">
                    <span style="color: var(--text-muted);">Mã đặt phòng:</span>
                    <strong style="color: var(--primary); font-size: 16px;"><?= htmlspecialchars($bookingCode) ?></strong>
                </div>

                <?php if (!empty($booking['hotel_name'])): ?>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Khách sạn:</span>
                    <strong><?= htmlspecialchars($booking['hotel_name']) ?></strong>
                </div>
                <?php endif; ?>

                <?php if (!empty($booking['room_type_name'])): ?>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Hạng phòng:</span>
                    <span><?= htmlspecialchars($booking['room_type_name']) ?></span>
                </div>
                <?php endif; ?>

                <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed var(--border); padding-bottom: 10px;">
                    <span style="color: var(--text-muted);">Số tiền thanh toán:</span>
                    <strong style="color: var(--secondary); font-size: 17px;"><?= Helper::formatVND($amount) ?></strong>
                </div>

                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Phương thức thanh toán:</span>
                    <span>Cổng VNPay (<?= htmlspecialchars(strtoupper($bankCode ?: 'Sandbox')) ?>)</span>
                </div>

                <?php if (!empty($transactionNo)): ?>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Mã giao dịch VNPay:</span>
                    <code style="background: var(--surface); padding: 2px 6px; border-radius: 4px; font-size: 13px;"><?= htmlspecialchars($transactionNo) ?></code>
                </div>
                <?php endif; ?>

                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Thời gian giao dịch:</span>
                    <span><?= htmlspecialchars($formattedPayDate) ?></span>
                </div>

                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Trạng thái giao dịch:</span>
                    <span style="color: #10B981; font-weight: 600;">Hợp lệ (Mã 00 - Thành công)</span>
                </div>
            </div>

            <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                <a href="<?= $baseUrl ?>profile" class="btn btn-primary" style="padding: 12px 24px;">Xem Lịch Sử Đặt Phòng</a>
                <a href="<?= $baseUrl ?>home" class="btn btn-outline" style="padding: 12px 24px;">Về Trang Chủ</a>
            </div>
        <?php else: ?>
            <div style="width: 76px; height: 76px; background: #FEF2F2; color: #EF4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 38px; margin: 0 auto 20px; border: 2px solid #FECACA;">
                ✕
            </div>
            <span class="badge badge-danger" style="margin-bottom: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Giao Dịch Thất Bại</span>
            <h1 style="font-size: 28px; color: var(--primary); margin-bottom: 12px;">Thanh Toán Chưa Hoàn Tất</h1>
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 28px; line-height: 1.6;">
                <?= htmlspecialchars($message ?? 'Giao dịch bị hủy hoặc phát sinh sự cố trong quá trình kết nối tới ngân hàng.') ?>
            </p>

            <div style="background: var(--surface-dim); border-radius: var(--radius-md); padding: 20px; text-align: left; margin-bottom: 32px; font-size: 14px; display: flex; flex-direction: column; gap: 10px; border: 1px solid var(--border);">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Mã đơn phòng:</span>
                    <strong><?= htmlspecialchars($bookingCode) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Số tiền:</span>
                    <strong><?= Helper::formatVND($amount) ?></strong>
                </div>
                <?php if (!empty($responseCode)): ?>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Mã phản hồi VNPay:</span>
                    <span style="color: #EF4444; font-weight: 600;">Mã <?= htmlspecialchars($responseCode) ?></span>
                </div>
                <?php endif; ?>
            </div>

            <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                <a href="<?= $baseUrl ?>payment/create/<?= htmlspecialchars($bookingCode) ?>" class="btn btn-gold" style="padding: 12px 24px;">Thử Thanh Toán Lại Qua VNPay</a>
                <a href="<?= $baseUrl ?>home" class="btn btn-outline" style="padding: 12px 24px;">Về Trang Chủ</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
