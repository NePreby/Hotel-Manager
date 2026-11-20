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
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý Buồng phòng | Hotel Manager Admin') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>Public/css/admin.css">
    <style>
        .view-tabs {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
            border-bottom: 2px solid var(--admin-border);
            padding-bottom: 2px;
        }
        .view-tab-btn {
            background: none;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 700;
            color: var(--admin-text-muted);
            cursor: pointer;
            border-bottom: 3px solid transparent;
            margin-bottom: -4px;
            transition: all 0.2s ease;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .view-tab-btn.active {
            color: var(--admin-navy);
            border-bottom-color: var(--admin-gold);
        }
        .view-tab-btn:hover:not(.active) {
            color: var(--admin-navy);
        }
        .tab-pane {
            display: none;
        }
        .tab-pane.active {
            display: block;
        }
        /* MODAL STYLES */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }
        .modal-overlay.open {
            display: flex;
        }
        .modal-box {
            background: #FFFFFF;
            width: 100%;
            max-width: 580px;
            border-radius: 14px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            animation: modalFadeIn 0.25s ease-out;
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
        .modal-title {
            font-size: 17px;
            font-weight: 700;
            color: var(--admin-navy);
        }
        .modal-close-btn {
            background: none;
            border: none;
            font-size: 22px;
            color: var(--admin-text-muted);
            cursor: pointer;
            line-height: 1;
            padding: 4px;
        }
        .modal-close-btn:hover {
            color: var(--admin-danger);
        }
        .modal-body {
            padding: 24px;
        }
        .modal-footer {
            padding: 16px 24px;
            background: #F8FAFC;
            border-top: 1px solid var(--admin-border);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }
        .form-group-admin {
            margin-bottom: 16px;
        }
        .form-label-admin {
            font-size: 12px;
            font-weight: 700;
            color: var(--admin-text-muted);
            display: block;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .form-control-admin {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--admin-border);
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            background: #FFFFFF;
            transition: border-color 0.15s ease;
        }
        .form-control-admin:focus {
            outline: none;
            border-color: var(--admin-gold);
            box-shadow: 0 0 0 3px rgba(197, 160, 89, 0.15);
        }
        .btn-action-sm {
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-family: inherit;
            transition: opacity 0.15s ease;
        }
        .btn-action-edit {
            background: #FEF3C7;
            color: #92400E;
            border: 1px solid #FDE68A;
        }
        .btn-action-edit:hover {
            background: #FDE68A;
        }
        .btn-action-delete {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }
        .btn-action-delete:hover {
            background: #FECACA;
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

            <!-- THÊM PHÒNG MỚI (FORM) -->
            <div class="card" style="margin-bottom: 24px;">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Thêm Phòng Vật Lý Mới Vào Hệ Thống</h3>
                        <p style="font-size: 13px; color: var(--admin-text-muted); margin-top: 4px;">Khởi tạo số phòng, gắn với hạng phòng của khách sạn và đặt trạng thái ban đầu.</p>
                    </div>
                </div>
                <form action="<?= $baseUrl ?>adminRoom/store" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)) auto; gap: 16px; align-items: flex-end;">
                    <div>
                        <label class="form-label-admin">Hạng Phòng &amp; Khách Sạn *</label>
                        <select name="room_type_id" required class="form-control-admin">
                            <option value="">-- Chọn Hạng Phòng --</option>
                            <?php foreach ($roomTypes as $rt): ?>
                                <option value="<?= $rt['id'] ?>"><?= htmlspecialchars($rt['name']) ?> (<?= htmlspecialchars($rt['hotel_name']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="form-label-admin">Số Phòng (Mã Buồng) *</label>
                        <input type="text" name="room_number" required placeholder="Ví dụ: P.305, Villa-02" class="form-control-admin">
                    </div>

                    <div>
                        <label class="form-label-admin">Tầng *</label>
                        <input type="number" name="floor" value="1" min="1" max="50" required class="form-control-admin">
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
                        <label class="form-label-admin">Ghi Chú</label>
                        <input type="text" name="notes" placeholder="Hướng biển, gần thang máy..." class="form-control-admin">
                    </div>

                    <button type="submit" class="btn-admin btn-admin-primary" style="height: 42px; padding: 0 24px; white-space: nowrap;">+ Thêm Phòng</button>
                </form>
            </div>

            <!-- TAB ĐIỀU HƯỚNG VIEW: BẢNG DANH SÁCH CHI TIẾT VS SƠ ĐỒ MA TRẬN -->
            <div class="view-tabs">
                <button type="button" class="view-tab-btn active" data-tab="tab-table">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18M4 6h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z"></path></svg>
                    Danh Sách &amp; Quản Lý Chi Tiết (Sửa / Xóa)
                </button>
                <button type="button" class="view-tab-btn" data-tab="tab-matrix">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Sơ Đồ Ma Trận Buồng Phòng Trực Quan
                </button>
            </div>

            <!-- BỘ LỌC CHUNG VÀ TÌM KIẾM -->
            <div class="card" style="margin-bottom: 20px; padding: 16px 20px;">
                <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap; justify-content: space-between;">
                    <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                        <span style="font-size: 13px; font-weight: 700; color: var(--admin-navy);">Lọc theo khách sạn:</span>
                        <select id="admin_hotel_filter" class="form-control-admin" style="width: auto; min-width: 280px; padding: 8px 12px;">
                            <option value="all">-- Toàn bộ 20 khu nghỉ dưỡng --</option>
                            <?php foreach ($hotels as $h): ?>
                                <option value="<?= htmlspecialchars($h['name']) ?>"><?= htmlspecialchars($h['name']) ?></option>
                            <?php endforeach; ?>
                        </select>

                        <span style="font-size: 13px; font-weight: 700; color: var(--admin-navy); margin-left: 12px;">Tìm số phòng:</span>
                        <input type="text" id="admin_room_search" placeholder="Nhập số phòng (VD: 101, P.202)..." class="form-control-admin" style="width: 220px; padding: 8px 12px;">
                    </div>

                    <div style="font-size: 13px; color: var(--admin-text-muted);">
                        Tổng cộng: <strong style="color: var(--admin-navy); font-size: 15px;"><?= count($rooms) ?></strong> buồng phòng
                    </div>
                </div>
            </div>

            <!-- TAB 1: BẢNG DANH SÁCH CHI TIẾT (CÓ SỬA & XÓA) -->
            <div id="tab-table" class="tab-pane active">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Danh Sách Buồng Phòng &amp; Thao Tác Chỉnh Sửa / Xóa</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="admin-table" id="room_detail_table">
                            <thead>
                                <tr>
                                    <th>Số Phòng</th>
                                    <th>Khách Sạn &amp; Khu Vực</th>
                                    <th>Hạng Phòng</th>
                                    <th>Tầng</th>
                                    <th>Trạng Thái</th>
                                    <th>Ghi Chú</th>
                                    <th style="text-align: right;">Hành Động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($rooms)): ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 36px; color: var(--admin-text-muted);">Chưa có phòng vật lý nào trong hệ thống.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($rooms as $rm): ?>
                                        <tr class="room-row-item" 
                                            data-hotel="<?= htmlspecialchars($rm['hotel_name']) ?>" 
                                            data-room-number="<?= htmlspecialchars(strtolower($rm['room_number'])) ?>">
                                            <td>
                                                <strong style="font-size: 15px; color: var(--admin-navy);">P. <?= htmlspecialchars($rm['room_number']) ?></strong>
                                            </td>
                                            <td>
                                                <span style="font-weight: 600; color: var(--admin-text);"><?= htmlspecialchars($rm['hotel_name']) ?></span>
                                            </td>
                                            <td>
                                                <span style="color: var(--admin-text-muted);"><?= htmlspecialchars($rm['room_type_name']) ?></span>
                                            </td>
                                            <td>
                                                <span style="background: #F1F5F9; padding: 4px 10px; border-radius: 4px; font-weight: 600; font-size: 12px;">Tầng <?= htmlspecialchars($rm['floor']) ?></span>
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
                                                        data-status="<?= htmlspecialchars($rm['status']) ?>"
                                                        data-notes="<?= htmlspecialchars($rm['notes'] ?? '') ?>">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                    Sửa
                                                </button>

                                                <!-- NÚT XÓA PHÒNG -->
                                                <form action="<?= $baseUrl ?>adminRoom/delete" method="POST" style="display: inline-block; margin-left: 6px;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa phòng <?= htmlspecialchars($rm['room_number']) ?> không? Thao tác này sẽ không thể khôi phục!');">
                                                    <input type="hidden" name="room_id" value="<?= $rm['id'] ?>">
                                                    <button type="submit" class="btn-action-sm btn-action-delete">
                                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                        Xóa
                                                    </button>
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

            <!-- TAB 2: MA TRẬN SƠ ĐỒ BUỒNG PHÒNG TRỰC QUAN -->
            <div id="tab-matrix" class="tab-pane">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Sơ Đồ Ma Trận Buồng Phòng Trực Quan</h3>
                            <p style="font-size: 13px; color: var(--admin-text-muted); margin-top: 4px;">Theo dõi trạng thái thời gian thực và cập nhật nhanh buồng phòng.</p>
                        </div>

                        <!-- CHÚ THÍCH MÀU TRẠNG THÁI -->
                        <div style="display: flex; gap: 16px; font-size: 12px; flex-wrap: wrap;">
                            <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #D1FAE5; border: 1px solid #10B981; border-radius: 3px;"></span> Trống (Available)</span>
                            <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #FEE2E2; border: 1px solid #EF4444; border-radius: 3px;"></span> Có khách (Occupied)</span>
                            <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #FEF3C7; border: 1px solid #F59E0B; border-radius: 3px;"></span> Dọn dẹp (Cleaning)</span>
                            <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #E2E8F0; border: 1px solid #64748B; border-radius: 3px;"></span> Bảo trì (Maintenance)</span>
                        </div>
                    </div>

                    <div class="room-matrix-grid" id="admin_room_grid">
                        <?php foreach ($rooms as $rm): ?>
                            <div class="room-cell status-<?= htmlspecialchars($rm['status']) ?> admin-room-item" 
                                 data-hotel="<?= htmlspecialchars($rm['hotel_name']) ?>"
                                 data-room-number="<?= htmlspecialchars(strtolower($rm['room_number'])) ?>">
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

                                <!-- THAO TÁC NHANH TRÊN CARD -->
                                <div style="display: flex; gap: 6px; margin-top: 10px; align-items: center;">
                                    <form action="<?= $baseUrl ?>adminRoom/update_status" method="POST" style="flex: 1;">
                                        <input type="hidden" name="room_id" value="<?= $rm['id'] ?>">
                                        <select name="status" onchange="this.form.submit()" style="width: 100%; padding: 6px 8px; font-size: 11px; border: 1px solid var(--admin-border); border-radius: 6px; background: #FFFFFF; font-family: inherit; font-weight: 500;">
                                            <option value="available" <?= ($rm['status'] === 'available') ? 'selected' : '' ?>>Đổi: Trống</option>
                                            <option value="occupied" <?= ($rm['status'] === 'occupied') ? 'selected' : '' ?>>Đổi: Có khách</option>
                                            <option value="cleaning" <?= ($rm['status'] === 'cleaning') ? 'selected' : '' ?>>Đổi: Dọn dẹp</option>
                                            <option value="maintenance" <?= ($rm['status'] === 'maintenance') ? 'selected' : '' ?>>Đổi: Bảo trì</option>
                                        </select>
                                    </form>

                                    <button type="button" 
                                            class="btn-action-sm btn-action-edit btn-edit-room" 
                                            title="Chỉnh sửa thông tin phòng"
                                            data-id="<?= $rm['id'] ?>"
                                            data-number="<?= htmlspecialchars($rm['room_number']) ?>"
                                            data-type-id="<?= $rm['room_type_id'] ?>"
                                            data-floor="<?= $rm['floor'] ?>"
                                            data-status="<?= htmlspecialchars($rm['status']) ?>"
                                            data-notes="<?= htmlspecialchars($rm['notes'] ?? '') ?>"
                                            style="padding: 6px 8px;">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- MODAL CHỈNH SỬA THÔNG TIN PHÒNG -->
<div id="editRoomModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title" id="modalEditTitle">Chỉnh Sửa Thông Tin Phòng</h3>
            <button type="button" class="modal-close-btn" id="modalCloseBtn">&times;</button>
        </div>
        <form action="<?= $baseUrl ?>adminRoom/update" method="POST">
            <input type="hidden" name="room_id" id="edit_room_id" value="">

            <div class="modal-body">
                <div class="form-group-admin">
                    <label class="form-label-admin">Hạng Phòng &amp; Khách Sạn *</label>
                    <select name="room_type_id" id="edit_room_type_id" required class="form-control-admin">
                        <?php foreach ($roomTypes as $rt): ?>
                            <option value="<?= $rt['id'] ?>"><?= htmlspecialchars($rt['name']) ?> (<?= htmlspecialchars($rt['hotel_name']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-admin">
                        <label class="form-label-admin">Số Phòng (Mã Buồng) *</label>
                        <input type="text" name="room_number" id="edit_room_number" required class="form-control-admin">
                    </div>

                    <div class="form-group-admin">
                        <label class="form-label-admin">Tầng *</label>
                        <input type="number" name="floor" id="edit_floor" min="1" max="50" required class="form-control-admin">
                    </div>
                </div>

                <div class="form-group-admin">
                    <label class="form-label-admin">Trạng Thái Buồng Phòng *</label>
                    <select name="status" id="edit_status" required class="form-control-admin">
                        <option value="available">Trống (Sẵn sàng đón khách)</option>
                        <option value="occupied">Có khách đang lưu trú</option>
                        <option value="cleaning">Đang dọn dẹp vệ sinh</option>
                        <option value="maintenance">Bảo trì kỹ thuật</option>
                    </select>
                </div>

                <div class="form-group-admin" style="margin-bottom: 0;">
                    <label class="form-label-admin">Ghi Chú Chi Tiết</label>
                    <textarea name="notes" id="edit_notes" rows="3" class="form-control-admin" placeholder="Nhập ghi chú đặc điểm buồng phòng..."></textarea>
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
document.addEventListener('DOMContentLoaded', () => {
    // 1. CHUYỂN TAB ĐIỀU HƯỚNG (BẢNG DANH SÁCH VS SƠ ĐỒ MA TRẬN)
    const tabBtns = document.querySelectorAll('.view-tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-tab');
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));

            btn.classList.add('active');
            const targetPane = document.getElementById(targetId);
            if (targetPane) targetPane.classList.add('active');
        });
    });

    // 2. BỘ LỌC KHÁCH SẠN VÀ TÌM KIẾM SỐ PHÒNG
    const filterSelect = document.getElementById('admin_hotel_filter');
    const searchInput = document.getElementById('admin_room_search');
    const matrixItems = document.querySelectorAll('.admin-room-item');
    const tableRows = document.querySelectorAll('.room-row-item');

    function applyFilters() {
        const selectedHotel = filterSelect ? filterSelect.value : 'all';
        const searchKeyword = searchInput ? searchInput.value.trim().toLowerCase() : '';

        // Lọc trên Ma trận
        matrixItems.forEach(item => {
            const hotel = item.getAttribute('data-hotel');
            const roomNum = item.getAttribute('data-room-number') || '';
            const matchHotel = (selectedHotel === 'all' || hotel === selectedHotel);
            const matchSearch = (searchKeyword === '' || roomNum.includes(searchKeyword));

            item.style.display = (matchHotel && matchSearch) ? 'flex' : 'none';
        });

        // Lọc trên Bảng chi tiết
        tableRows.forEach(row => {
            const hotel = row.getAttribute('data-hotel');
            const roomNum = row.getAttribute('data-room-number') || '';
            const matchHotel = (selectedHotel === 'all' || hotel === selectedHotel);
            const matchSearch = (searchKeyword === '' || roomNum.includes(searchKeyword));

            row.style.display = (matchHotel && matchSearch) ? '' : 'none';
        });
    }

    if (filterSelect) filterSelect.addEventListener('change', applyFilters);
    if (searchInput) searchInput.addEventListener('input', applyFilters);

    // 3. MODAL CHỈNH SỬA PHÒNG
    const modal = document.getElementById('editRoomModal');
    const modalCloseBtn = document.getElementById('modalCloseBtn');
    const modalCancelBtn = document.getElementById('modalCancelBtn');
    const modalTitle = document.getElementById('modalEditTitle');

    const editIdInput = document.getElementById('edit_room_id');
    const editNumInput = document.getElementById('edit_room_number');
    const editTypeSelect = document.getElementById('edit_room_type_id');
    const editFloorInput = document.getElementById('edit_floor');
    const editStatusSelect = document.getElementById('edit_status');
    const editNotesText = document.getElementById('edit_notes');

    function openEditModal(btn) {
        const id = btn.getAttribute('data-id');
        const num = btn.getAttribute('data-number');
        const typeId = btn.getAttribute('data-type-id');
        const floor = btn.getAttribute('data-floor');
        const status = btn.getAttribute('data-status');
        const notes = btn.getAttribute('data-notes');

        editIdInput.value = id;
        editNumInput.value = num;
        editTypeSelect.value = typeId;
        editFloorInput.value = floor;
        editStatusSelect.value = status;
        editNotesText.value = notes;

        modalTitle.textContent = `Chỉnh Sửa Thông Tin Phòng ${num}`;
        modal.classList.add('open');
    }

    function closeModal() {
        modal.classList.remove('open');
    }

    document.querySelectorAll('.btn-edit-room').forEach(btn => {
        btn.addEventListener('click', () => openEditModal(btn));
    });

    if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeModal);
    if (modalCancelBtn) modalCancelBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }
});
</script>
</body>
</html>
