<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Báo cáo Doanh thu & Tài chính') ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>Public/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <?php require_once __DIR__ . '/Layout/Sidebar.php'; ?>

    <div class="admin-main">
        <?php require_once __DIR__ . '/Layout/Topbar.php'; ?>

        <div class="admin-content">
            <!-- TỔNG KẾT CHỈ SỐ -->
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-label">Tổng Doanh Thu Thực Nhận</span>
                    <div class="stat-value" style="color: var(--admin-gold);"><?= Helper::formatVND($stats['total_revenue']) ?></div>
                    <span class="stat-desc">Đã đối soát qua VNPay &amp; Tiền mặt</span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Tỷ Lệ Lấp Đầy Buồng Phòng</span>
                    <div class="stat-value"><?= $stats['occupancy_rate'] ?>%</div>
                    <span class="stat-desc">RevPAR ước tính đạt mức cao</span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Tổng Giao Dịch Ghi Nhận</span>
                    <div class="stat-value"><?= count($recentPayments) ?></div>
                    <span class="stat-desc">Bao gồm thanh toán online &amp; offline</span>
                </div>
            </div>

            <!-- BÁO CÁO DOANH THU THEO THÁNG -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Báo Cáo Doanh Thu Theo Tháng (Năm <?= date('Y') ?>)</h3>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Tháng</th>
                                <th>Tổng Doanh Thu</th>
                                <th>Tỷ Trọng (%)</th>
                                <th>Đánh Giá Hiệu Suất</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($monthlyRevenue)): ?>
                                <tr><td colspan="4" style="text-align: center; color: var(--admin-text-muted);">Chưa có dữ liệu thống kê tháng nào trong năm nay.</td></tr>
                            <?php else: ?>
                                <?php foreach ($monthlyRevenue as $m): 
                                    $percent = ($stats['total_revenue'] > 0) ? round(($m['revenue'] / $stats['total_revenue']) * 100, 1) : 0;
                                ?>
                                    <tr>
                                        <td><strong>Tháng <?= $m['month'] ?> / <?= date('Y') ?></strong></td>
                                        <td style="font-weight: 700; color: var(--admin-gold);"><?= Helper::formatVND($m['revenue']) ?></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <div style="width: 100px; height: 8px; background: #E2E8F0; border-radius: 4px; overflow: hidden;">
                                                    <div style="width: <?= $percent ?>%; height: 100%; background: var(--admin-gold);"></div>
                                                </div>
                                                <span><?= $percent ?>%</span>
                                            </div>
                                        </td>
                                        <td><span class="badge-status confirmed">Tăng trưởng ổn định</span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- NHẬT KÝ THANH TOÁN GẦN ĐÂY -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Nhật Ký Giao Dịch Thanh Toán (Audit Trail)</h3>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Mã GD</th>
                                <th>Mã Đơn Hàng</th>
                                <th>Khách Hàng</th>
                                <th>Cổng / Ngân Hàng</th>
                                <th>Số Tiền</th>
                                <th>Trạng Thái</th>
                                <th>Thời Gian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPayments as $p): ?>
                                <tr>
                                    <td><code><?= htmlspecialchars($p['transaction_id'] ?? 'N/A') ?></code></td>
                                    <td><strong>#<?= htmlspecialchars($p['booking_code']) ?></strong></td>
                                    <td><?= htmlspecialchars($p['customer_name']) ?></td>
                                    <td><?= htmlspecialchars(strtoupper($p['vnp_bank_code'] ?? $p['payment_method'])) ?></td>
                                    <td style="font-weight: 700;"><?= Helper::formatVND($p['amount']) ?></td>
                                    <td><span class="badge-status <?= htmlspecialchars($p['status']) ?>"><?= htmlspecialchars($p['status']) ?></span></td>
                                    <td><?= Helper::formatDate($p['created_at'], 'd/m/Y H:i') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
