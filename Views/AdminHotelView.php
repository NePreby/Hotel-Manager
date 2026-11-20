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
    <title><?= htmlspecialchars($pageTitle ?? 'Cấu hình Khách sạn | Hotel Manager Admin') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>Public/css/admin.css">
    <style>
        .hotel-settings-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 24px;
        }
        @media (max-width: 992px) {
            .hotel-settings-grid {
                grid-template-columns: 1fr;
            }
        }
        .form-label-admin {
            font-size: 12px; font-weight: 700; color: var(--admin-text-muted);
            display: block; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.04em;
        }
        .form-control-admin {
            width: 100%; padding: 10px 14px; border: 1px solid var(--admin-border);
            border-radius: 8px; font-family: inherit; font-size: 14px; background: #FFFFFF;
        }
        .form-control-admin:focus { outline: none; border-color: var(--admin-gold); box-shadow: 0 0 0 3px rgba(197, 160, 89, 0.15); }
    </style>
</head>
<body>
<div class="admin-layout">
    <?php require_once __DIR__ . '/Layout/Sidebar.php'; ?>

    <div class="admin-main">
        <?php require_once __DIR__ . '/Layout/Topbar.php'; ?>

        <div class="admin-content">
            <!-- FLASH MESSAGES -->
            <?php if ($msg = \Core\Session::getFlash('success')): ?>
                <div style="background: #ECFDF5; color: #065F46; padding: 14px 20px; border-radius: 10px; margin-bottom: 24px; border: 1px solid #A7F3D0; font-weight: 600; display: flex; align-items: center; gap: 10px;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span><?= htmlspecialchars($msg) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($msg = \Core\Session::getFlash('error')): ?>
                <div style="background: #FEF2F2; color: #991B1B; padding: 14px 20px; border-radius: 10px; margin-bottom: 24px; border: 1px solid #FECACA; font-weight: 600; display: flex; align-items: center; gap: 10px;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span><?= htmlspecialchars($msg) ?></span>
                </div>
            <?php endif; ?>

            <div class="hotel-settings-grid">
                <!-- FORM CẬP NHẬT THÔNG TIN HOTEL MANAGER -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Cấu Hình Thông Tin Khách Sạn Hotel Manager</h3>
                            <p style="font-size: 13px; color: var(--admin-text-muted); margin-top: 4px;">Thông tin khách sạn được hiển thị trực tiếp trên Banner Trang chủ, Header, Footer và Phiếu xác nhận đặt phòng.</p>
                        </div>
                    </div>

                    <form action="<?= $baseUrl ?>adminHotel/update" method="POST" style="display: flex; flex-direction: column; gap: 18px;">
                        <div>
                            <label class="form-label-admin">Tên Khách Sạn / Khu Nghỉ Dưỡng *</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($hotel['name'] ?? 'Hotel Manager') ?>" required class="form-control-admin">
                        </div>

                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 14px;">
                            <div>
                                <label class="form-label-admin">Địa Chỉ Khách Sạn *</label>
                                <input type="text" name="address" value="<?= htmlspecialchars($hotel['address'] ?? '') ?>" required class="form-control-admin">
                            </div>
                            <div>
                                <label class="form-label-admin">Tỉnh / Thành Phố</label>
                                <input type="text" name="city" value="<?= htmlspecialchars($hotel['city'] ?? 'Đà Nẵng') ?>" required class="form-control-admin">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px;">
                            <div>
                                <label class="form-label-admin">Hotline Đặt Phòng</label>
                                <input type="text" name="phone" value="<?= htmlspecialchars($hotel['phone'] ?? '1800 8899') ?>" class="form-control-admin">
                            </div>
                            <div>
                                <label class="form-label-admin">Email Lễ Tân</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($hotel['email'] ?? 'concierge@hotelmanager.com') ?>" class="form-control-admin">
                            </div>
                            <div>
                                <label class="form-label-admin">Tiêu Chuẩn Sao</label>
                                <select name="star_rating" class="form-control-admin">
                                    <option value="5" <?= ($hotel['star_rating'] == 5) ? 'selected' : '' ?>>5 Sao Quốc Tế (★★★★★)</option>
                                    <option value="4" <?= ($hotel['star_rating'] == 4) ? 'selected' : '' ?>>4 Sao Cao Cấp (★★★★)</option>
                                    <option value="3" <?= ($hotel['star_rating'] == 3) ? 'selected' : '' ?>>3 Sao (★★★)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="form-label-admin">Link Ảnh Đại Diện / Bìa Khách Sạn (URL)</label>
                            <input type="url" name="thumbnail" value="<?= htmlspecialchars($hotel['thumbnail'] ?? '') ?>" class="form-control-admin" placeholder="https://images.unsplash.com/photo-...">
                        </div>

                        <div>
                            <label class="form-label-admin">Mô Tả &amp; Giới Thiệu Khách Sạn</label>
                            <textarea name="description" rows="5" class="form-control-admin" placeholder="Giới thiệu không gian kiến trúc, dịch vụ và trải nghiệm nghỉ dưỡng..."><?= htmlspecialchars($hotel['description'] ?? '') ?></textarea>
                        </div>

                        <div style="text-align: right; margin-top: 10px;">
                            <button type="submit" class="btn-admin btn-admin-gold" style="padding: 12px 32px; font-size: 14px; font-weight: 700;">
                                Lưu Thay Đổi Cấu Hình
                            </button>
                        </div>
                    </form>
                </div>

                <!-- PREVIEW CARD TRỰC QUAN -->
                <div>
                    <div class="card" style="padding: 0; overflow: hidden;">
                        <div style="position: relative; height: 180px; background: #0F172A;">
                            <img src="<?= htmlspecialchars($hotel['thumbnail'] ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1200') ?>" alt="Hotel Cover" style="width: 100%; height: 100%; object-fit: cover;">
                            <span style="position: absolute; top: 12px; right: 12px; background: rgba(15, 23, 42, 0.85); color: #F59E0B; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; letter-spacing: 1px;">
                                <?= str_repeat('★', (int)($hotel['star_rating'] ?? 5)) ?>
                            </span>
                        </div>
                        <div style="padding: 20px;">
                            <h3 style="font-size: 18px; font-weight: 700; color: var(--admin-navy); margin-bottom: 6px;">
                                <?= htmlspecialchars($hotel['name'] ?? 'Hotel Manager') ?>
                            </h3>
                            <p style="font-size: 12.5px; color: var(--admin-text-muted); line-height: 1.5; margin-bottom: 14px;">
                                <?= htmlspecialchars($hotel['description'] ?? '') ?>
                            </p>

                            <div style="border-top: 1px solid var(--admin-border); padding-top: 14px; font-size: 12px; display: flex; flex-direction: column; gap: 8px;">
                                <div style="display: flex; gap: 8px; color: var(--admin-text);">
                                    <strong style="color: var(--admin-navy);">Địa chỉ:</strong>
                                    <span><?= htmlspecialchars($hotel['address'] ?? '') ?>, <?= htmlspecialchars($hotel['city'] ?? '') ?></span>
                                </div>
                                <div style="display: flex; gap: 8px; color: var(--admin-text);">
                                    <strong style="color: var(--admin-navy);">Hotline:</strong>
                                    <span><?= htmlspecialchars($hotel['phone'] ?? '') ?></span>
                                </div>
                                <div style="display: flex; gap: 8px; color: var(--admin-text);">
                                    <strong style="color: var(--admin-navy);">Email:</strong>
                                    <span><?= htmlspecialchars($hotel['email'] ?? '') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
