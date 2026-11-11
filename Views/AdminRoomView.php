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
    <title><?= htmlspecialchars($pageTitle ?? 'Sơ đồ Buồng phòng') ?></title>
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

            <!-- THÊM PHÒNG MỚI (FORM) -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Thêm Phòng Vật Lý Mới Vào Hệ Thống</h3>
                </div>
                <form action="<?= $baseUrl ?>adminRoom/store" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) auto; gap: 16px; align-items: flex-end;">
                    <div>
                        <label style="font-size: 11px; font-weight: 700; color: var(--admin-text-muted); display: block; margin-bottom: 6px; text-transform: uppercase;">Hạng Phòng &amp; Khách Sạn</label>
                        <select name="room_type_id" required style="width: 100%; padding: 10px; border: 1px solid var(--admin-border); border-radius: 8px; font-family: inherit;">
                            <?php foreach ($roomTypes as $rt): ?>
                                <option value="<?= $rt['id'] ?>"><?= htmlspecialchars($rt['name']) ?> (<?= htmlspecialchars($rt['hotel_name']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 11px; font-weight: 700; color: var(--admin-text-muted); display: block; margin-bottom: 6px; text-transform: uppercase;">Số Phòng (Mã Buồng)</label>
                        <input type="text" name="room_number" required placeholder="Ví dụ: P.205" style="width: 100%; padding: 10px; border: 1px solid var(--admin-border); border-radius: 8px; font-family: inherit;">
                    </div>

                    <div>
                        <label style="font-size: 11px; font-weight: 700; color: var(--admin-text-muted); display: block; margin-bottom: 6px; text-transform: uppercase;">Tầng</label>
                        <input type="number" name="floor" value="1" min="1" max="50" required style="width: 100%; padding: 10px; border: 1px solid var(--admin-border); border-radius: 8px; font-family: inherit;">
                    </div>

                    <div>
                        <label style="font-size: 11px; font-weight: 700; color: var(--admin-text-muted); display: block; margin-bottom: 6px; text-transform: uppercase;">Trạng Thái Ban Đầu</label>
                        <select name="status" style="width: 100%; padding: 10px; border: 1px solid var(--admin-border); border-radius: 8px; font-family: inherit;">
                            <option value="available">Trống (Sẵn sàng)</option>
                            <option value="cleaning">Đang dọn dẹp</option>
                            <option value="maintenance">Bảo trì</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-admin btn-admin-primary" style="height: 42px; padding: 0 24px;">+ Thêm Phòng</button>
                </form>
            </div>

            <!-- MA TRẬN SƠ ĐỒ BUỒNG PHÒNG -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Sơ Đồ Buồng Phòng &amp; Cập Nhật Trực Tiếp</h3>
                        <p style="font-size: 13px; color: var(--admin-text-muted); margin-top: 4px;">Tổng cộng <?= count($rooms) ?> buồng phòng trên toàn hệ thống 20 khu nghỉ dưỡng.</p>
                    </div>

                    <!-- CHÚ THÍCH MÀU TRẠNG THÁI -->
                    <div style="display: flex; gap: 16px; font-size: 12px; flex-wrap: wrap;">
                        <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #D1FAE5; border: 1px solid #10B981; border-radius: 3px;"></span> Trống (Available)</span>
                        <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #FEE2E2; border: 1px solid #EF4444; border-radius: 3px;"></span> Có khách (Occupied)</span>
                        <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #FEF3C7; border: 1px solid #F59E0B; border-radius: 3px;"></span> Dọn dẹp (Cleaning)</span>
                        <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #E2E8F0; border: 1px solid #64748B; border-radius: 3px;"></span> Bảo trì (Maintenance)</span>
                    </div>
                </div>

                <!-- BỘ LỌC NHANH KHÁCH SẠN -->
                <div style="display: flex; gap: 12px; margin-bottom: 20px; align-items: center;">
                    <span style="font-size: 13px; font-weight: 600; color: var(--admin-navy);">Lọc theo khách sạn:</span>
                    <select id="admin_hotel_filter" style="padding: 8px 12px; border: 1px solid var(--admin-border); border-radius: 6px; font-size: 13px;">
                        <option value="all">Toàn bộ 20 khách sạn &amp; khu nghỉ dưỡng</option>
                        <?php foreach ($hotels as $h): ?>
                            <option value="<?= htmlspecialchars($h['name']) ?>"><?= htmlspecialchars($h['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="room-matrix-grid" id="admin_room_grid">
                    <?php foreach ($rooms as $rm): ?>
                        <div class="room-cell status-<?= htmlspecialchars($rm['status']) ?> admin-room-item" data-hotel="<?= htmlspecialchars($rm['hotel_name']) ?>">
                            <div class="room-cell-header">
                                <span class="room-cell-num">P. <?= htmlspecialchars($rm['room_number']) ?></span>
                                <span class="badge-status <?= htmlspecialchars($rm['status']) ?>">
                                    <?= Helper::translateStatus($rm['status']) ?>
                                </span>
                            </div>
                            <span class="room-cell-type"><?= htmlspecialchars($rm['room_type_name']) ?></span>
                            <span style="font-size: 11px; color: var(--admin-text-muted);">
                                Tầng <?= htmlspecialchars($rm['floor']) ?> &bull; <?= htmlspecialchars($rm['hotel_name']) ?>
                            </span>

                            <!-- FORM CẬP NHẬT TRẠNG THÁI NHANH -->
                            <form action="<?= $baseUrl ?>adminRoom/update_status" method="POST" style="margin-top: 8px;">
                                <input type="hidden" name="room_id" value="<?= $rm['id'] ?>">
                                <select name="status" onchange="this.form.submit()" style="width: 100%; padding: 6px 8px; font-size: 11px; border: 1px solid var(--admin-border); border-radius: 6px; background: #FFFFFF; font-family: inherit; font-weight: 500;">
                                    <option value="available" <?= ($rm['status'] === 'available') ? 'selected' : '' ?>>Đổi sang: Trống</option>
                                    <option value="occupied" <?= ($rm['status'] === 'occupied') ? 'selected' : '' ?>>Đổi sang: Có khách</option>
                                    <option value="cleaning" <?= ($rm['status'] === 'cleaning') ? 'selected' : '' ?>>Đổi sang: Dọn dẹp</option>
                                    <option value="maintenance" <?= ($rm['status'] === 'maintenance') ? 'selected' : '' ?>>Đổi sang: Bảo trì</option>
                                </select>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterSelect = document.getElementById('admin_hotel_filter');
    const roomItems = document.querySelectorAll('.admin-room-item');
    if (filterSelect) {
        filterSelect.addEventListener('change', () => {
            const val = filterSelect.value;
            roomItems.forEach(item => {
                if (val === 'all' || item.getAttribute('data-hotel') === val) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
});
</script>
</body>
</html>
