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
    <title><?= htmlspecialchars($pageTitle ?? 'Bảng điều khiển Quản trị') ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>Public/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <?php require_once __DIR__ . '/Layout/Sidebar.php'; ?>

    <div class="admin-main">
        <?php require_once __DIR__ . '/Layout/Topbar.php'; ?>

        <div class="admin-content">
            <!-- FLASH MESSAGES -->
            <?php if ($msg = \Core\Session::getFlash('success')): ?>
                <div style="background: #ECFDF5; color: #065F46; padding: 14px 20px; border-radius: 8px; margin-bottom: 24px; border: 1px solid #A7F3D0; font-weight: 500;">
                    <?= htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>

            <!-- STATS KPI -->
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-label">Tổng Doanh Thu</span>
                    <div class="stat-value" style="color: var(--admin-gold);"><?= Helper::formatVND($stats['total_revenue']) ?></div>
                    <span class="stat-desc">Đã đối soát thành công qua VNPay &amp; Tiền mặt</span>
                </div>

                <div class="stat-card">
                    <span class="stat-label">Tỷ Lệ Lấp Đầy Phòng</span>
                    <div class="stat-value"><?= $stats['occupancy_rate'] ?>%</div>
                    <span class="stat-desc"><?= $stats['occupied_rooms'] ?> / <?= $stats['total_rooms'] ?> phòng đang có khách</span>
                </div>

                <div class="stat-card">
                    <span class="stat-label">Tổng Đơn Đặt Phòng</span>
                    <div class="stat-value"><?= $stats['total_bookings'] ?></div>
                    <span class="stat-desc">Toàn bộ lượt đặt trên hệ thống</span>
                </div>

                <div class="stat-card">
                    <span class="stat-label">Phòng Sẵn Sàng (Trống)</span>
                    <div class="stat-value" style="color: var(--admin-success);"><?= $stats['total_rooms'] - $stats['occupied_rooms'] ?></div>
                    <span class="stat-desc">Sẵn sàng phục vụ khách mới</span>
                </div>
            </div>

            <!-- SƠ ĐỒ BUỒNG PHÒNG THỜI GIAN THỰC (PREVIEW) -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Sơ Đồ Tình Trạng Buồng Phòng Thời Gian Thực</h3>
                    <a href="<?= $baseUrl ?>adminRoom" class="btn-admin btn-admin-gold">Quản Lý Toàn Bộ Phòng &rarr;</a>
                </div>

                <div class="room-matrix-grid">
                    <?php foreach (array_slice($rooms, 0, 10) as $rm): ?>
                        <div class="room-cell status-<?= htmlspecialchars($rm['status']) ?>">
                            <div class="room-cell-header">
                                <span class="room-cell-num">P. <?= htmlspecialchars($rm['room_number']) ?></span>
                                <span class="badge-status <?= htmlspecialchars($rm['status']) ?>">
                                    <?= Helper::translateStatus($rm['status']) ?>
                                </span>
                            </div>
                            <span class="room-cell-type"><?= htmlspecialchars($rm['room_type_name']) ?></span>
                            <span style="font-size: 11px; color: var(--admin-text-muted);">Tầng <?= htmlspecialchars($rm['floor']) ?> &bull; <?= htmlspecialchars($rm['hotel_name']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- DANH SÁCH ĐƠN ĐẶT PHÒNG GẦN ĐÂY -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Đơn Đặt Phòng Mới Nhất</h3>
                    <a href="<?= $baseUrl ?>adminBooking" class="btn-admin btn-admin-outline">Xem Tất Cả Đơn &rarr;</a>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Mã Đơn</th>
                                <th>Khách Hàng</th>
                                <th>Loại Phòng</th>
                                <th>Số Phòng</th>
                                <th>Lịch Trình</th>
                                <th>Tổng Tiền</th>
                                <th>Thanh Toán</th>
                                <th>Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentBookings)): ?>
                                <tr><td colspan="8" style="text-align: center; color: var(--admin-text-muted);">Chưa có đơn đặt phòng nào.</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentBookings as $b): ?>
                                    <tr>
                                        <td><strong>#<?= htmlspecialchars($b['booking_code']) ?></strong></td>
                                        <td>
                                            <?= htmlspecialchars($b['customer_name']) ?><br>
                                            <span style="font-size: 12px; color: var(--admin-text-muted);"><?= htmlspecialchars($b['customer_phone']) ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($b['room_type_name']) ?></td>
                                        <td><strong><?= htmlspecialchars($b['room_number'] ?? 'Chưa gán') ?></strong></td>
                                        <td><?= Helper::formatDate($b['check_in']) ?> &rarr; <?= Helper::formatDate($b['check_out']) ?></td>
                                        <td style="font-weight: 700; color: var(--admin-gold);"><?= Helper::formatVND($b['total_amount']) ?></td>
                                        <td><span class="badge-status <?= htmlspecialchars($b['payment_status']) ?>"><?= Helper::translateStatus($b['payment_status']) ?></span></td>
                                        <td><span class="badge-status <?= htmlspecialchars($b['booking_status']) ?>"><?= Helper::translateStatus($b['booking_status']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
