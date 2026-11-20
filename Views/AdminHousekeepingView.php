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
    <title><?= htmlspecialchars($pageTitle ?? 'Quản lý Buồng phòng & Trạng thái | Hotel Manager Admin') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>Public/css/admin.css">
    <style>
        /* KPI STATS CARDS */
        .status-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .status-kpi-card {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 20px 24px;
            border: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow-sm);
        }
        .status-kpi-card.kpi-available { border-left: 5px solid #10B981; }
        .status-kpi-card.kpi-occupied { border-left: 5px solid #EF4444; }
        .status-kpi-card.kpi-cleaning { border-left: 5px solid #F59E0B; background: #FFFDF5; }
        .status-kpi-card.kpi-maintenance { border-left: 5px solid #64748B; }

        .kpi-num {
            font-size: 32px;
            font-weight: 800;
            color: var(--admin-navy);
            line-height: 1;
            margin-top: 4px;
        }
        .kpi-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--admin-text-muted);
        }

        /* QUICK STATUS FILTER PILLS */
        .filter-pills {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .pill-btn {
            background: #FFFFFF;
            border: 1px solid var(--admin-border);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            color: var(--admin-text);
            cursor: pointer;
            transition: all 0.15s ease;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .pill-btn:hover {
            border-color: var(--admin-gold);
            color: var(--admin-navy);
        }
        .pill-btn.active {
            background: var(--admin-navy);
            color: #FFFFFF;
            border-color: var(--admin-navy);
        }
        .pill-btn.active-cleaning {
            background: #F59E0B;
            color: #FFFFFF;
            border-color: #F59E0B;
        }

        /* ROOM CELL CUSTOM STYLES */
        .room-cell-cleaning-alert {
            border: 2px dashed #F59E0B !important;
            animation: pulseCleaning 2s infinite ease-in-out;
        }
        @keyframes pulseCleaning {
            0%, 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.3); }
            50% { box-shadow: 0 0 0 6px rgba(245, 158, 11, 0); }
        }
        .btn-clean-done {
            background: #10B981;
            color: #FFFFFF;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            transition: background 0.15s ease;
        }
        .btn-clean-done:hover {
            background: #059669;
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

            <!-- HEADER & CHUYỂN NHANH -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
                <div>
                    <h2 style="font-size: 24px; font-weight: 800; color: var(--admin-navy);">Quản Lý Buồng Phòng</h2>
                    <p style="font-size: 13.5px; color: var(--admin-text-muted); margin-top: 4px;">
                        Theo dõi thời gian thực trạng thái buồng phòng, dọn dẹp vệ sinh và sẵn sàng đón khách.
                    </p>
                </div>

                <a href="<?= $baseUrl ?>adminRoom" class="btn-admin btn-admin-outline" style="padding: 10px 18px; font-size: 13px;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Quản Lý Phòng &rarr;
                </a>
            </div>

            <!-- KPI THỐNG KÊ TRẠNG THÁI PHÒNG THỜI GIAN THỰC -->
            <div class="status-kpi-grid">
                <div class="status-kpi-card kpi-available">
                    <div>
                        <div class="kpi-label">Phòng Trống</div>
                        <div class="kpi-num" style="color: #059669;"><?= $stats['available'] ?></div>
                    </div>
                    <span style="width: 44px; height: 44px; border-radius: 50%; background: #D1FAE5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 20px;">✓</span>
                </div>

                <div class="status-kpi-card kpi-occupied">
                    <div>
                        <div class="kpi-label">Đang Có Khách Lưu Trú</div>
                        <div class="kpi-num" style="color: #DC2626;"><?= $stats['occupied'] ?></div>
                    </div>
                    <span style="width: 44px; height: 44px; border-radius: 50%; background: #FEE2E2; color: #DC2626; display: flex; align-items: center; justify-content: center; font-size: 20px;">👤</span>
                </div>

                <div class="status-kpi-card kpi-cleaning">
                    <div>
                        <div class="kpi-label" style="color: #B45309;">Đang / Cần Dọn Dẹp</div>
                        <div class="kpi-num" style="color: #D97706;"><?= $stats['cleaning'] ?></div>
                    </div>
                    <span style="width: 44px; height: 44px; border-radius: 50%; background: #FEF3C7; color: #D97706; display: flex; align-items: center; justify-content: center; font-size: 20px;">🧹</span>
                </div>

                <div class="status-kpi-card kpi-maintenance">
                    <div>
                        <div class="kpi-label">Bảo Trì Kỹ Thuật</div>
                        <div class="kpi-num" style="color: #475569;"><?= $stats['maintenance'] ?></div>
                    </div>
                    <span style="width: 44px; height: 44px; border-radius: 50%; background: #E2E8F0; color: #475569; display: flex; align-items: center; justify-content: center; font-size: 20px;">⚙</span>
                </div>
            </div>

            <!-- BỘ LỌC TRẠNG THÁI NHANH (PILL BUTTONS) & TÌM KIẾM -->
            <div class="card" style="margin-bottom: 24px; padding: 18px 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                    <!-- PILL BUTTONS LỌC TRẠNG THÁI -->
                    <div class="filter-pills" style="margin-bottom: 0;">
                        <button type="button" class="pill-btn active" data-status-filter="all">
                            Tất cả (<?= $stats['total'] ?>)
                        </button>
                        <button type="button" class="pill-btn" data-status-filter="cleaning" style="color: #B45309;">
                            🧹 Cần Dọn Dẹp (<?= $stats['cleaning'] ?>)
                        </button>
                        <button type="button" class="pill-btn" data-status-filter="available" style="color: #059669;">
                            ✓ Phòng Trống (<?= $stats['available'] ?>)
                        </button>
                        <button type="button" class="pill-btn" data-status-filter="occupied" style="color: #DC2626;">
                            👤 Đang Có Khách (<?= $stats['occupied'] ?>)
                        </button>
                        <button type="button" class="pill-btn" data-status-filter="maintenance" style="color: #475569;">
                            ⚙ Bảo Trì (<?= $stats['maintenance'] ?>)
                        </button>
                    </div>

                    <!-- LỌC TẦNG & TÌM SỐ PHÒNG -->
                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <select id="hk_floor_filter" style="padding: 8px 12px; border: 1px solid var(--admin-border); border-radius: 8px; font-size: 13px;">
                            <option value="all">Tất cả các tầng</option>
                            <?php foreach ($floors as $f): ?>
                                <option value="<?= $f ?>">Tầng <?= $f ?></option>
                            <?php endforeach; ?>
                        </select>

                        <select id="hk_roomtype_filter" style="padding: 8px 12px; border: 1px solid var(--admin-border); border-radius: 8px; font-size: 13px; max-width: 200px;">
                            <option value="all">Tất cả hạng phòng</option>
                            <?php foreach ($roomTypes as $rt): ?>
                                <option value="<?= htmlspecialchars($rt['name']) ?>"><?= htmlspecialchars($rt['name']) ?></option>
                            <?php endforeach; ?>
                        </select>

                        <input type="text" id="hk_room_search" placeholder="Số phòng..." style="padding: 8px 12px; border: 1px solid var(--admin-border); border-radius: 8px; font-size: 13px; width: 140px;">
                    </div>
                </div>
            </div>

            <!-- SƠ ĐỒ MA TRẬN BUỒNG PHÒNG THỜI GIAN THỰC -->
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Sơ Đồ Ma Trận Buồng Phòng Trực Quan</h3>
                        <p style="font-size: 13px; color: var(--admin-text-muted); margin-top: 4px;">Bấm cập nhật trực tiếp hoặc dùng nút thao tác 1-Click để chuyển trạng thái nhanh.</p>
                    </div>

                    <!-- CHÚ THÍCH MÀU TRẠNG THÁI -->
                    <div style="display: flex; gap: 16px; font-size: 12px; flex-wrap: wrap;">
                        <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #D1FAE5; border: 1px solid #10B981; border-radius: 3px;"></span> Trống</span>
                        <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #FEE2E2; border: 1px solid #EF4444; border-radius: 3px;"></span> Có khách</span>
                        <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #FEF3C7; border: 1px solid #F59E0B; border-radius: 3px;"></span> Dọn dẹp</span>
                        <span style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; background: #E2E8F0; border: 1px solid #64748B; border-radius: 3px;"></span> Bảo trì</span>
                    </div>
                </div>

                <div class="room-matrix-grid" id="hk_room_grid">
                    <?php foreach ($rooms as $rm): ?>
                        <div class="room-cell status-<?= htmlspecialchars($rm['status']) ?> hk-room-card <?= ($rm['status'] === 'cleaning') ? 'room-cell-cleaning-alert' : '' ?>" 
                             data-status="<?= htmlspecialchars($rm['status']) ?>"
                             data-floor="<?= htmlspecialchars($rm['floor']) ?>"
                             data-roomtype="<?= htmlspecialchars($rm['room_type_name']) ?>"
                             data-room-number="<?= htmlspecialchars(strtolower($rm['room_number'])) ?>"
                             data-room-code="<?= htmlspecialchars(strtolower($rm['room_code'] ?? '')) ?>">
                            
                            <div class="room-cell-header">
                                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                    <span class="room-cell-num">P. <?= htmlspecialchars($rm['room_number']) ?></span>
                                    <?php if (!empty($rm['room_code'])): ?>
                                        <span style="font-size: 11px; background: #EFF6FF; color: #1D4ED8; padding: 2px 6px; border-radius: 4px; font-weight: 700; border: 1px solid #BFDBFE;">
                                            <?= htmlspecialchars($rm['room_code']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <span class="badge-status <?= htmlspecialchars($rm['status']) ?>">
                                    <?= Helper::translateStatus($rm['status']) ?>
                                </span>
                            </div>

                            <span class="room-cell-type"><?= htmlspecialchars($rm['room_type_name']) ?></span>
                            <span style="font-size: 11px; color: var(--admin-text-muted);">
                                Tầng <?= htmlspecialchars($rm['floor']) ?> &bull; 👥 <?= htmlspecialchars($rm['effective_guests'] ?? $rm['max_guests'] ?? 2) ?> khách
                            </span>

                            <?php if (!empty($rm['notes'])): ?>
                                <span style="font-size: 11px; color: #475569; background: rgba(0,0,0,0.04); padding: 2px 6px; border-radius: 4px; margin-top: 4px;">
                                    📝 <?= htmlspecialchars($rm['notes']) ?>
                                </span>
                            <?php endif; ?>

                            <!-- THAO TÁC NHANH DÀNH CHO HOUSEKEEPING & LỄ TÂN -->
                            <div style="margin-top: 10px; display: flex; flex-direction: column; gap: 6px;">
                                <?php if ($rm['status'] === 'cleaning'): ?>
                                    <!-- NÚT 1-CLICK: ĐÃ DỌN XONG -->
                                    <form action="<?= $baseUrl ?>adminHousekeeping/mark_cleaned" method="POST" style="margin: 0;">
                                        <input type="hidden" name="room_id" value="<?= $rm['id'] ?>">
                                        <button type="submit" class="btn-clean-done" title="Xác nhận buồng phòng đã dọn dẹp sạch sẽ">
                                            ✓ Đã Dọn Xong
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <!-- DROPDOWN ĐỔI TRẠNG THÁI TRỰC TIẾP -->
                                <form action="<?= $baseUrl ?>adminHousekeeping/update_status" method="POST" style="margin: 0;">
                                    <input type="hidden" name="room_id" value="<?= $rm['id'] ?>">
                                    <select name="status" onchange="this.form.submit()" style="width: 100%; padding: 6px 8px; font-size: 11px; border: 1px solid var(--admin-border); border-radius: 6px; background: #FFFFFF; font-family: inherit; font-weight: 500;">
                                        <option value="available" <?= ($rm['status'] === 'available') ? 'selected' : '' ?>>Chuyển: Trống</option>
                                        <option value="occupied" <?= ($rm['status'] === 'occupied') ? 'selected' : '' ?>>Chuyển: Có khách</option>
                                        <option value="cleaning" <?= ($rm['status'] === 'cleaning') ? 'selected' : '' ?>>Chuyển: Cần dọn dẹp</option>
                                        <option value="maintenance" <?= ($rm['status'] === 'maintenance') ? 'selected' : '' ?>>Chuyển: Bảo trì</option>
                                    </select>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const pillBtns = document.querySelectorAll('.pill-btn');
    const floorSelect = document.getElementById('hk_floor_filter');
    const typeSelect = document.getElementById('hk_roomtype_filter');
    const searchInput = document.getElementById('hk_room_search');
    const roomCards = document.querySelectorAll('.hk-room-card');

    let currentStatus = 'all';

    function applyHousekeepingFilters() {
        const selectedFloor = floorSelect.value;
        const selectedType = typeSelect.value;
        const searchKeyword = searchInput.value.trim().toLowerCase();

        roomCards.forEach(card => {
            const status = card.getAttribute('data-status');
            const floor = card.getAttribute('data-floor');
            const roomType = card.getAttribute('data-roomtype');
            const roomNum = card.getAttribute('data-room-number') || '';

            const matchStatus = (currentStatus === 'all' || status === currentStatus);
            const matchFloor = (selectedFloor === 'all' || floor === selectedFloor);
            const matchType = (selectedType === 'all' || roomType === selectedType);
            const matchSearch = (searchKeyword === '' || roomNum.includes(searchKeyword));

            card.style.display = (matchStatus && matchFloor && matchType && matchSearch) ? 'flex' : 'none';
        });
    }

    pillBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            pillBtns.forEach(b => {
                b.classList.remove('active');
                b.classList.remove('active-cleaning');
            });

            currentStatus = btn.getAttribute('data-status-filter');
            if (currentStatus === 'cleaning') {
                btn.classList.add('active-cleaning');
            } else {
                btn.classList.add('active');
            }
            applyHousekeepingFilters();
        });
    });

    if (floorSelect) floorSelect.addEventListener('change', applyHousekeepingFilters);
    if (typeSelect) typeSelect.addEventListener('change', applyHousekeepingFilters);
    if (searchInput) searchInput.addEventListener('input', applyHousekeepingFilters);
});
</script>
</body>
</html>
