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
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            letter-spacing: 0.05em;
            border: 1px solid #FDE68A;
        }
        .badge-standard {
            background: #E2E8F0;
            color: #1E293B;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            letter-spacing: 0.05em;
        }

        /* MODAL STYLES */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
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
            max-width: 600px;
            border-radius: 14px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            animation: modalFadeIn 0.25s ease-out;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-16px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-header {
            padding: 18px 24px;
            background: #F8FAFC;
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .modal-title { font-size: 17px; font-weight: 700; color: var(--admin-navy); }
        .modal-close-btn { background: none; border: none; font-size: 22px; color: var(--admin-text-muted); cursor: pointer; padding: 4px; }
        .modal-close-btn:hover { color: var(--admin-danger); }
        .modal-body { padding: 24px; overflow-y: auto; }
        .modal-footer {
            padding: 16px 24px;
            background: #F8FAFC;
            border-top: 1px solid var(--admin-border);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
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

            <!-- HEADER TIÊU ĐỀ -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
                <div>
                    <h2 style="font-size: 24px; font-weight: 800; color: var(--admin-navy);">Quản Lý Phòng - Khách Sạn Hotel Manager</h2>
                    <p style="font-size: 13.5px; color: var(--admin-text-muted); margin-top: 4px;">
                        Quản lý 2 hạng phòng chuẩn mực (VIP &amp; Standard), cấu hình giá, thư viện ảnh và danh mục buồng phòng vật lý.
                    </p>
                </div>

                <a href="<?= $baseUrl ?>adminHousekeeping" class="btn-admin btn-admin-gold" style="padding: 10px 18px; font-size: 13px;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Chuyển Sang Sơ Đồ Buồng Phòng (Cập Nhật Trạng Thái) &rarr;
                </a>
            </div>



            <!-- FORM THÊM PHÒNG MỚI -->
            <div class="card" style="margin-bottom: 24px;">
                <div class="card-header">
                    <div>
                        <h4 class="card-title">+ Thêm Phòng Mới</h4>
                        <p style="font-size: 13px; color: var(--admin-text-muted); margin-top: 2px;">
                            Cấu hình tên phòng, số phòng, chọn hạng phòng (VIP hoặc Standard) và cấu hình trực tiếp 3 mức giá: theo giờ, qua đêm và cả ngày.
                        </p>
                    </div>
                </div>
                <form action="<?= $baseUrl ?>adminRoom/store" method="POST" enctype="multipart/form-data" style="padding: 20px 24px;">
                    <!-- DÒNG 1: TÊN PHÒNG & SỐ PHÒNG & HẠNG PHÒNG & TẦNG & SỐ KHÁCH -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label-admin">Tên Phòng</label>
                            <input type="text" name="name" placeholder="Ví dụ: Phòng Panorama 401..." class="form-control-admin">
                        </div>

                        <div>
                            <label class="form-label-admin">Số Phòng *</label>
                            <input type="text" name="room_number" required placeholder="Ví dụ: P.106, VIP-405..." class="form-control-admin">
                        </div>

                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                <label class="form-label-admin" style="margin-bottom: 0;">Hạng Phòng *</label>
                                <button type="button" id="btnOpenManageTypes" style="background: none; border: none; color: var(--admin-gold); font-size: 11px; font-weight: 700; cursor: pointer; text-decoration: underline;">⚙ Quản lý Hạng</button>
                            </div>
                            <select name="room_type_id" id="add_room_type_id" required class="form-control-admin">
                                <option value="">-- Chọn Hạng Phòng --</option>
                                <?php foreach ($roomTypes as $rt): ?>
                                    <option value="<?= $rt['id'] ?>">
                                        <?= htmlspecialchars($rt['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label-admin">Tầng *</label>
                            <input type="number" name="floor" value="1" min="1" max="50" required class="form-control-admin">
                        </div>

                        <div>
                            <label class="form-label-admin">Số Người Tối Đa *</label>
                            <input type="number" name="max_guests" value="2" min="1" max="10" required class="form-control-admin">
                        </div>
                    </div>

                    <!-- DÒNG 2: CẤU HÌNH BỘ 3 MỨC GIÁ LINH HOẠT THEO MÔ HÌNH KHÁCH SẠN -->
                    <div style="background: #F8FAFC; border: 1.5px dashed #CBD5E1; border-radius: 10px; padding: 16px 20px; margin-bottom: 18px;">
                        <span style="display: block; font-size: 13px; font-weight: 800; color: var(--admin-navy); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.05em;">
                            💰 Cấu Hình 3 Mức Giá Riêng Của Phòng
                        </span>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                            <div>
                                <label class="form-label-admin" style="color: #0369A1;">⏱️ Giá Thuê Theo Giờ (VNĐ/giờ) *</label>
                                <input type="number" name="price_per_hour" value="100000" min="20000" step="10000" required class="form-control-admin" style="border-color: #BAE6FD; font-weight: 700;">
                                <span style="font-size: 11px; color: var(--admin-text-muted);">Mặc định áp dụng cho khách thuê theo giờ</span>
                            </div>

                            <div>
                                <label class="form-label-admin" style="color: #4338CA;">🌙 Giá Thuê Qua Đêm (VNĐ/đêm) *</label>
                                <input type="number" name="price_overnight" value="650000" min="100000" step="50000" required class="form-control-admin" style="border-color: #C7D2FE; font-weight: 700;">
                                <span style="font-size: 11px; color: var(--admin-text-muted);">Khung giờ nhận 21:00 - trả 11:00 hôm sau</span>
                            </div>

                            <div>
                                <label class="form-label-admin" style="color: #92400E;">☀️ Giá Thuê Cả Ngày (VNĐ/ngày) *</label>
                                <input type="number" name="price_per_day" value="1200000" min="100000" step="50000" required class="form-control-admin" style="border-color: #FDE68A; font-weight: 700;">
                                <span style="font-size: 11px; color: var(--admin-text-muted);">Khung giờ nhận 14:00 - trả 12:00 hôm sau</span>
                            </div>
                        </div>
                    </div>

                    <!-- DÒNG 3: THÔNG SỐ KHÔNG GIAN -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label-admin">Hướng Nhìn (View)</label>
                            <input type="text" name="view_direction" placeholder="Ví dụ: Ocean View, Garden View..." class="form-control-admin">
                        </div>

                        <div>
                            <label class="form-label-admin">Loại Giường</label>
                            <input type="text" name="bed_type" placeholder="Ví dụ: 1 King Bed, 2 Twin Beds..." class="form-control-admin">
                        </div>

                        <div>
                            <label class="form-label-admin">Diện Tích (m²)</label>
                            <input type="number" name="size_m2" placeholder="Ví dụ: 45..." min="15" max="500" class="form-control-admin">
                        </div>

                        <div>
                            <label class="form-label-admin">Trạng Thái Ban Đầu</label>
                            <select name="status" class="form-control-admin">
                                <option value="available">Trống (Sẵn sàng đón khách)</option>
                                <option value="cleaning">Đang dọn dẹp</option>
                                <option value="maintenance">Bảo trì kỹ thuật</option>
                            </select>
                        </div>
                    </div>

                    <!-- DÒNG 4: HÌNH ẢNH & GHI CHÚ -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
                        <div>
                            <label class="form-label-admin">Ảnh Phòng (Dán URL Ảnh)</label>
                            <input type="url" name="image_url" placeholder="https://images.unsplash.com/..." class="form-control-admin">
                        </div>

                        <div>
                            <label class="form-label-admin">Hoặc Tải Ảnh Lên Từ Máy Tính</label>
                            <input type="file" name="image_file" accept="image/*" class="form-control-admin" style="padding: 7px 10px;">
                        </div>

                        <div style="grid-column: span 2;">
                            <label class="form-label-admin">Ghi Chú Chi Tiết</label>
                            <input type="text" name="notes" placeholder="Góc yên tĩnh, gần thang máy, ban công rộng..." class="form-control-admin">
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn-admin btn-admin-primary" style="height: 42px; padding: 0 28px; font-weight: 700;">+ Thêm Phòng Vào Hệ Thống</button>
                    </div>
                </form>
            </div>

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
                        <input type="text" id="admin_room_search" placeholder="Nhập số phòng (101, VIP-401)..." class="form-control-admin" style="width: 220px; padding: 8px 12px;">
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
                                <th>Tên Phòng &amp; Số Phòng</th>
                                <th>Hạng Phòng</th>
                                <th>Tầng</th>
                                <th>Sức Chứa</th>
                                <th>Bảng Giá</th>
                                <th>Chi Tiết Không Gian</th>
                                <th>Trạng Thái</th>
                                <th>Ghi Chú</th>
                                <th style="text-align: right;">Hành Động</th>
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
                                    data-room-number="<?= htmlspecialchars(strtolower($rm['room_number'])) ?>">
                                    <td>
                                        <img src="<?= htmlspecialchars($roomImg) ?>" alt="Phòng <?= htmlspecialchars($rm['room_number']) ?>" style="width: 60px; height: 44px; object-fit: cover; border-radius: 6px; border: 1px solid var(--admin-border); background: #F1F5F9;">
                                    </td>
                                    <td>
                                        <strong style="font-size: 14.5px; color: var(--admin-navy); display: block;"><?= htmlspecialchars($displayName) ?></strong>
                                        <span style="font-size: 12px; color: var(--admin-gold); font-weight: 700;">Buồng: <?= htmlspecialchars($rm['room_number']) ?></span>
                                    </td>
                                    <td>
                                        <span class="<?= $isVipRoom ? 'badge-vip' : 'badge-standard' ?>">
                                            <?= $isVipRoom ? '★ VIP' : '✦ Standard' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span style="background: #F1F5F9; padding: 4px 10px; border-radius: 4px; font-weight: 700; font-size: 12px;">Tầng <?= htmlspecialchars($rm['floor']) ?></span>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600; color: var(--admin-navy); font-size: 13px;">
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
                                    <td>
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
                <!-- DÒNG 1: TÊN PHÒNG & SỐ PHÒNG & HẠNG PHÒNG -->
                <div style="display: grid; grid-template-columns: 1.2fr 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Tên Phòng</label>
                        <input type="text" name="name" id="edit_name" placeholder="Ví dụ: Phòng VIP 401..." class="form-control-admin">
                    </div>

                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Số Phòng *</label>
                        <input type="text" name="room_number" id="edit_room_number" required class="form-control-admin">
                    </div>

                    <div class="form-group-admin" style="margin-bottom: 0;">
                        <label class="form-label-admin">Hạng Phòng *</label>
                        <select name="room_type_id" id="edit_room_type_id" required class="form-control-admin">
                            <?php foreach ($roomTypes as $rt): ?>
                                <option value="<?= $rt['id'] ?>"><?= htmlspecialchars($rt['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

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

<!-- MODAL: QUẢN LÝ HẠNG PHÒNG (DANH SÁCH & THÊM HẠNG MỚI) -->
<div id="manageTypesModal" class="modal-overlay">
    <div class="modal-box" style="max-width: 640px;">
        <div class="modal-header">
            <h3 class="modal-title">Quản Lý Các Hạng Phòng (Hotel Manager)</h3>
            <button type="button" class="modal-close-btn" id="typesModalCloseBtn">&times;</button>
        </div>
        <div class="modal-body">
            <!-- DANH SÁCH HẠNG PHÒNG HIỆN CÓ -->
            <h4 style="font-size: 14px; font-weight: 700; color: var(--admin-navy); margin-bottom: 10px;">Các Hạng Phòng Đang Hoạt Động</h4>
            <div style="border: 1px solid var(--admin-border); border-radius: 8px; overflow: hidden; margin-bottom: 24px;">
                <table class="admin-table" style="margin: 0; font-size: 13px;">
                    <thead style="background: #F8FAFC;">
                        <tr>
                            <th>Hạng Phòng</th>
                            <th>Giá Niêm Yết</th>
                            <th>Số Buồng Phòng</th>
                            <th style="text-align: right;">Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($roomTypes as $rt): ?>
                            <?php 
                                $typeRooms = array_filter($rooms, fn($r) => $r['room_type_id'] == $rt['id']);
                                $cntRooms = count($typeRooms);
                            ?>
                            <tr>
                                <td>
                                    <strong style="color: var(--admin-navy); font-size: 14px;"><?= htmlspecialchars($rt['name']) ?></strong>
                                </td>
                                <td>
                                    <span style="color: var(--admin-gold); font-weight: 700;"><?= Helper::formatVND($rt['base_price']) ?></span> / đêm
                                </td>
                                <td>
                                    <span style="background: #F1F5F9; padding: 2px 8px; border-radius: 12px; font-weight: 600; font-size: 12px;"><?= $cntRooms ?> phòng</span>
                                </td>
                                <td style="text-align: right;">
                                    <?php if ($cntRooms === 0): ?>
                                        <form action="<?= $baseUrl ?>adminRoom/delete_type" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa hạng phòng này?');">
                                            <input type="hidden" name="id" value="<?= $rt['id'] ?>">
                                            <button type="submit" class="btn-action-sm btn-action-delete" style="padding: 4px 8px; font-size: 11px;">Xóa</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="font-size: 11px; color: var(--admin-text-muted);">Đang gán <?= $cntRooms ?> phòng</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- FORM THÊM HẠNG PHÒNG MỚI -->
            <div style="background: #F8FAFC; border: 1px dashed var(--admin-border); border-radius: 10px; padding: 18px;">
                <h4 style="font-size: 13.5px; font-weight: 700; color: var(--admin-navy); margin-bottom: 12px;">+ Thêm Hạng Phòng Mới (Tag Phân Loại)</h4>
                <form action="<?= $baseUrl ?>adminRoom/store_type" method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                        <div>
                            <label class="form-label-admin">Tên Hạng Phòng *</label>
                            <input type="text" name="name" required placeholder="Ví dụ: Deluxe, Suite..." class="form-control-admin" style="padding: 8px 12px; font-size: 13px;">
                        </div>
                        <div>
                            <label class="form-label-admin">Giá Cơ Bản / Đêm (VNĐ) *</label>
                            <input type="number" name="base_price" required placeholder="Ví dụ: 1800000" min="100000" step="50000" class="form-control-admin" style="padding: 8px 12px; font-size: 13px;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label-admin">Loại Giường Mặc Định</label>
                            <input type="text" name="bed_type" value="1 King Bed" class="form-control-admin" style="padding: 8px 12px; font-size: 13px;">
                        </div>
                        <div>
                            <label class="form-label-admin">Hướng Nhìn (View) Mặc Định</label>
                            <input type="text" name="view_direction" value="Ocean View" class="form-control-admin" style="padding: 8px 12px; font-size: 13px;">
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <button type="submit" class="btn-admin btn-admin-gold" style="padding: 8px 20px; font-size: 13px; font-weight: 700;">+ Thêm Hạng Phòng</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-admin btn-admin-outline" id="typesModalDoneBtn">Đóng</button>
        </div>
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

            const matchType = (selectedType === 'all' || roomType === selectedType);
            const matchFloor = (selectedFloor === 'all' || roomFloor === selectedFloor);
            const matchSearch = (searchKeyword === '' || roomNum.includes(searchKeyword));

            row.style.display = (matchType && matchFloor && matchSearch) ? '' : 'none';
        });
    }

    if (typeFilter) typeFilter.addEventListener('change', applyFilters);
    if (floorFilter) floorFilter.addEventListener('change', applyFilters);
    if (searchInput) searchInput.addEventListener('input', applyFilters);

    // 2. MODAL SỬA PHÒNG VẬT LÝ
    const roomModal = document.getElementById('editRoomModal');
    const roomCloseBtn = document.getElementById('modalCloseBtn');
    const roomCancelBtn = document.getElementById('modalCancelBtn');

    document.querySelectorAll('.btn-edit-room').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit_room_id').value = btn.getAttribute('data-id');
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
    // 3. MODAL QUẢN LÝ HẠNG PHÒNG
    const typesModal = document.getElementById('manageTypesModal');
    const openTypesBtn = document.getElementById('btnOpenManageTypes');
    const closeTypesBtn = document.getElementById('typesModalCloseBtn');
    const doneTypesBtn = document.getElementById('typesModalDoneBtn');

    if (openTypesBtn && typesModal) {
        openTypesBtn.addEventListener('click', () => { typesModal.classList.add('open'); });
    }
    function closeTypesModal() { if (typesModal) typesModal.classList.remove('open'); }
    if (closeTypesBtn) closeTypesBtn.addEventListener('click', closeTypesModal);
    if (doneTypesBtn) doneTypesBtn.addEventListener('click', closeTypesModal);
    if (typesModal) typesModal.addEventListener('click', e => { if (e.target === typesModal) closeTypesModal(); });
});
</script>
</body>
</html>
