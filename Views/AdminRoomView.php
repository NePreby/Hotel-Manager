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
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý Phòng (VIP & Standard) | Hotel Manager Admin') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>Public/css/admin.css">
    <style>
        .badge-vip {
            background: #FEF3C7;
            color: #92400E;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            letter-spacing: 0.03em;
            border: 1px solid #FDE68A;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            white-space: nowrap;
            line-height: 1.2;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .badge-standard {
            background: #F1F5F9;
            color: #1E293B;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            letter-spacing: 0.03em;
            border: 1px solid #CBD5E1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            white-space: nowrap;
            line-height: 1.2;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .badge-floor {
            background: #F8FAFC;
            color: #334155;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 12px;
            border: 1px solid #E2E8F0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            line-height: 1.2;
        }
        .badge-code {
            background: #EFF6FF;
            color: #1D4ED8;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11.5px;
            letter-spacing: 0.04em;
            border: 1px solid #BFDBFE;
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
        }

        /* MODAL STYLES */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(5px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }
        .modal-overlay.open { display: flex; }
        .modal-box {
            background: #FFFFFF;
            width: 100%;
            max-width: 680px;
            border-radius: 14px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            animation: modalFadeIn 0.25s ease-out;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
        }
        .modal-box form {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-height: 0;
            overflow: hidden;
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-16px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-header {
            flex-shrink: 0;
            padding: 16px 24px;
            background: #F8FAFC;
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .modal-title { font-size: 17px; font-weight: 700; color: var(--admin-navy); }
        .modal-close-btn { background: none; border: none; font-size: 24px; color: var(--admin-text-muted); cursor: pointer; padding: 4px; line-height: 1; }
        .modal-close-btn:hover { color: var(--admin-danger); }
        .modal-body {
            padding: 20px 24px;
            overflow-y: auto;
            flex: 1;
            min-height: 0;
        }
        .modal-footer {
            flex-shrink: 0;
            padding: 14px 24px;
            background: #F8FAFC;
            border-top: 1px solid var(--admin-border);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.04);
            position: sticky;
            bottom: 0;
            z-index: 10;
        }
        .form-group-admin { margin-bottom: 16px; }
        .form-label-admin {
            font-size: 12px; font-weight: 700; color: var(--admin-text-muted);
            display: block; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.04em;
        }
        .form-control-admin {
            width: 100%; padding: 10px 14px; border: 1px solid var(--admin-border);
            border-radius: 8px; font-family: inherit; font-size: 14px; background: #FFFFFF;
        }
        .form-control-admin:focus { outline: none; border-color: var(--admin-gold); box-shadow: 0 0 0 3px rgba(197, 160, 89, 0.15); }
        .btn-action-sm {
            padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 6px;
            cursor: pointer; border: none; display: inline-flex; align-items: center; gap: 4px; font-family: inherit;
        }
        .btn-action-edit { background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; }
        .btn-action-gallery { background: #E0E7FF; color: #3730A3; border: 1px solid #C7D2FE; }
        .btn-action-delete { background: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; }

        /* GALLERY THUMBNAIL GRID */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }
        .gallery-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid var(--admin-border);
            aspect-ratio: 4/3;
            background: #F1F5F9;
        }
        .gallery-item.is-primary {
            border-color: var(--admin-gold);
            box-shadow: 0 0 0 2px var(--admin-gold);
        }
        .gallery-img { width: 100%; height: 100%; object-fit: cover; }
        .gallery-actions {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            background: rgba(15, 23, 42, 0.85);
            display: flex;
            justify-content: space-between;
            padding: 4px 6px;
        }
    </style>
</head>
<body>
<div class="admin-layout">
    <?php require_once __DIR__ . '/Layout/Sidebar.php'; ?>

    <div class="admin-main">
        <?php require_once __DIR__ . '/Layout/Topbar.php'; ?>

        <div class="admin-content">
            <!-- FLASH NOTIFICATIONS -->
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

            <!-- HEADER TIÊU ĐỀ & NÚT HÀNH ĐỘNG -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
                <div>
                    <h2 style="font-size: 24px; font-weight: 800; color: var(--admin-navy);">Quản Lý Phòng - Khách Sạn Hotel Manager</h2>
                    <p style="font-size: 13.5px; color: var(--admin-text-muted); margin-top: 4px;">
                        Quản lý 2 hạng phòng chuẩn mực (VIP &amp; Standard), cấu hình giá, thư viện ảnh và danh mục buồng phòng vật lý.
                    </p>
                </div>

                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <button type="button" class="btn-admin btn-admin-gold" id="btnOpenAddRoomModal" style="padding: 10px 20px; font-size: 13.5px; font-weight: 700; box-shadow: 0 4px 12px rgba(197, 160, 89, 0.25);">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        + Thêm Phòng Mới
                    </button>

                    <a href="<?= $baseUrl ?>adminHousekeeping" class="btn-admin btn-admin-primary" style="padding: 10px 18px; font-size: 13px;">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        Sơ Đồ Buồng Phòng &rarr;
                    </a>
                </div>
            </div>



            <!-- FORM THÊM PHÒNG ĐÃ CHUYỂN THÀNH POPUP NỔI #addRoomModal -->

            <!-- BỘ LỌC VÀ BẢNG DANH SÁCH -->
            <div class="card" style="margin-bottom: 20px; padding: 16px 20px;">
                <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap; justify-content: space-between;">
                    <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                        <span style="font-size: 13px; font-weight: 700; color: var(--admin-navy);">Hạng phòng:</span>
                        <select id="admin_roomtype_filter" class="form-control-admin" style="width: auto; padding: 8px 12px;">
                            <option value="all">Tất cả (VIP &amp; Standard)</option>
                            <option value="VIP">Hạng VIP</option>
                            <option value="Standard">Hạng Standard</option>
                        </select>

                        <span style="font-size: 13px; font-weight: 700; color: var(--admin-navy); margin-left: 8px;">Tầng:</span>
                        <select id="admin_floor_filter" class="form-control-admin" style="width: auto; padding: 8px 12px;">
                            <option value="all">Tất cả các tầng</option>
                            <?php foreach ($floors as $f): ?>
                                <option value="<?= $f ?>">Tầng <?= $f ?></option>
                            <?php endforeach; ?>
                        </select>

                        <span style="font-size: 13px; font-weight: 700; color: var(--admin-navy); margin-left: 8px;">Tìm số phòng:</span>
                        <input type="text" id="admin_room_search" placeholder="Nhập mã phòng hoặc số phòng..." class="form-control-admin" style="width: 220px; padding: 8px 12px;">
                    </div>

                    <div style="font-size: 13px; color: var(--admin-text-muted);">
                        Tổng số buồng phòng Hotel Manager: <strong style="color: var(--admin-navy); font-size: 15px;"><?= count($rooms) ?></strong> phòng
                    </div>
                </div>
            </div>

            <!-- BẢNG DANH SÁCH CHI TIẾT -->
            <div class="card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 70px;">Ảnh</th>
                                <th style="min-width: 150px;">Tên Phòng &amp; Số Phòng</th>
                                <th style="white-space: nowrap; width: 125px; text-align: center;">Hạng Phòng</th>
                                <th style="white-space: nowrap; width: 90px; text-align: center;">Tầng</th>
                                <th style="white-space: nowrap; width: 105px; text-align: center;">Sức Chứa</th>
                                <th style="min-width: 135px;">Bảng Giá</th>
                                <th style="min-width: 135px;">Chi Tiết Không Gian</th>
                                <th style="white-space: nowrap; width: 130px; text-align: center;">Trạng Thái</th>
                                <th>Ghi Chú</th>
                                <th style="text-align: right; white-space: nowrap; width: 130px;">Hành Động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rooms as $rm): ?>
                                <?php 
                                    $isVipRoom = ($rm['room_type_id'] == 1 || strtoupper($rm['room_type_name']) === 'VIP'); 
                                    $roomImg = !empty($rm['effective_image']) ? $rm['effective_image'] : ($rm['image_url'] ?? 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&auto=format&fit=crop&q=80');
                                    if (strpos($roomImg, 'http') !== 0) {
                                        $roomImg = $baseUrl . ltrim($roomImg, '/');
                                    }
                                    $roomPriceHour = $rm['effective_price_hour'] ?? 100000;
                                    $roomPriceOvernight = $rm['effective_price_overnight'] ?? 600000;
                                    $roomPriceDay = $rm['effective_price_day'] ?? 1200000;
                                    $roomGuests = $rm['effective_guests'] ?? $rm['max_guests'] ?? 2;
                                    $roomBed = $rm['effective_bed_type'] ?? $rm['bed_type'] ?? '';
                                    $roomView = $rm['effective_view_direction'] ?? $rm['view_direction'] ?? '';
                                    $roomSize = $rm['effective_size_m2'] ?? $rm['size_m2'] ?? '';
                                    $displayName = $rm['display_name'] ?? ('Phòng ' . $rm['room_number']);
                                ?>
                                <tr class="room-row-item" 
                                    data-roomtype="<?= htmlspecialchars($rm['room_type_name']) ?>" 
                                    data-floor="<?= htmlspecialchars($rm['floor']) ?>"
                                    data-room-number="<?= htmlspecialchars(strtolower($rm['room_number'])) ?>"
                                    data-room-code="<?= htmlspecialchars(strtolower($rm['room_code'] ?? '')) ?>">
                                    <td>
                                        <img src="<?= htmlspecialchars($roomImg) ?>" alt="Phòng <?= htmlspecialchars($rm['room_number']) ?>" style="width: 60px; height: 44px; object-fit: cover; border-radius: 6px; border: 1px solid var(--admin-border); background: #F1F5F9;">
                                    </td>
                                    <td>
                                        <strong style="font-size: 14.5px; color: var(--admin-navy); display: block;"><?= htmlspecialchars($displayName) ?></strong>
                                        <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px; flex-wrap: wrap;">
                                            <span class="badge-code" title="Mã phòng">🏷️ <?= htmlspecialchars($rm['room_code'] ?? ('RM-' . $rm['room_number'])) ?></span>
                                            <span style="font-size: 12px; color: var(--admin-gold); font-weight: 700;">Buồng: <?= htmlspecialchars($rm['room_number']) ?></span>
                                        </div>
                                    </td>
                                    <td style="white-space: nowrap; text-align: center;">
                                        <span class="<?= $isVipRoom ? 'badge-vip' : 'badge-standard' ?>">
                                            <?= $isVipRoom ? '★ VIP' : '✦ Standard' ?>
                                        </span>
                                    </td>
                                    <td style="white-space: nowrap; text-align: center;">
                                        <span class="badge-floor">Tầng <?= htmlspecialchars($rm['floor']) ?></span>
                                    </td>
                                    <td style="white-space: nowrap; text-align: center;">
                                        <span style="font-weight: 600; color: var(--admin-navy); font-size: 13px; display: inline-flex; align-items: center; justify-content: center; gap: 4px; white-space: nowrap;">
                                            👥 <?= htmlspecialchars($roomGuests) ?> khách
                                        </span>
                                    </td>
                                    <td>
                                        <div style="font-size: 12px; line-height: 1.6;">
                                            <div style="color: #0369A1; font-weight: 700;">⏱️ <?= Helper::formatVND($roomPriceHour) ?>/h</div>
                                            <div style="color: #4338CA; font-weight: 700;">🌙 <?= Helper::formatVND($roomPriceOvernight) ?>/đêm</div>
                                            <div style="color: #92400E; font-weight: 700;">☀️ <?= Helper::formatVND($roomPriceDay) ?>/ngày</div>
                                        </div>
                                    </td>
                                    <td style="font-size: 12.5px; color: var(--admin-text-muted); line-height: 1.4;">
                                        <?php if ($roomSize): ?><div>📐 <?= $roomSize ?> m²</div><?php endif; ?>
                                        <?php if ($roomBed): ?><div>🛏 <?= htmlspecialchars($roomBed) ?></div><?php endif; ?>
                                        <?php if ($roomView): ?><div>🌅 <?= htmlspecialchars($roomView) ?></div><?php endif; ?>
                                    </td>
                                    <td style="white-space: nowrap; text-align: center;">
                                        <span class="badge-status <?= htmlspecialchars($rm['status']) ?>">
                                            <?= Helper::translateStatus($rm['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span style="font-size: 13px; color: var(--admin-text-muted);"><?= !empty($rm['notes']) ? htmlspecialchars($rm['notes']) : '—' ?></span>
                                    </td>
                                    <td style="text-align: right; white-space: nowrap;">
                                        <!-- NÚT SỬA PHÒNG -->
                                        <button type="button" 
                                                class="btn-action-sm btn-action-edit btn-edit-room"
                                                data-id="<?= $rm['id'] ?>"
                                                data-code="<?= htmlspecialchars($rm['room_code'] ?? '') ?>"
                                                data-name="<?= htmlspecialchars($rm['name'] ?? '') ?>"
                                                data-number="<?= htmlspecialchars($rm['room_number']) ?>"
                                                data-type-id="<?= $rm['room_type_id'] ?>"
                                                data-floor="<?= $rm['floor'] ?>"
                                                data-guests="<?= $roomGuests ?>"
                                                data-price-hour="<?= $roomPriceHour ?>"
                                                data-price-overnight="<?= $roomPriceOvernight ?>"
                                                data-price-day="<?= $roomPriceDay ?>"
                                                data-bed="<?= htmlspecialchars($roomBed) ?>"
                                                data-size="<?= $roomSize ?>"
                                                data-view="<?= htmlspecialchars($roomView) ?>"
                                                data-image="<?= htmlspecialchars($rm['image_url'] ?? '') ?>"
                                                data-image-preview="<?= htmlspecialchars($roomImg) ?>"
                                                data-status="<?= htmlspecialchars($rm['status']) ?>"
                                                data-notes="<?= htmlspecialchars($rm['notes'] ?? '') ?>">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            Sửa
                                        </button>

                                        <!-- NÚT XÓA PHÒNG -->
                                        <form action="<?= $baseUrl ?>adminRoom/delete" method="POST" style="display: inline-block; margin-left: 6px;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa phòng <?= htmlspecialchars($rm['room_number']) ?> không?');">
                                            <input type="hidden" name="room_id" value="<?= $rm['id'] ?>">
                                            <button type="submit" class="btn-action-sm btn-action-delete">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Xóa
                                            </button>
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

<!-- MODAL: THÊM BUỒNG PHÒNG MỚI (POPUP NỔI GỌN GÀNG) -->
<div id="addRoomModal" class="modal-overlay">
    <div class="modal-box" style="max-width: 680px;">
        <div class="modal-header">
            <div>
                <h3 class="modal-title">+ Thêm Buồng Phòng Mới</h3>
                <p style="font-size: 12px; color: var(--admin-text-muted); margin-top: 2px;">Cấu hình buồng phòng vật lý và 3 mức giá linh hoạt.</p>
            </div>
            <button type="button" class="modal-close-btn" id="addRoomModalCloseBtn">&times;</button>
        </div>
        <form action="<?= $baseUrl ?>adminRoom/store" method="POST" enctype="multipart/form-data">
            <div class="modal-body">
                <!-- KHỐI THÔNG TIN CƠ BẢN: BỐ CỤC 2 CỘT RỘNG RÃI, DỄ NHẬP -->
                <!-- HÀNG 1: MÃ PHÒNG & SỐ PHÒNG -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Mã Phòng *</label>
                        <input type="text" name="room_code" id="add_room_code" placeholder="Ví dụ: VIP-401, STD-106..." class="form-control-admin" style="text-transform: uppercase; font-weight: 700; color: #1D4ED8;">
                    </div>

                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Số Phòng *</label>
                        <input type="text" name="room_number" id="add_room_number" required placeholder="Ví dụ: 106, 401..." class="form-control-admin">
                    </div>
                </div>

                <!-- HÀNG 2: HẠNG PHÒNG & TÊN PHÒNG -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Hạng Phòng *</label>
                        <select name="room_type_id" id="add_room_type_id" required class="form-control-admin">
                            <option value="">-- Chọn Hạng Phòng --</option>
                            <?php foreach ($roomTypes as $rt): ?>
                                <option value="<?= $rt['id'] ?>" data-name="<?= htmlspecialchars($rt['name']) ?>">
                                    <?= htmlspecialchars($rt['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Tên Phòng (Tùy chọn)</label>
                        <input type="text" name="name" id="add_name" placeholder="Để trống sẽ tự sinh theo Hạng & Số" class="form-control-admin">
                    </div>
                </div>

                <!-- HÀNG 3: TẦNG & SỐ NGƯỜI TỐI ĐA -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Tầng *</label>
                        <input type="number" name="floor" value="1" min="1" max="50" required class="form-control-admin">
                    </div>

                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Số Người Tối Đa *</label>
                        <input type="number" name="max_guests" value="2" min="1" max="10" required class="form-control-admin">
                    </div>
                </div>

                <!-- DÒNG 2: CẤU HÌNH BỘ 3 MỨC GIÁ -->
                <div style="background: #F8FAFC; border: 1.5px dashed #CBD5E1; border-radius: 10px; padding: 14px 16px; margin-bottom: 16px;">
                    <span style="display: block; font-size: 12px; font-weight: 800; color: var(--admin-navy); margin-bottom: 10px; text-transform: uppercase;">
                        💰 Cấu Hình 3 Mức Giá Riêng Của Phòng
                    </span>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label-admin" style="color: #0369A1;">⏱️ Theo Giờ (VNĐ/h) *</label>
                            <input type="number" name="price_per_hour" value="100000" min="20000" step="10000" required class="form-control-admin" style="border-color: #BAE6FD; font-weight: 700;">
                        </div>

                        <div>
                            <label class="form-label-admin" style="color: #4338CA;">🌙 Qua Đêm (VNĐ/đêm) *</label>
                            <input type="number" name="price_overnight" value="650000" min="100000" step="50000" required class="form-control-admin" style="border-color: #C7D2FE; font-weight: 700;">
                        </div>

                        <div>
                            <label class="form-label-admin" style="color: #92400E;">☀️ Cả Ngày (VNĐ/ngày) *</label>
                            <input type="number" name="price_per_day" value="1200000" min="100000" step="50000" required class="form-control-admin" style="border-color: #FDE68A; font-weight: 700;">
                        </div>
                    </div>
                </div>

                <!-- DÒNG 3: VIEW & GIƯỜNG & DIỆN TÍCH -->
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Hướng Nhìn (View)</label>
                        <input type="text" name="view_direction" placeholder="Ví dụ: Ocean View..." class="form-control-admin">
                    </div>

                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Loại Giường</label>
                        <input type="text" name="bed_type" placeholder="Ví dụ: 1 King Bed..." class="form-control-admin">
                    </div>

                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Diện Tích (m²)</label>
                        <input type="number" name="size_m2" placeholder="Ví dụ: 45..." min="15" max="500" class="form-control-admin">
                    </div>
                </div>

                <!-- DÒNG 4: ẢNH & UPLOAD -->
                <div class="form-group-admin" style="background: #F8FAFC; border: 1px solid var(--admin-border); border-radius: 8px; padding: 14px; margin-bottom: 14px;">
                    <label class="form-label-admin">Ảnh Phòng (Dán URL hoặc Tải lên từ máy)</label>
                    <input type="url" name="image_url" placeholder="https://images.unsplash.com/..." class="form-control-admin" style="font-size: 13px; margin-bottom: 6px;">
                    <span style="font-size: 11px; color: var(--admin-text-muted); display: block; margin-bottom: 4px;">Hoặc chọn tệp ảnh tải lên:</span>
                    <input type="file" name="image_file" accept="image/*" class="form-control-admin" style="padding: 4px 8px; font-size: 12px;">
                </div>

                <div class="form-group-admin" style="margin-bottom: 14px;">
                    <label class="form-label-admin">Trạng Thái Ban Đầu</label>
                    <select name="status" class="form-control-admin">
                        <option value="available">Trống (Sẵn sàng đón khách)</option>
                        <option value="cleaning">Đang dọn dẹp</option>
                        <option value="maintenance">Bảo trì kỹ thuật</option>
                    </select>
                </div>

                <div class="form-group-admin" style="margin-bottom: 0;">
                    <label class="form-label-admin">Ghi Chú Chi Tiết</label>
                    <textarea name="notes" rows="2" placeholder="Góc yên tĩnh, gần thang máy, ban công rộng..." class="form-control-admin"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-admin btn-admin-outline" id="addRoomCancelBtn">Hủy Bỏ</button>
                <button type="submit" class="btn-admin btn-admin-gold">+ Thêm Phòng Vào Hệ Thống</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 1: CHỈNH SỬA PHÒNG VẬT LÝ -->
<div id="editRoomModal" class="modal-overlay">
    <div class="modal-box" style="max-width: 680px;">
        <div class="modal-header">
            <h3 class="modal-title" id="modalEditTitle">Chỉnh Sửa Thông Tin Phòng</h3>
            <button type="button" class="modal-close-btn" id="modalCloseBtn">&times;</button>
        </div>
        <form action="<?= $baseUrl ?>adminRoom/update" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="room_id" id="edit_room_id" value="">

            <div class="modal-body">
                <!-- KHỐI THÔNG TIN CƠ BẢN: BỐ CỤC 2 CỘT RỘNG RÃI -->
                <!-- HÀNG 1: MÃ PHÒNG & SỐ PHÒNG -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Mã Phòng *</label>
                        <input type="text" name="room_code" id="edit_room_code" required class="form-control-admin" style="text-transform: uppercase; font-weight: 700; color: #1D4ED8;">
                    </div>

                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Số Phòng *</label>
                        <input type="text" name="room_number" id="edit_room_number" required class="form-control-admin">
                    </div>
                </div>

                <!-- HÀNG 2: HẠNG PHÒNG & TÊN PHÒNG -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Hạng Phòng *</label>
                        <select name="room_type_id" id="edit_room_type_id" required class="form-control-admin">
                            <?php foreach ($roomTypes as $rt): ?>
                                <option value="<?= $rt['id'] ?>"><?= htmlspecialchars($rt['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Tên Phòng</label>
                        <input type="text" name="name" id="edit_name" placeholder="Ví dụ: Phòng VIP 401..." class="form-control-admin">
                    </div>
                </div>

                <!-- HÀNG 3: TẦNG & SỐ NGƯỜI TỐI ĐA -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Tầng *</label>
                        <input type="number" name="floor" id="edit_floor" min="1" max="50" required class="form-control-admin">
                    </div>

                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Số Người Tối Đa *</label>
                        <input type="number" name="max_guests" id="edit_max_guests" min="1" max="10" required class="form-control-admin">
                    </div>
                </div>

                <!-- DÒNG 2: BỘ 3 MỨC GIÁ LINH HOẠT -->
                <div style="background: #F8FAFC; border: 1.5px dashed #CBD5E1; border-radius: 10px; padding: 14px 16px; margin-bottom: 16px;">
                    <span style="display: block; font-size: 12px; font-weight: 800; color: var(--admin-navy); margin-bottom: 10px; text-transform: uppercase;">
                        💰 Cấu Hình 3 Mức Giá Riêng Của Phòng Này
                    </span>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label-admin" style="color: #0369A1;">⏱️ Giá Theo Giờ *</label>
                            <input type="number" name="price_per_hour" id="edit_price_per_hour" min="20000" step="10000" required class="form-control-admin" style="font-weight: 700; border-color: #BAE6FD;">
                        </div>

                        <div>
                            <label class="form-label-admin" style="color: #4338CA;">🌙 Giá Qua Đêm *</label>
                            <input type="number" name="price_overnight" id="edit_price_overnight" min="100000" step="50000" required class="form-control-admin" style="font-weight: 700; border-color: #C7D2FE;">
                        </div>

                        <div>
                            <label class="form-label-admin" style="color: #92400E;">☀️ Giá Cả Ngày *</label>
                            <input type="number" name="price_per_day" id="edit_price_per_day" min="100000" step="50000" required class="form-control-admin" style="font-weight: 700; border-color: #FDE68A;">
                        </div>
                    </div>
                </div>

                <!-- DÒNG 3: VIEW & GIƯỜNG & DIỆN TÍCH -->
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Hướng Nhìn (View)</label>
                        <input type="text" name="view_direction" id="edit_view_direction" placeholder="Ví dụ: Ocean View..." class="form-control-admin">
                    </div>

                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Loại Giường</label>
                        <input type="text" name="bed_type" id="edit_bed_type" placeholder="Ví dụ: 1 King Bed..." class="form-control-admin">
                    </div>

                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Diện Tích (m²)</label>
                        <input type="number" name="size_m2" id="edit_size_m2" placeholder="Ví dụ: 45..." min="15" max="500" class="form-control-admin">
                    </div>
                </div>

                <!-- DÒNG 4: ẢNH PHÒNG & UPLOAD -->
                <div class="form-group-admin" style="background: #F8FAFC; border: 1px solid var(--admin-border); border-radius: 8px; padding: 14px;">
                    <label class="form-label-admin">Ảnh Đại Diện Của Phòng Này</label>
                    <div style="display: flex; gap: 14px; align-items: center; margin-bottom: 10px;">
                        <img id="edit_img_preview" src="" alt="Room Preview" style="width: 80px; height: 60px; object-fit: cover; border-radius: 6px; border: 1px solid var(--admin-border); background: #E2E8F0;">
                        <div style="flex-grow: 1;">
                            <input type="url" name="image_url" id="edit_image_url" placeholder="Dán URL ảnh mới (Unsplash, CDN...)" class="form-control-admin" style="font-size: 13px;">
                            <span style="font-size: 11px; color: var(--admin-text-muted); display: block; margin-top: 4px;">Hoặc tải tệp ảnh mới lên từ máy tính:</span>
                            <input type="file" name="image_file" accept="image/*" class="form-control-admin" style="padding: 4px 8px; font-size: 12px; margin-top: 4px;">
                        </div>
                    </div>
                </div>

                <div class="form-group-admin">
                    <label class="form-label-admin">Trạng Thái Buồng Phòng</label>
                    <select name="status" id="edit_status" class="form-control-admin">
                        <option value="available">Trống (Sẵn sàng đón khách)</option>
                        <option value="occupied">Có khách đang lưu trú</option>
                        <option value="cleaning">Đang dọn dẹp vệ sinh</option>
                        <option value="maintenance">Bảo trì kỹ thuật</option>
                    </select>
                </div>

                <div class="form-group-admin" style="margin-bottom: 0;">
                    <label class="form-label-admin">Ghi Chú Chi Tiết</label>
                    <textarea name="notes" id="edit_notes" rows="2" class="form-control-admin" placeholder="Nhập ghi chú buồng phòng..."></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-admin btn-admin-outline" id="modalCancelBtn">Hủy Bỏ</button>
                <button type="submit" class="btn-admin btn-admin-gold">Lưu Thay Đổi</button>
            </div>
        </form>
    </div>
</div>

<script>
const baseUrl = <?= json_encode($baseUrl) ?>;

document.addEventListener('DOMContentLoaded', () => {
    // 1. BỘ LỌC DANH SÁCH BUỒNG PHÒNG
    const typeFilter = document.getElementById('admin_roomtype_filter');
    const floorFilter = document.getElementById('admin_floor_filter');
    const searchInput = document.getElementById('admin_room_search');
    const tableRows = document.querySelectorAll('.room-row-item');

    function applyFilters() {
        const selectedType = typeFilter ? typeFilter.value : 'all';
        const selectedFloor = floorFilter ? floorFilter.value : 'all';
        const searchKeyword = searchInput ? searchInput.value.trim().toLowerCase() : '';

        tableRows.forEach(row => {
            const roomType = row.getAttribute('data-roomtype');
            const roomFloor = row.getAttribute('data-floor');
            const roomNum = row.getAttribute('data-room-number') || '';
            const roomCode = row.getAttribute('data-room-code') || '';

            const matchType = (selectedType === 'all' || roomType === selectedType);
            const matchFloor = (selectedFloor === 'all' || roomFloor === selectedFloor);
            const matchSearch = (searchKeyword === '' || roomNum.includes(searchKeyword) || roomCode.includes(searchKeyword));

            row.style.display = (matchType && matchFloor && matchSearch) ? '' : 'none';
        });
    }

    if (typeFilter) typeFilter.addEventListener('change', applyFilters);
    if (floorFilter) floorFilter.addEventListener('change', applyFilters);
    if (searchInput) searchInput.addEventListener('input', applyFilters);

    // 1.1 MODAL THÊM PHÒNG MỚI (POPUP NỔI)
    const addModal = document.getElementById('addRoomModal');
    const btnOpenAdd = document.getElementById('btnOpenAddRoomModal');
    const closeAddBtn = document.getElementById('addRoomModalCloseBtn');
    const cancelAddBtn = document.getElementById('addRoomCancelBtn');

    if (btnOpenAdd && addModal) {
        btnOpenAdd.addEventListener('click', () => {
            addModal.classList.add('open');
        });
    }
    // Tự động gợi ý mã phòng định danh khi nhập số phòng hoặc chọn hạng phòng
    const addRoomNum = document.getElementById('add_room_number');
    const addRoomType = document.getElementById('add_room_type_id');
    const addRoomCode = document.getElementById('add_room_code');

    function autoGenRoomCode() {
        if (!addRoomCode) return;
        const num = addRoomNum ? addRoomNum.value.trim() : '';
        const selectedOpt = addRoomType && addRoomType.selectedIndex >= 0 ? addRoomType.options[addRoomType.selectedIndex] : null;
        const typeName = selectedOpt && selectedOpt.getAttribute('data-name') ? selectedOpt.getAttribute('data-name') : '';
        const prefix = (typeName.toUpperCase() === 'VIP') ? 'VIP' : (typeName ? 'STD' : 'RM');
        if (num && (!addRoomCode.dataset.userEdited || addRoomCode.value === '')) {
            addRoomCode.value = (prefix + '-' + num).toUpperCase();
        }
    }

    if (addRoomNum) addRoomNum.addEventListener('input', autoGenRoomCode);
    if (addRoomType) addRoomType.addEventListener('change', autoGenRoomCode);
    if (addRoomCode) {
        addRoomCode.addEventListener('input', () => {
            addRoomCode.dataset.userEdited = (addRoomCode.value.trim() !== '') ? '1' : '';
        });
    }

    function closeAddModal() { if (addModal) addModal.classList.remove('open'); }
    if (closeAddBtn) closeAddBtn.addEventListener('click', closeAddModal);
    if (cancelAddBtn) cancelAddBtn.addEventListener('click', closeAddModal);
    if (addModal) addModal.addEventListener('click', e => { if (e.target === addModal) closeAddModal(); });

    // 2. MODAL SỬA PHÒNG VẬT LÝ
    const roomModal = document.getElementById('editRoomModal');
    const roomCloseBtn = document.getElementById('modalCloseBtn');
    const roomCancelBtn = document.getElementById('modalCancelBtn');

    document.querySelectorAll('.btn-edit-room').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit_room_id').value = btn.getAttribute('data-id');
            document.getElementById('edit_room_code').value = btn.getAttribute('data-code') || '';
            document.getElementById('edit_name').value = btn.getAttribute('data-name') || '';
            document.getElementById('edit_room_number').value = btn.getAttribute('data-number');
            document.getElementById('edit_room_type_id').value = btn.getAttribute('data-type-id');
            document.getElementById('edit_floor').value = btn.getAttribute('data-floor');
            document.getElementById('edit_max_guests').value = btn.getAttribute('data-guests') || 2;
            document.getElementById('edit_price_per_hour').value = btn.getAttribute('data-price-hour') || 100000;
            document.getElementById('edit_price_overnight').value = btn.getAttribute('data-price-overnight') || 600000;
            document.getElementById('edit_price_per_day').value = btn.getAttribute('data-price-day') || 1200000;
            document.getElementById('edit_view_direction').value = btn.getAttribute('data-view') || '';
            document.getElementById('edit_bed_type').value = btn.getAttribute('data-bed') || '';
            document.getElementById('edit_size_m2').value = btn.getAttribute('data-size') || '';
            document.getElementById('edit_image_url').value = btn.getAttribute('data-image') || '';
            document.getElementById('edit_img_preview').src = btn.getAttribute('data-image-preview') || 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&auto=format&fit=crop&q=80';
            document.getElementById('edit_status').value = btn.getAttribute('data-status');
            document.getElementById('edit_notes').value = btn.getAttribute('data-notes') || '';

            const pName = btn.getAttribute('data-name') || ('Phòng ' + btn.getAttribute('data-number'));
            document.getElementById('modalEditTitle').textContent = `Chỉnh Sửa: ${pName} (${btn.getAttribute('data-number')})`;
            roomModal.classList.add('open');
        });
    });

    function closeRoomModal() { roomModal.classList.remove('open'); }
    if (roomCloseBtn) roomCloseBtn.addEventListener('click', closeRoomModal);
    if (roomCancelBtn) roomCancelBtn.addEventListener('click', closeRoomModal);
    if (roomModal) roomModal.addEventListener('click', e => { if (e.target === roomModal) closeRoomModal(); });
});
</script>
</body>
</html>
