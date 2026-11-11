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
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý Tài khoản') ?></title>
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

            <!-- BỘ LỌC VAI TRÒ -->
            <div style="display: flex; gap: 8px; margin-bottom: 24px;">
                <a href="<?= $baseUrl ?>adminUser" class="btn-admin <?= empty($currentRole) ? 'btn-admin-primary' : 'btn-admin-outline' ?>">Tất Cả (<?= count($users) ?>)</a>
                <a href="<?= $baseUrl ?>adminUser?role=customer" class="btn-admin <?= ($currentRole === 'customer') ? 'btn-admin-primary' : 'btn-admin-outline' ?>">Khách Hàng</a>
                <a href="<?= $baseUrl ?>adminUser?role=staff" class="btn-admin <?= ($currentRole === 'staff') ? 'btn-admin-primary' : 'btn-admin-outline' ?>">Nhân Viên Lễ Tân</a>
                <a href="<?= $baseUrl ?>adminUser?role=admin" class="btn-admin <?= ($currentRole === 'admin') ? 'btn-admin-primary' : 'btn-admin-outline' ?>">Quản Trị Viên</a>
            </div>

            <div class="card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Họ và Tên</th>
                                <th>Email</th>
                                <th>Số Điện Thoại</th>
                                <th>Vai Trò (Role)</th>
                                <th>Hạng Thẻ / Điểm</th>
                                <th>Trạng Thái</th>
                                <th>Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td>#<?= $u['id'] ?></td>
                                    <td><strong><?= htmlspecialchars($u['full_name']) ?></strong></td>
                                    <td><?= htmlspecialchars($u['email']) ?></td>
                                    <td><?= htmlspecialchars($u['phone'] ?? 'Chưa có') ?></td>
                                    <td>
                                        <span style="font-weight: 700; text-transform: uppercase; font-size: 11px;">
                                            <?= htmlspecialchars($u['role']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($u['membership_tier'] ?? 'Aura Classic') ?><br>
                                        <span style="font-size: 11px; color: var(--admin-text-muted);"><?= number_format($u['points'] ?? 0) ?> pts</span>
                                    </td>
                                    <td>
                                        <span class="badge-status <?= htmlspecialchars($u['status']) ?>">
                                            <?= ($u['status'] === 'active') ? 'Hoạt động' : 'Đã khóa' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form action="<?= $baseUrl ?>adminUser/toggle_status" method="POST">
                                            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                            <?php if ($u['status'] === 'active'): ?>
                                                <button type="submit" name="status" value="locked" class="btn-admin btn-admin-outline" 
                                                        onclick="return confirm('Khóa tài khoản này?');"
                                                        style="color: var(--admin-danger); border-color: #FECACA; padding: 4px 8px; font-size: 11px;">Khóa TK</button>
                                            <?php else: ?>
                                                <button type="submit" name="status" value="active" class="btn-admin btn-admin-primary" style="padding: 4px 8px; font-size: 11px;">Mở Khóa</button>
                                            <?php endif; ?>
                                        </form>
                                    </td>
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
