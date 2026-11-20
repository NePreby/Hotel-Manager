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
        .tier-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }
        .tier-card {
            background: #FFFFFF;
            border-radius: 14px;
            border: 1px solid var(--admin-border);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .tier-card:hover {
            box-shadow: var(--shadow-md);
        }
        .tier-card.tier-vip {
            border-top: 5px solid #F59E0B;
        }
        .tier-card.tier-standard {
            border-top: 5px solid #0F172A;
        }
        .tier-card-header {
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #F8FAFC;
            border-bottom: 1px solid var(--admin-border);
        }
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
        .tier-card-body {
            padding: 20px 24px;
            display: flex;
            gap: 18px;
            flex-grow: 1;
        }
        .tier-img {
            width: 120px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--admin-border);
            flex-shrink: 0;
        }
        .tier-info {
            flex-grow: 1;
        }
        .tier-price {
            font-size: 20px;
            font-weight: 800;
            color: var(--admin-gold);
            margin-bottom: 6px;
        }
        .tier-specs {
            font-size: 13px;
            color: var(--admin-text-muted);
            line-height: 1.5;
        }
        .tier-card-footer {
            padding: 14px 24px;
            background: #F8FAFC;
            border-top: 1px solid var(--admin-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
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

            <!-- PHẦN 1: 2 HẠNG PHÒNG HOTEL MANAGER (VIP & STANDARD) -->
            <div style="margin-bottom: 12px;">
                <h3 style="font-size: 17px; font-weight: 700; color: var(--admin-navy); margin-bottom: 14px;">
                    1. Cấu Hình 2 Hạng Phòng Khách Sạn Hotel Manager
                </h3>
            </div>

            <div class="tier-cards-grid">
                <?php foreach ($roomTypes as $rt): ?>
                    <?php 
                        $isVip = ($rt['id'] == 1 || strtoupper($rt['name']) === 'VIP');
                        $cardClass = $isVip ? 'tier-vip' : 'tier-standard';
                        $badgeClass = $isVip ? 'badge-vip' : 'badge-standard';
                        $roomsOfThisType = array_filter($rooms, fn($r) => $r['room_type_id'] == $rt['id']);
                        $roomCount = count($roomsOfThisType);
                        $imagesCount = count($imagesByRoomType[$rt['id']] ?? []);
                    ?>
                    <div class="tier-card <?= $cardClass ?>">
                        <div class="tier-card-header">
                            <div>
                                <span class="<?= $badgeClass ?>"><?= $isVip ? '★ HẠNG SANG TRỌNG VIP' : '✦ HẠNG TIÊU CHUẨN STANDARD' ?></span>
                                <h3 style="font-size: 20px; font-weight: 800; color: var(--admin-navy); margin-top: 6px;">
                                    Phòng <?= htmlspecialchars($rt['name']) ?>
                                </h3>
                            </div>
                            <span style="font-size: 12px; font-weight: 700; background: #FFFFFF; padding: 4px 10px; border-radius: 20px; border: 1px solid var(--admin-border);">
                                <?= $roomCount ?> buồng phòng
                            </span>
                        </div>

                        <div class="tier-card-body">
                            <img src="<?= htmlspecialchars($rt['primary_image']) ?>" alt="<?= htmlspecialchars($rt['name']) ?>" class="tier-img">
                            <div class="tier-info">
                                <div class="tier-price"><?= Helper::formatVND($rt['base_price']) ?> <span style="font-size: 12px; font-weight: 500; color: var(--admin-text-muted);">/ đêm</span></div>
                                <div class="tier-specs">
                                    <div><strong>Giường:</strong> <?= htmlspecialchars($rt['bed_type']) ?></div>
                                    <div><strong>Diện tích:</strong> <?= $rt['size_m2'] ?> m² &bull; <strong>Hướng:</strong> <?= htmlspecialchars($rt['view_direction']) ?></div>
                                    <div><strong>Sức chứa:</strong> Tối đa <?= $rt['capacity_adults'] ?> người lớn, <?= $rt['capacity_children'] ?> trẻ em</div>
                                </div>
                            </div>
                        </div>

                        <div class="tier-card-footer">
                            <button type="button" 
                                    class="btn-action-sm btn-action-gallery btn-manage-gallery"
                                    data-id="<?= $rt['id'] ?>"
                                    data-name="<?= htmlspecialchars($rt['name']) ?>">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Album Ảnh (<?= $imagesCount ?>)
                            </button>

                            <button type="button" 
                                    class="btn-action-sm btn-action-edit btn-edit-tier"
                                    data-id="<?= $rt['id'] ?>"
                                    data-name="<?= htmlspecialchars($rt['name']) ?>"
                                    data-price="<?= $rt['base_price'] ?>"
                                    data-size="<?= $rt['size_m2'] ?>"
                                    data-bed="<?= htmlspecialchars($rt['bed_type']) ?>"
                                    data-adults="<?= $rt['capacity_adults'] ?>"
                                    data-children="<?= $rt['capacity_children'] ?>"
                                    data-view="<?= htmlspecialchars($rt['view_direction']) ?>"
                                    data-desc="<?= htmlspecialchars($rt['description'] ?? '') ?>"
                                    data-image="<?= htmlspecialchars($rt['primary_image']) ?>">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                Sửa Thông Số Hạng Phòng
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- PHẦN 2: QUẢN LÝ BUỒNG PHÒNG VẬT LÝ -->
            <div style="margin-top: 36px; margin-bottom: 12px;">
                <h3 style="font-size: 17px; font-weight: 700; color: var(--admin-navy);">
                    2. Danh Mục Buồng Phòng Vật Lý (Thêm / Sửa / Xóa)
                </h3>
            </div>

            <!-- FORM THÊM PHÒNG MỚI -->
            <div class="card" style="margin-bottom: 24px;">
                <div class="card-header">
                    <div>
                        <h4 class="card-title">+ Thêm Buồng Phòng Mới Vào Hotel Manager</h4>
                        <p style="font-size: 13px; color: var(--admin-text-muted); margin-top: 2px;">
                            Chọn hạng phòng để đánh dấu phân loại (VIP / Standard), nhập số phòng, tầng, số người, giá, hướng nhìn và ảnh riêng của phòng.
                        </p>
                    </div>
                </div>
                <form action="<?= $baseUrl ?>adminRoom/store" method="POST" enctype="multipart/form-data" style="padding: 20px 24px;">
                    <!-- DÒNG 1: THÔNG TIN CƠ BẢN -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label-admin">Hạng Phòng (Đánh dấu phân loại) *</label>
                            <select name="room_type_id" id="add_room_type_id" required class="form-control-admin">
                                <option value="">-- Chọn Hạng Phòng --</option>
                                <?php foreach ($roomTypes as $rt): ?>
                                    <option value="<?= $rt['id'] ?>" data-price="<?= $rt['base_price'] ?>" data-bed="<?= htmlspecialchars($rt['bed_type']) ?>" data-view="<?= htmlspecialchars($rt['view_direction']) ?>" data-size="<?= $rt['size_m2'] ?>">
                                        <?= htmlspecialchars($rt['name']) ?> (Mặc định: <?= Helper::formatVND($rt['base_price']) ?>/đêm)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label-admin">Số Phòng (Mã Buồng) *</label>
                            <input type="text" name="room_number" required placeholder="Ví dụ: P.106, VIP-405..." class="form-control-admin">
                        </div>

                        <div>
                            <label class="form-label-admin">Tầng *</label>
                            <input type="number" name="floor" value="1" min="1" max="50" required class="form-control-admin">
                        </div>

                        <div>
                            <label class="form-label-admin">Số Người Tối Đa (Khách) *</label>
                            <input type="number" name="max_guests" value="2" min="1" max="10" required class="form-control-admin">
                        </div>
                    </div>

                    <!-- DÒNG 2: THÔNG SỐ RIÊNG CỦA PHÒNG -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label-admin">Giá Phòng Riêng / Đêm (VNĐ)</label>
                            <input type="number" name="price" placeholder="Để trống để lấy theo hạng phòng" min="100000" step="50000" class="form-control-admin">
                            <span style="font-size: 11px; color: var(--admin-text-muted);">* Nếu để trống, hệ thống tự động áp dụng giá cơ bản của hạng phòng.</span>
                        </div>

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
                    </div>

                    <!-- DÒNG 3: HÌNH ẢNH & TRẠNG THÁI & GHI CHÚ -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
                        <div>
                            <label class="form-label-admin">Ảnh Phòng (Dán URL Ảnh)</label>
                            <input type="url" name="image_url" placeholder="https://images.unsplash.com/..." class="form-control-admin">
                        </div>

                        <div>
                            <label class="form-label-admin">Hoặc Tải Ảnh Lên Từ Máy Tính</label>
                            <input type="file" name="image_file" accept="image/*" class="form-control-admin" style="padding: 7px 10px;">
                        </div>

                        <div>
                            <label class="form-label-admin">Trạng Thái Ban Đầu</label>
                            <select name="status" class="form-control-admin">
                                <option value="available">Trống (Sẵn sàng đón khách)</option>
                                <option value="cleaning">Đang dọn dẹp</option>
                                <option value="maintenance">Bảo trì kỹ thuật</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label-admin">Ghi Chú Chi Tiết</label>
                            <input type="text" name="notes" placeholder="Góc yên tĩnh, gần thang máy..." class="form-control-admin">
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
                                <th>Số Phòng</th>
                                <th>Hạng Phòng</th>
                                <th>Tầng</th>
                                <th>Sức Chứa</th>
                                <th>Giá / Đêm</th>
                                <th>Chi Tiết Phòng</th>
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
                                    $roomPrice = $rm['effective_price'] ?? $rm['price'] ?? $rm['base_price'];
                                    $roomGuests = $rm['effective_guests'] ?? $rm['max_guests'] ?? 2;
                                    $roomBed = $rm['effective_bed_type'] ?? $rm['bed_type'] ?? '';
                                    $roomView = $rm['effective_view_direction'] ?? $rm['view_direction'] ?? '';
                                    $roomSize = $rm['effective_size_m2'] ?? $rm['size_m2'] ?? '';
                                ?>
                                <tr class="room-row-item" 
                                    data-roomtype="<?= htmlspecialchars($rm['room_type_name']) ?>" 
                                    data-floor="<?= htmlspecialchars($rm['floor']) ?>"
                                    data-room-number="<?= htmlspecialchars(strtolower($rm['room_number'])) ?>">
                                    <td>
                                        <img src="<?= htmlspecialchars($roomImg) ?>" alt="Phòng <?= htmlspecialchars($rm['room_number']) ?>" style="width: 60px; height: 44px; object-fit: cover; border-radius: 6px; border: 1px solid var(--admin-border); background: #F1F5F9;">
                                    </td>
                                    <td>
                                        <strong style="font-size: 15px; color: var(--admin-navy);">P. <?= htmlspecialchars($rm['room_number']) ?></strong>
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
                                        <span style="font-weight: 700; color: var(--admin-gold); font-size: 14px;">
                                            <?= Helper::formatVND($roomPrice) ?>
                                        </span>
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
                                                data-number="<?= htmlspecialchars($rm['room_number']) ?>"
                                                data-type-id="<?= $rm['room_type_id'] ?>"
                                                data-floor="<?= $rm['floor'] ?>"
                                                data-guests="<?= $roomGuests ?>"
                                                data-price="<?= $rm['price'] ?? '' ?>"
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
                <!-- DÒNG 1: HẠNG PHÒNG & SỐ PHÒNG & TẦNG & SỐ NGƯỜI -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-admin">
                        <label class="form-label-admin">Hạng Phòng (Đánh dấu phân loại) *</label>
                        <select name="room_type_id" id="edit_room_type_id" required class="form-control-admin">
                            <?php foreach ($roomTypes as $rt): ?>
                                <option value="<?= $rt['id'] ?>"><?= htmlspecialchars($rt['name']) ?> (Mặc định: <?= Helper::formatVND($rt['base_price']) ?>/đêm)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-admin">
                        <label class="form-label-admin">Số Phòng (Mã Buồng) *</label>
                        <input type="text" name="room_number" id="edit_room_number" required class="form-control-admin">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-admin">
                        <label class="form-label-admin">Tầng *</label>
                        <input type="number" name="floor" id="edit_floor" min="1" max="50" required class="form-control-admin">
                    </div>

                    <div class="form-group-admin">
                        <label class="form-label-admin">Số Người Tối Đa (Khách) *</label>
                        <input type="number" name="max_guests" id="edit_max_guests" min="1" max="10" required class="form-control-admin">
                    </div>
                </div>

                <!-- DÒNG 2: GIÁ RIÊNG & VIEW & GIƯỜNG & DIỆN TÍCH -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-admin">
                        <label class="form-label-admin">Giá Riêng / Đêm (VNĐ)</label>
                        <input type="number" name="price" id="edit_price" placeholder="Để trống để dùng giá hạng phòng" min="100000" step="50000" class="form-control-admin">
                    </div>

                    <div class="form-group-admin">
                        <label class="form-label-admin">Hướng Nhìn (View)</label>
                        <input type="text" name="view_direction" id="edit_view_direction" placeholder="Ví dụ: Ocean View, Garden View..." class="form-control-admin">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-admin">
                        <label class="form-label-admin">Loại Giường</label>
                        <input type="text" name="bed_type" id="edit_bed_type" placeholder="Ví dụ: 1 King Bed, 2 Twin Beds..." class="form-control-admin">
                    </div>

                    <div class="form-group-admin">
                        <label class="form-label-admin">Diện Tích (m²)</label>
                        <input type="number" name="size_m2" id="edit_size_m2" placeholder="Ví dụ: 45..." min="15" max="500" class="form-control-admin">
                    </div>
                </div>

                <!-- DÒNG 3: ẢNH PHÒNG & UPLOAD -->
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

<!-- MODAL 2: CHỈNH SỬA THÔNG SỐ HẠNG PHÒNG (VIP / STANDARD) -->
<div id="editTierModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title" id="tierModalTitle">Chỉnh Sửa Hạng Phòng</h3>
            <button type="button" class="modal-close-btn" id="tierModalCloseBtn">&times;</button>
        </div>
        <form action="<?= $baseUrl ?>adminRoom/update_type" method="POST">
            <input type="hidden" name="id" id="tier_id" value="">

            <div class="modal-body">
                <div class="form-group-admin">
                    <label class="form-label-admin">Tên Hạng Phòng *</label>
                    <input type="text" name="name" id="tier_name" required class="form-control-admin">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-admin">
                        <label class="form-label-admin">Giá Cơ Bản / Đêm (VNĐ) *</label>
                        <input type="number" name="base_price" id="tier_price" required min="100000" step="50000" class="form-control-admin">
                    </div>

                    <div class="form-group-admin">
                        <label class="form-label-admin">Diện Tích (m²)</label>
                        <input type="number" name="size_m2" id="tier_size" min="15" max="500" class="form-control-admin">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-admin">
                        <label class="form-label-admin">Loại Giường</label>
                        <input type="text" name="bed_type" id="tier_bed" class="form-control-admin">
                    </div>

                    <div class="form-group-admin">
                        <label class="form-label-admin">Hướng Nhìn (View)</label>
                        <input type="text" name="view_direction" id="tier_view" class="form-control-admin">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-admin">
                        <label class="form-label-admin">Sức Chứa Người Lớn</label>
                        <input type="number" name="capacity_adults" id="tier_adults" min="1" max="10" class="form-control-admin">
                    </div>

                    <div class="form-group-admin">
                        <label class="form-label-admin">Sức Chứa Trẻ Em</label>
                        <input type="number" name="capacity_children" id="tier_children" min="0" max="6" class="form-control-admin">
                    </div>
                </div>

                <div class="form-group-admin">
                    <label class="form-label-admin">Link Ảnh Đại Diện Chính (URL)</label>
                    <input type="url" name="primary_image" id="tier_image" class="form-control-admin">
                </div>

                <div class="form-group-admin" style="margin-bottom: 0;">
                    <label class="form-label-admin">Mô Tả Hạng Phòng</label>
                    <textarea name="description" id="tier_desc" rows="3" class="form-control-admin"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-admin btn-admin-outline" id="tierModalCancelBtn">Hủy Bỏ</button>
                <button type="submit" class="btn-admin btn-admin-gold">Lưu Thông Số</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 3: QUẢN LÝ THƯ VIỆN ẢNH (GALLERY) -->
<div id="galleryModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title" id="galleryModalTitle">Thư Viện Ảnh Hạng Phòng</h3>
            <button type="button" class="modal-close-btn" id="galleryModalCloseBtn">&times;</button>
        </div>

        <div class="modal-body">
            <!-- FORM THÊM ẢNH MỚI VÀO THƯ VIỆN -->
            <div style="background: #F8FAFC; border: 1px dashed var(--admin-border); border-radius: 10px; padding: 16px; margin-bottom: 20px;">
                <h4 style="font-size: 13px; font-weight: 700; color: var(--admin-navy); margin-bottom: 10px;">+ Thêm Ảnh Mới Vào Album</h4>
                <form action="<?= $baseUrl ?>adminRoom/add_image" method="POST" style="display: grid; grid-template-columns: 1fr auto auto; gap: 10px; align-items: center;">
                    <input type="hidden" name="room_type_id" id="gallery_room_type_id" value="">
                    
                    <input type="url" name="image_url" required placeholder="Dán URL ảnh (Unsplash, CDN...)" class="form-control-admin" style="padding: 8px 12px; font-size: 13px;">

                    <label style="font-size: 12px; display: flex; align-items: center; gap: 6px; cursor: pointer; white-space: nowrap;">
                        <input type="checkbox" name="is_primary" value="1"> Đặt làm ảnh đại diện
                    </label>

                    <button type="submit" class="btn-admin btn-admin-primary" style="height: 38px; padding: 0 16px; font-size: 13px; white-space: nowrap;">Thêm Ảnh</button>
                </form>
            </div>

            <!-- DANH SÁCH ẢNH TRONG ALBUM -->
            <h4 style="font-size: 13px; font-weight: 700; color: var(--admin-navy);">Các Hình Ảnh Đang Có Trong Thư Viện</h4>
            <div id="gallery_container" class="gallery-grid"></div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-admin btn-admin-outline" id="galleryModalDoneBtn">Đóng Thư Viện</button>
        </div>
    </div>
</div>

<script>
const roomTypeImages = <?= json_encode($imagesByRoomType) ?>;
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
            document.getElementById('edit_room_number').value = btn.getAttribute('data-number');
            document.getElementById('edit_room_type_id').value = btn.getAttribute('data-type-id');
            document.getElementById('edit_floor').value = btn.getAttribute('data-floor');
            document.getElementById('edit_max_guests').value = btn.getAttribute('data-guests') || 2;
            document.getElementById('edit_price').value = btn.getAttribute('data-price') || '';
            document.getElementById('edit_view_direction').value = btn.getAttribute('data-view') || '';
            document.getElementById('edit_bed_type').value = btn.getAttribute('data-bed') || '';
            document.getElementById('edit_size_m2').value = btn.getAttribute('data-size') || '';
            document.getElementById('edit_image_url').value = btn.getAttribute('data-image') || '';
            document.getElementById('edit_img_preview').src = btn.getAttribute('data-image-preview') || 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&auto=format&fit=crop&q=80';
            document.getElementById('edit_status').value = btn.getAttribute('data-status');
            document.getElementById('edit_notes').value = btn.getAttribute('data-notes') || '';

            document.getElementById('modalEditTitle').textContent = `Chỉnh Sửa Phòng: ${btn.getAttribute('data-number')}`;
            roomModal.classList.add('open');
        });
    });

    function closeRoomModal() { roomModal.classList.remove('open'); }
    if (roomCloseBtn) roomCloseBtn.addEventListener('click', closeRoomModal);
    if (roomCancelBtn) roomCancelBtn.addEventListener('click', closeRoomModal);
    if (roomModal) roomModal.addEventListener('click', e => { if (e.target === roomModal) closeRoomModal(); });

    // 3. MODAL SỬA HẠNG PHÒNG (VIP / STANDARD)
    const tierModal = document.getElementById('editTierModal');
    const tierCloseBtn = document.getElementById('tierModalCloseBtn');
    const tierCancelBtn = document.getElementById('tierModalCancelBtn');

    document.querySelectorAll('.btn-edit-tier').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('tier_id').value = btn.getAttribute('data-id');
            document.getElementById('tier_name').value = btn.getAttribute('data-name');
            document.getElementById('tier_price').value = btn.getAttribute('data-price');
            document.getElementById('tier_size').value = btn.getAttribute('data-size');
            document.getElementById('tier_bed').value = btn.getAttribute('data-bed');
            document.getElementById('tier_adults').value = btn.getAttribute('data-adults');
            document.getElementById('tier_children').value = btn.getAttribute('data-children');
            document.getElementById('tier_view').value = btn.getAttribute('data-view');
            document.getElementById('tier_desc').value = btn.getAttribute('data-desc');
            document.getElementById('tier_image').value = btn.getAttribute('data-image');

            document.getElementById('tierModalTitle').textContent = `Chỉnh Sửa Hạng Phòng ${btn.getAttribute('data-name')}`;
            tierModal.classList.add('open');
        });
    });

    function closeTierModal() { tierModal.classList.remove('open'); }
    if (tierCloseBtn) tierCloseBtn.addEventListener('click', closeTierModal);
    if (tierCancelBtn) tierCancelBtn.addEventListener('click', closeTierModal);
    if (tierModal) tierModal.addEventListener('click', e => { if (e.target === tierModal) closeTierModal(); });

    // 4. MODAL QUẢN LÝ ALBUM ẢNH
    const galleryModal = document.getElementById('galleryModal');
    const galleryCloseBtn = document.getElementById('galleryModalCloseBtn');
    const galleryDoneBtn = document.getElementById('galleryModalDoneBtn');
    const galleryContainer = document.getElementById('gallery_container');
    const galleryRoomTypeIdInput = document.getElementById('gallery_room_type_id');
    const galleryModalTitle = document.getElementById('galleryModalTitle');

    document.querySelectorAll('.btn-manage-gallery').forEach(btn => {
        btn.addEventListener('click', () => {
            const roomTypeId = btn.getAttribute('data-id');
            const roomTypeName = btn.getAttribute('data-name');

            galleryRoomTypeIdInput.value = roomTypeId;
            galleryModalTitle.textContent = `Thư Viện Ảnh Hạng Phòng: ${roomTypeName}`;

            renderGalleryImages(roomTypeId);
            galleryModal.classList.add('open');
        });
    });

    function renderGalleryImages(typeId) {
        galleryContainer.innerHTML = '';
        const images = roomTypeImages[typeId] || [];

        if (images.length === 0) {
            galleryContainer.innerHTML = '<p style="grid-column: 1 / -1; color: var(--admin-text-muted); font-size: 13px; text-align: center; padding: 20px;">Chưa có ảnh nào trong thư viện. Dán link ảnh ở trên để thêm!</p>';
            return;
        }

        images.forEach(img => {
            const item = document.createElement('div');
            item.className = `gallery-item ${img.is_primary == 1 ? 'is-primary' : ''}`;
            item.innerHTML = `
                <img src="${img.image_url}" class="gallery-img" alt="Room image">
                ${img.is_primary == 1 ? '<span style="position: absolute; top: 4px; left: 4px; background: var(--admin-gold); color: #FFF; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 4px;">Đại Diện</span>' : ''}
                <div class="gallery-actions">
                    ${img.is_primary == 0 ? `
                        <form action="${baseUrl}adminRoom/set_primary_image" method="POST" style="margin: 0;">
                            <input type="hidden" name="room_type_id" value="${typeId}">
                            <input type="hidden" name="image_id" value="${img.id}">
                            <button type="submit" style="background: none; border: none; color: #FBBF24; cursor: pointer; font-size: 11px; font-weight: 600;" title="Đặt làm ảnh chính">★ Chính</button>
                        </form>
                    ` : '<span></span>'}
                    <form action="${baseUrl}adminRoom/delete_image" method="POST" style="margin: 0;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa ảnh này không?');">
                        <input type="hidden" name="image_id" value="${img.id}">
                        <button type="submit" style="background: none; border: none; color: #F87171; cursor: pointer; font-size: 11px; font-weight: 600;" title="Xóa ảnh này">✕ Xóa</button>
                    </form>
                </div>
            `;
            galleryContainer.appendChild(item);
        });
    }

    function closeGalleryModal() { galleryModal.classList.remove('open'); }
    if (galleryCloseBtn) galleryCloseBtn.addEventListener('click', closeGalleryModal);
    if (galleryDoneBtn) galleryDoneBtn.addEventListener('click', closeGalleryModal);
    if (galleryModal) galleryModal.addEventListener('click', e => { if (e.target === galleryModal) closeGalleryModal(); });
});
</script>
</body>
</html>
