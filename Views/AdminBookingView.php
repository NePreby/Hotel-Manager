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
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý Đặt phòng') ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>Public/css/admin.css">
</head>
<body>
<div class="admin-layout">
    <?php require_once __DIR__ . '/Layout/Sidebar.php'; ?>

    <div class="admin-main">
        <?php require_once __DIR__ . '/Layout/Topbar.php'; ?>

        <div class="admin-content">
            <?php if ($msg = \Core\Session::getFlash('success')): ?>
                <div style="background: #ECFDF5; color: #065F46; padding: 14px 20px; border-radius: 8px; margin-bottom: 24px; border: 1px solid #A7F3D0; font-weight: 500;">
                    <?= htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>

            <!-- TABS LỌC TRẠNG THÁI -->
            <div style="display: flex; gap: 8px; margin-bottom: 24px; overflow-x: auto; padding-bottom: 4px;">
                <a href="<?= $baseUrl ?>adminBooking" class="btn-admin <?= empty($currentStatus) ? 'btn-admin-primary' : 'btn-admin-outline' ?>">Tất Cả Đơn</a>
                <a href="<?= $baseUrl ?>adminBooking?status=pending" class="btn-admin <?= ($currentStatus === 'pending') ? 'btn-admin-primary' : 'btn-admin-outline' ?>">Chờ Xử Lý</a>
                <a href="<?= $baseUrl ?>adminBooking?status=confirmed" class="btn-admin <?= ($currentStatus === 'confirmed') ? 'btn-admin-primary' : 'btn-admin-outline' ?>">Đã Xác Nhận</a>
                <a href="<?= $baseUrl ?>adminBooking?status=checked_in" class="btn-admin <?= ($currentStatus === 'checked_in') ? 'btn-admin-primary' : 'btn-admin-outline' ?>">Đang Ở (Checked-in)</a>
                <a href="<?= $baseUrl ?>adminBooking?status=checked_out" class="btn-admin <?= ($currentStatus === 'checked_out') ? 'btn-admin-primary' : 'btn-admin-outline' ?>">Đã Trả Phòng (Checked-out)</a>
                <a href="<?= $baseUrl ?>adminBooking?status=cancelled" class="btn-admin <?= ($currentStatus === 'cancelled') ? 'btn-admin-primary' : 'btn-admin-outline' ?>">Đã Hủy</a>
            </div>

            <!-- BẢNG DANH SÁCH ĐƠN ĐẶT PHÒNG -->
            <div class="card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Mã Đơn</th>
                                <th>Khách Hàng</th>
                                <th>Loại Phòng &amp; KS</th>
                                <th>Phòng Gán</th>
                                <th>Thời Gian Lưu Trú</th>
                                <th>Tổng Tiền</th>
                                <th>Thanh Toán</th>
                                <th>Trạng Thái</th>
                                <th>Thao Tác Nghiệp Vụ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($bookings)): ?>
                                <tr><td colspan="9" style="text-align: center; color: var(--admin-text-muted);">Không có đơn đặt phòng nào theo tiêu chí này.</td></tr>
                            <?php else: ?>
                                <?php foreach ($bookings as $b): ?>
                                    <tr>
                                        <td><strong>#<?= htmlspecialchars($b['booking_code']) ?></strong></td>
                                        <td>
                                            <strong><?= htmlspecialchars($b['customer_name']) ?></strong><br>
                                            <span style="font-size: 12px; color: var(--admin-text-muted);"><?= htmlspecialchars($b['customer_phone']) ?></span>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($b['room_type_name']) ?><br>
                                            <span style="font-size: 11px; color: var(--admin-text-muted);"><?= htmlspecialchars($b['hotel_name']) ?></span>
                                        </td>
                                        <td>
                                            <?php if (!empty($b['room_number'])): ?>
                                                <span style="background: #E0E7FF; color: #3730A3; font-weight: 700; padding: 2px 8px; border-radius: 4px;">
                                                    P. <?= htmlspecialchars($b['room_number']) ?>
                                                </span>
                                            <?php else: ?>
                                                <!-- FORM GÁN PHÒNG NHANH -->
                                                <form action="<?= $baseUrl ?>adminBooking/assign_room" method="POST" style="display: flex; gap: 4px;">
                                                    <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                                    <select name="room_id" style="font-size: 11px; padding: 2px 4px; border: 1px solid var(--admin-border); border-radius: 4px;">
                                                        <option value="">Chọn phòng</option>
                                                        <?php foreach ($availableRooms as $rm): ?>
                                                            <?php if ($rm['room_type_id'] == $b['room_type_id']): ?>
                                                                <option value="<?= $rm['id'] ?>"><?= htmlspecialchars($rm['room_number']) ?> (<?= $rm['status'] ?>)</option>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <button type="submit" class="btn-admin btn-admin-gold" style="padding: 2px 6px; font-size: 10px;">Gán</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= Helper::formatDate($b['check_in']) ?> &rarr; <?= Helper::formatDate($b['check_out']) ?><br>
                                            <span style="font-size: 11px; color: var(--admin-text-muted);">(<?= $b['nights'] ?> đêm)</span>
                                        </td>
                                        <td style="font-weight: 700; color: var(--admin-gold);"><?= Helper::formatVND($b['total_amount']) ?></td>
                                        <td><span class="badge-status <?= htmlspecialchars($b['payment_status']) ?>"><?= Helper::translateStatus($b['payment_status']) ?></span></td>
                                        <td><span class="badge-status <?= htmlspecialchars($b['booking_status']) ?>"><?= Helper::translateStatus($b['booking_status']) ?></span></td>
                                        <td>
                                            <form action="<?= $baseUrl ?>adminBooking/update_status" method="POST" style="display: flex; gap: 4px;">
                                                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                                
                                                <?php if ($b['booking_status'] === 'pending'): ?>
                                                    <button type="submit" name="status" value="confirmed" class="btn-admin btn-admin-primary" style="padding: 4px 8px; font-size: 11px;">Duyệt Đơn</button>
                                                <?php elseif ($b['booking_status'] === 'confirmed'): ?>
                                                    <button type="submit" name="status" value="checked_in" class="btn-admin btn-admin-gold" style="padding: 4px 8px; font-size: 11px;">Nhận Phòng</button>
                                                <?php elseif ($b['booking_status'] === 'checked_in'): ?>
                                                    <button type="submit" name="status" value="checked_out" class="btn-admin btn-admin-outline" style="padding: 4px 8px; font-size: 11px;">Trả Phòng</button>
                                                <?php endif; ?>

                                                <?php if (!in_array($b['booking_status'], ['checked_out', 'cancelled'])): ?>
                                                    <button type="submit" name="status" value="cancelled" class="btn-admin btn-admin-outline" 
                                                            onclick="return confirm('Bạn có chắc muốn hủy đơn này?');"
                                                            style="color: var(--admin-danger); border-color: #FECACA; padding: 4px 8px; font-size: 11px;">Hủy</button>
                                                <?php endif; ?>
                                            </form>
                                        </td>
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
