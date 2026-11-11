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
    <title><?= htmlspecialchars($pageTitle ?? 'Kiểm duyệt Đánh giá') ?></title>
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

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Danh Sách Đánh Giá Của Khách Hàng (<?= count($reviews) ?>)</h3>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Khách Hàng</th>
                                <th>Loại Phòng</th>
                                <th>Điểm Đánh Giá</th>
                                <th>Tiêu Đề &amp; Nhận Xét</th>
                                <th>Ngày Gửi</th>
                                <th>Trạng Thái</th>
                                <th>Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reviews)): ?>
                                <tr><td colspan="7" style="text-align: center; color: var(--admin-text-muted);">Chưa có đánh giá nào.</td></tr>
                            <?php else: ?>
                                <?php foreach ($reviews as $rev): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($rev['user_name'] ?? 'Khách vãng lai') ?></strong></td>
                                        <td><?= htmlspecialchars($rev['room_type_name']) ?></td>
                                        <td>
                                            <span style="color: var(--admin-gold); font-weight: 700; font-size: 15px;">
                                                <?= str_repeat('★', (int)$rev['rating']) ?>
                                            </span>
                                            (<?= $rev['rating'] ?>/5)
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($rev['title'] ?? '') ?></strong><br>
                                            <p style="font-size: 13px; color: var(--admin-text-muted);"><?= htmlspecialchars($rev['comment']) ?></p>
                                        </td>
                                        <td><?= Helper::formatDate($rev['created_at']) ?></td>
                                        <td>
                                            <span class="badge-status <?= ($rev['status'] === 'approved') ? 'available' : 'cancelled' ?>">
                                                <?= ($rev['status'] === 'approved') ? 'Đã duyệt' : 'Đang ẩn' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form action="<?= $baseUrl ?>adminReview/toggle_status" method="POST">
                                                <input type="hidden" name="review_id" value="<?= $rev['id'] ?>">
                                                <?php if ($rev['status'] === 'approved'): ?>
                                                    <button type="submit" name="status" value="hidden" class="btn-admin btn-admin-outline" style="padding: 4px 8px; font-size: 11px;">Ẩn</button>
                                                <?php else: ?>
                                                    <button type="submit" name="status" value="approved" class="btn-admin btn-admin-primary" style="padding: 4px 8px; font-size: 11px;">Hiển Thị</button>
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
