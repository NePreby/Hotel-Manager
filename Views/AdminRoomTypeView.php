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
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý Hạng phòng | Hotel Manager Admin') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>Public/css/admin.css">
    <style>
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
            max-width: 680px;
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
        .modal-close-btn { background: none; border: none; font-size: 24px; color: var(--admin-text-muted); cursor: pointer; padding: 4px; }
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
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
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

            <!-- THÊM HẠNG PHÒNG MỚI (FORM) -->
            <div class="card" style="margin-bottom: 24px;">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Thêm Hạng Phòng Mới (Hotel Manager)</h3>
                        <p style="font-size: 13px; color: var(--admin-text-muted); margin-top: 4px;">Khởi tạo loại phòng/biệt thự nghỉ dưỡng mới kèm mức giá cơ bản và thông số diện tích, tiện nghi.</p>
                    </div>
                </div>
                <form action="<?= $baseUrl ?>adminRoomType/store" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; align-items: flex-end;">
                    <div style="grid-column: span 2;">
                        <label class="form-label-admin">Tên Hạng Phòng / Biệt Thự *</label>
                        <input type="text" name="name" required placeholder="Ví dụ: Executive Oceanfront Suite, Grand Pool Villa" class="form-control-admin">
                    </div>

                    <div>
                        <label class="form-label-admin">Giá Cơ Bản / Đêm (VNĐ) *</label>
                        <input type="number" name="base_price" required min="100000" step="50000" placeholder="2500000" class="form-control-admin">
                    </div>

                    <div>
                        <label class="form-label-admin">Diện Tích (m²)</label>
                        <input type="number" name="size_m2" value="45" min="15" max="500" class="form-control-admin">
                    </div>

                    <div>
                        <label class="form-label-admin">Loại Giường</label>
                        <select name="bed_type" class="form-control-admin">
                            <option value="1 King Bed">1 King Bed (Cỡ lớn)</option>
                            <option value="2 Twin Beds">2 Twin Beds (Giường đơn)</option>
                            <option value="1 Queen Bed">1 Queen Bed</option>
                            <option value="2 King Beds">2 King Beds (Villa)</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label-admin">Sức Chứa Người Lớn</label>
                        <input type="number" name="capacity_adults" value="2" min="1" max="10" class="form-control-admin">
                    </div>

                    <div>
                        <label class="form-label-admin">Sức Chứa Trẻ Em</label>
                        <input type="number" name="capacity_children" value="1" min="0" max="6" class="form-control-admin">
                    </div>

                    <div>
                        <label class="form-label-admin">Hướng Nhìn (View)</label>
                        <select name="view_direction" class="form-control-admin">
                            <option value="Ocean View">Hướng Biển (Ocean View)</option>
                            <option value="Beachfront">Sát Biển (Beachfront)</option>
                            <option value="Garden View">Hướng Vườn Nhiệt Đới (Garden View)</option>
                            <option value="City View">Hướng Thành Phố (City View)</option>
                            <option value="Pool View">Hướng Hồ Bơi (Pool View)</option>
                        </select>
                    </div>

                    <div style="grid-column: span 2;">
                        <label class="form-label-admin">Link Ảnh Đại Diện Ban Đầu (URL)</label>
                        <input type="url" name="primary_image" placeholder="https://images.unsplash.com/photo-..." class="form-control-admin">
                    </div>

                    <div style="grid-column: span 2;">
                        <label class="form-label-admin">Trạng Thái Hoạt Động</label>
                        <select name="status" class="form-control-admin">
                            <option value="active">Đang mở bán (Active)</option>
                            <option value="inactive">Tạm ngưng đón khách (Inactive)</option>
                        </select>
                    </div>

                    <div style="grid-column: 1 / -1;">
                        <label class="form-label-admin">Mô Tả Hạng Phòng</label>
                        <textarea name="description" rows="2" placeholder="Không gian sang trọng với bồn tắm nằm cao cấp, ban công ngắm biển..." class="form-control-admin"></textarea>
                    </div>

                    <div style="grid-column: 1 / -1; text-align: right;">
                        <button type="submit" class="btn-admin btn-admin-primary" style="height: 42px; padding: 0 28px;">+ Tạo Hạng Phòng Mới</button>
                    </div>
                </form>
            </div>

            <!-- DANH SÁCH CÁC HẠNG PHÒNG HIỆN CÓ CỦA HOTEL MANAGER -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Danh Sách Hạng Phòng Khách Sạn Hotel Manager</h3>
                        <p style="font-size: 13px; color: var(--admin-text-muted); margin-top: 4px;">Tổng cộng <strong><?= count($roomTypes) ?></strong> hạng phòng thuộc khách sạn <?= htmlspecialchars($hotel['name'] ?? 'Hotel Manager') ?>.</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Ảnh</th>
                                <th>Tên Hạng Phòng</th>
                                <th>Giá Cơ Bản</th>
                                <th>Quy Cách / Giường</th>
                                <th>Diện Tích</th>
                                <th>Buồng Phòng</th>
                                <th>Thư Viện Ảnh</th>
                                <th>Trạng Thái</th>
                                <th style="text-align: right;">Hành Động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($roomTypes as $rt): ?>
                                <tr>
                                    <td style="width: 70px;">
                                        <img src="<?= htmlspecialchars($rt['primary_image']) ?>" alt="<?= htmlspecialchars($rt['name']) ?>" style="width: 60px; height: 42px; object-fit: cover; border-radius: 6px; border: 1px solid var(--admin-border);">
                                    </td>
                                    <td>
                                        <strong style="color: var(--admin-navy); font-size: 14px;"><?= htmlspecialchars($rt['name']) ?></strong>
                                        <div style="font-size: 12px; color: var(--admin-text-muted); margin-top: 2px;">
                                            <?= htmlspecialchars($rt['view_direction']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <strong style="color: var(--admin-gold); font-size: 14px;"><?= Helper::formatVND($rt['base_price']) ?></strong>
                                        <span style="font-size: 11px; color: var(--admin-text-muted);">/ đêm</span>
                                    </td>
                                    <td>
                                        <span><?= htmlspecialchars($rt['bed_type']) ?></span>
                                        <div style="font-size: 11px; color: var(--admin-text-muted);">
                                            <?= $rt['capacity_adults'] ?> NL &bull; <?= $rt['capacity_children'] ?> TE
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600;"><?= $rt['size_m2'] ?> m²</span>
                                    </td>
                                    <td>
                                        <span style="background: #F1F5F9; padding: 4px 10px; border-radius: 4px; font-weight: 700; font-size: 12px;">
                                            <?= $rt['total_physical_rooms'] ?> buồng
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" 
                                                class="btn-action-sm btn-action-gallery btn-manage-gallery"
                                                data-id="<?= $rt['id'] ?>"
                                                data-name="<?= htmlspecialchars($rt['name']) ?>">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            Ảnh (<?= $rt['total_images'] ?>)
                                        </button>
                                    </td>
                                    <td>
                                        <span class="badge-status <?= $rt['status'] === 'active' ? 'available' : 'maintenance' ?>">
                                            <?= $rt['status'] === 'active' ? 'Đang mở' : 'Tạm ngưng' ?>
                                        </span>
                                    </td>
                                    <td style="text-align: right; white-space: nowrap;">
                                        <!-- NÚT SỬA HẠNG PHÒNG -->
                                        <button type="button" 
                                                class="btn-action-sm btn-action-edit btn-edit-roomtype"
                                                data-id="<?= $rt['id'] ?>"
                                                data-name="<?= htmlspecialchars($rt['name']) ?>"
                                                data-price="<?= $rt['base_price'] ?>"
                                                data-size="<?= $rt['size_m2'] ?>"
                                                data-bed="<?= htmlspecialchars($rt['bed_type']) ?>"
                                                data-adults="<?= $rt['capacity_adults'] ?>"
                                                data-children="<?= $rt['capacity_children'] ?>"
                                                data-view="<?= htmlspecialchars($rt['view_direction']) ?>"
                                                data-desc="<?= htmlspecialchars($rt['description'] ?? '') ?>"
                                                data-status="<?= htmlspecialchars($rt['status']) ?>"
                                                data-image="<?= htmlspecialchars($rt['primary_image']) ?>">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            Sửa
                                        </button>

                                        <!-- NÚT XÓA HẠNG PHÒNG -->
                                        <form action="<?= $baseUrl ?>adminRoomType/delete" method="POST" style="display: inline-block; margin-left: 6px;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa hạng phòng <?= htmlspecialchars($rt['name']) ?> không?');">
                                            <input type="hidden" name="id" value="<?= $rt['id'] ?>">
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

<!-- MODAL SỬA HẠNG PHÒNG -->
<div id="editRoomTypeModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title" id="editModalTitle">Chỉnh Sửa Hạng Phòng</h3>
            <button type="button" class="modal-close-btn" id="editModalCloseBtn">&times;</button>
        </div>
        <form action="<?= $baseUrl ?>adminRoomType/update" method="POST">
            <input type="hidden" name="id" id="edit_id" value="">

            <div class="modal-body">
                <div class="form-group-admin">
                    <label class="form-label-admin">Tên Hạng Phòng / Biệt Thự *</label>
                    <input type="text" name="name" id="edit_name" required class="form-control-admin">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-admin">
                        <label class="form-label-admin">Giá Cơ Bản / Đêm (VNĐ) *</label>
                        <input type="number" name="base_price" id="edit_price" required min="100000" step="50000" class="form-control-admin">
                    </div>

                    <div class="form-group-admin">
                        <label class="form-label-admin">Diện Tích (m²)</label>
                        <input type="number" name="size_m2" id="edit_size" min="15" max="500" class="form-control-admin">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-admin">
                        <label class="form-label-admin">Loại Giường</label>
                        <select name="bed_type" id="edit_bed" class="form-control-admin">
                            <option value="1 King Bed">1 King Bed (Cỡ lớn)</option>
                            <option value="2 Twin Beds">2 Twin Beds (Giường đơn)</option>
                            <option value="1 Queen Bed">1 Queen Bed</option>
                            <option value="2 King Beds">2 King Beds (Villa)</option>
                        </select>
                    </div>

                    <div class="form-group-admin">
                        <label class="form-label-admin">Hướng Nhìn (View)</label>
                        <select name="view_direction" id="edit_view" class="form-control-admin">
                            <option value="Ocean View">Hướng Biển (Ocean View)</option>
                            <option value="Beachfront">Sát Biển (Beachfront)</option>
                            <option value="Garden View">Hướng Vườn Nhiệt Đới (Garden View)</option>
                            <option value="City View">Hướng Thành Phố (City View)</option>
                            <option value="Pool View">Hướng Hồ Bơi (Pool View)</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-group-admin">
                        <label class="form-label-admin">Sức Chứa Người Lớn</label>
                        <input type="number" name="capacity_adults" id="edit_adults" min="1" max="10" class="form-control-admin">
                    </div>

                    <div class="form-group-admin">
                        <label class="form-label-admin">Sức Chứa Trẻ Em</label>
                        <input type="number" name="capacity_children" id="edit_children" min="0" max="6" class="form-control-admin">
                    </div>
                </div>

                <div class="form-group-admin">
                    <label class="form-label-admin">Link Ảnh Đại Diện Chính (URL)</label>
                    <input type="url" name="primary_image" id="edit_image" class="form-control-admin">
                </div>

                <div class="form-group-admin">
                    <label class="form-label-admin">Trạng Thái</label>
                    <select name="status" id="edit_status" class="form-control-admin">
                        <option value="active">Đang mở bán (Active)</option>
                        <option value="inactive">Tạm ngưng đón khách (Inactive)</option>
                    </select>
                </div>

                <div class="form-group-admin" style="margin-bottom: 0;">
                    <label class="form-label-admin">Mô Tả Hạng Phòng</label>
                    <textarea name="description" id="edit_desc" rows="3" class="form-control-admin"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-admin btn-admin-outline" id="editModalCancelBtn">Hủy Bỏ</button>
                <button type="submit" class="btn-admin btn-admin-gold">Lưu Thay Đổi</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL QUẢN LÝ THƯ VIỆN ẢNH (GALLERY) -->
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
                <form action="<?= $baseUrl ?>adminRoomType/add_image" method="POST" style="display: grid; grid-template-columns: 1fr auto auto; gap: 10px; align-items: center;">
                    <input type="hidden" name="room_type_id" id="gallery_room_type_id" value="">
                    
                    <input type="url" name="image_url" required placeholder="Dán đường dẫn ảnh (URL Unsplash, CDN...)" class="form-control-admin" style="padding: 8px 12px; font-size: 13px;">

                    <label style="font-size: 12px; display: flex; align-items: center; gap: 6px; cursor: pointer; white-space: nowrap;">
                        <input type="checkbox" name="is_primary" value="1"> Đặt làm ảnh đại diện
                    </label>

                    <button type="submit" class="btn-admin btn-admin-primary" style="height: 38px; padding: 0 16px; font-size: 13px; white-space: nowrap;">Thêm Ảnh</button>
                </form>
            </div>

            <!-- DANH SÁCH ẢNH TRONG ALBUM -->
            <h4 style="font-size: 13px; font-weight: 700; color: var(--admin-navy);">Các Hình Ảnh Đang Có Trong Thư Viện</h4>
            <div id="gallery_container" class="gallery-grid">
                <!-- JS SẼ RENDER DANH SÁCH ẢNH TẠI ĐÂY -->
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-admin btn-admin-outline" id="galleryModalDoneBtn">Đóng Thư Viện</button>
        </div>
    </div>
</div>

<!-- DỮ LIỆU ALBUM ẢNH DẠNG JSON TRUYỀN CHO JS -->
<script>
const roomTypeImages = <?= json_encode($imagesByRoomType) ?>;
const baseUrl = <?= json_encode($baseUrl) ?>;

document.addEventListener('DOMContentLoaded', () => {
    // 1. MODAL SỬA HẠNG PHÒNG
    const editModal = document.getElementById('editRoomTypeModal');
    const editCloseBtn = document.getElementById('editModalCloseBtn');
    const editCancelBtn = document.getElementById('editModalCancelBtn');

    document.querySelectorAll('.btn-edit-roomtype').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit_id').value = btn.getAttribute('data-id');
            document.getElementById('edit_name').value = btn.getAttribute('data-name');
            document.getElementById('edit_price').value = btn.getAttribute('data-price');
            document.getElementById('edit_size').value = btn.getAttribute('data-size');
            document.getElementById('edit_bed').value = btn.getAttribute('data-bed');
            document.getElementById('edit_adults').value = btn.getAttribute('data-adults');
            document.getElementById('edit_children').value = btn.getAttribute('data-children');
            document.getElementById('edit_view').value = btn.getAttribute('data-view');
            document.getElementById('edit_desc').value = btn.getAttribute('data-desc');
            document.getElementById('edit_status').value = btn.getAttribute('data-status');
            document.getElementById('edit_image').value = btn.getAttribute('data-image');

            document.getElementById('editModalTitle').textContent = `Chỉnh Sửa Hạng Phòng: ${btn.getAttribute('data-name')}`;
            editModal.classList.add('open');
        });
    });

    function closeEditModal() { editModal.classList.remove('open'); }
    if (editCloseBtn) editCloseBtn.addEventListener('click', closeEditModal);
    if (editCancelBtn) editCancelBtn.addEventListener('click', closeEditModal);
    if (editModal) editModal.addEventListener('click', e => { if (e.target === editModal) closeEditModal(); });

    // 2. MODAL QUẢN LÝ ALBUM ẢNH (GALLERY)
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
            galleryContainer.innerHTML = '<p style="grid-column: 1 / -1; color: var(--admin-text-muted); font-size: 13px; text-align: center; padding: 20px;">Chưa có ảnh nào trong thư viện của hạng phòng này. Hãy dán link ảnh ở trên để thêm!</p>';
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
                        <form action="${baseUrl}adminRoomType/set_primary_image" method="POST" style="margin: 0;">
                            <input type="hidden" name="room_type_id" value="${typeId}">
                            <input type="hidden" name="image_id" value="${img.id}">
                            <button type="submit" style="background: none; border: none; color: #FBBF24; cursor: pointer; font-size: 11px; font-weight: 600;" title="Đặt làm ảnh chính">★ Chính</button>
                        </form>
                    ` : '<span></span>'}
                    <form action="${baseUrl}adminRoomType/delete_image" method="POST" style="margin: 0;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa ảnh này không?');">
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
