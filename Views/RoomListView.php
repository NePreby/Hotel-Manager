<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 70px;">
    <div style="margin-bottom: 32px;">
        <span class="section-subtitle">Bộ Sưu Tập Nghỉ Dưỡng Thượng Lưu</span>
        <h1 class="section-title">Danh Sách Hạng Phòng Khách Sạn Hotel Manager</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 6px;">
            Khách sạn <?= htmlspecialchars($hotel['name'] ?? 'Hotel Manager') ?> cung cấp 2 hạng phòng chuẩn mực 5 sao: <strong>VIP</strong> thượng lưu và <strong>Standard</strong> tiện nghi.
        </p>
    </div>

    <div class="room-list-layout">
        <!-- BỘ LỌC BÊN TRÁI -->
        <aside class="filter-sidebar-card">
            <h3 style="font-size: 18px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border);">
                Bộ Lọc Hạng Phòng
            </h3>

            <form action="<?= $baseUrl ?>room" method="GET" style="display: flex; flex-direction: column; gap: 18px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Chọn Hạng Phòng</label>
                    <select name="keyword" class="form-control">
                        <option value="">Cả 2 Hạng Phòng</option>
                        <option value="VIP" <?= (($filters['keyword'] ?? '') == 'VIP') ? 'selected' : '' ?>>Hạng Phòng VIP</option>
                        <option value="Standard" <?= (($filters['keyword'] ?? '') == 'Standard') ? 'selected' : '' ?>>Hạng Phòng Standard</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Ngày Nhận Phòng</label>
                    <input type="date" name="check_in" id="filter_check_in" class="form-control" 
                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>" 
                           value="<?= htmlspecialchars($filters['check_in'] ?? '') ?>">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Ngày Trả Phòng</label>
                    <input type="date" name="check_out" id="filter_check_out" class="form-control" 
                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>" 
                           value="<?= htmlspecialchars($filters['check_out'] ?? '') ?>">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Số Khách</label>
                    <select name="guests" class="form-control">
                        <option value="">Mọi số lượng khách</option>
                        <option value="1" <?= (($filters['guests'] ?? '') == '1') ? 'selected' : '' ?>>1 khách</option>
                        <option value="2" <?= (($filters['guests'] ?? '') == '2') ? 'selected' : '' ?>>2 khách</option>
                        <option value="3" <?= (($filters['guests'] ?? '') == '3') ? 'selected' : '' ?>>3 khách</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="margin-top: 8px;">Áp Dụng Bộ Lọc</button>
                <a href="<?= $baseUrl ?>room" class="btn btn-outline btn-block btn-sm" style="text-align: center;">Xóa Toàn Bộ Lọc</a>
            </form>
        </aside>

        <!-- DANH SÁCH THẺ PHÒNG -->
        <div>
            <!-- THANH ĐIỀU HƯỚNG VÀ CHUYỂN ĐỔI CHẾ ĐỘ XEM -->
            <div class="room-list-topbar">
                <div>
                    <span style="font-size: 14px; color: var(--text-muted); font-weight: 500;">
                        Hiển thị <strong style="color: var(--primary);"><?= count($rooms) ?></strong> hạng phòng của khách sạn Hotel Manager
                    </span>
                </div>

                <div class="view-mode-toggle">
                    <button type="button" class="view-mode-btn active" id="btnViewGrid" title="Chế độ xem dạng lưới">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        Lưới
                    </button>
                    <button type="button" class="view-mode-btn" id="btnViewList" title="Chế độ xem dạng danh sách">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                        Danh sách
                    </button>
                </div>
            </div>

            <?php if (empty($rooms)): ?>
                <div style="background: #FFFFFF; padding: 60px; text-align: center; border-radius: var(--radius-lg); border: 1px solid var(--border);">
                    <h3 style="font-size: 20px; margin-bottom: 8px;">Không tìm thấy hạng phòng phù hợp</h3>
                    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 24px;">Vui lòng xóa bộ lọc để khám phá các hạng phòng của Hotel Manager.</p>
                    <a href="<?= $baseUrl ?>room" class="btn btn-gold">Xem Tất Cả Hạng Phòng</a>
                </div>
            <?php else: ?>
                <div class="room-grid" id="roomContainer">
                    <?php foreach ($rooms as $room): ?>
                        <?php $isVip = ($room['id'] == 1 || strtoupper($room['name']) === 'VIP'); ?>
                        <div class="stay-card" style="box-shadow: var(--shadow-sm); border-top: 4px solid <?= $isVip ? 'var(--secondary)' : 'var(--primary)' ?>;">
                            <div class="stay-card-media" style="height: 240px;">
                                <img src="<?= htmlspecialchars($room['primary_image']) ?>" alt="<?= htmlspecialchars($room['name']) ?>" class="stay-card-img" loading="lazy">
                                <span class="stay-card-badge" style="background: <?= $isVip ? 'rgba(197, 160, 89, 0.95)' : 'rgba(15, 23, 42, 0.9)' ?>; color: #FFFFFF; font-weight: 800;">
                                    <?= $isVip ? '★ HẠNG PHÒNG VIP' : '✦ HẠNG STANDARD' ?>
                                </span>
                            </div>

                            <div class="stay-card-body">
                                <span class="stay-card-hotel">Khách Sạn Hotel Manager</span>
                                <h3 class="stay-card-title">Phòng <?= htmlspecialchars($room['name']) ?></h3>

                                <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 14px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= htmlspecialchars($room['description']) ?>
                                </p>

                                <div class="stay-card-specs">
                                    <span><?= htmlspecialchars($room['bed_type']) ?></span>
                                    <span>&bull;</span>
                                    <span><?= htmlspecialchars($room['size_m2']) ?> m²</span>
                                    <span>&bull;</span>
                                    <span><?= htmlspecialchars($room['view_direction']) ?></span>
                                </div>

                                <div class="stay-card-footer">
                                    <div class="stay-card-price">
                                        <?= Helper::formatVND($room['base_price']) ?>
                                        <span>/ đêm</span>
                                    </div>
                                    <a href="<?= $baseUrl ?>room/detail/<?= $room['id'] ?><?= !empty($filters['check_in']) ? '?check_in=' . urlencode($filters['check_in']) . '&check_out=' . urlencode($filters['check_out']) : '' ?>" class="btn <?= $isVip ? 'btn-gold' : 'btn-outline' ?> btn-sm" style="font-weight: 700;">
                                        Xem Chi Tiết &amp; Đặt Phòng
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
