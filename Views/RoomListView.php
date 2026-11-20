<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 70px;">
    <div style="margin-bottom: 32px;">
        <span class="section-subtitle">Bộ Sưu Tập Nghỉ Dưỡng Thượng Lưu</span>
        <h1 class="section-title">Danh Sách Buồng Phòng &amp; Biệt Thự Hotel Manager</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 6px;">
            Đang hiển thị <strong><?= count($rooms) ?></strong> không gian nghỉ dưỡng độc bản tại khách sạn <?= htmlspecialchars($hotel['name'] ?? 'Hotel Manager') ?>.
        </p>
    </div>

    <div class="room-list-layout">
        <!-- BỘ LỌC BÊN TRÁI CHO HOTEL MANAGER -->
        <aside class="filter-sidebar-card">
            <h3 style="font-size: 18px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border);">
                Bộ Lọc Hạng Phòng
            </h3>

            <form action="<?= $baseUrl ?>room" method="GET" style="display: flex; flex-direction: column; gap: 18px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Từ Khóa / Tên Hạng Phòng</label>
                    <input type="text" name="keyword" class="form-control" placeholder="Villa, Suite, Deluxe..." value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Hướng Nhìn (View)</label>
                    <select name="view_direction" class="form-control">
                        <option value="">Tất cả các hướng nhìn</option>
                        <option value="Ocean View" <?= (($filters['view_direction'] ?? '') == 'Ocean View') ? 'selected' : '' ?>>Hướng Biển (Ocean View)</option>
                        <option value="Beachfront" <?= (($filters['view_direction'] ?? '') == 'Beachfront') ? 'selected' : '' ?>>Sát Bờ Biển (Beachfront)</option>
                        <option value="Garden View" <?= (($filters['view_direction'] ?? '') == 'Garden View') ? 'selected' : '' ?>>Hướng Vườn (Garden View)</option>
                        <option value="City View" <?= (($filters['view_direction'] ?? '') == 'City View') ? 'selected' : '' ?>>Hướng Thành Phố (City View)</option>
                        <option value="Pool View" <?= (($filters['view_direction'] ?? '') == 'Pool View') ? 'selected' : '' ?>>Hướng Hồ Bơi (Pool View)</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Loại Giường</label>
                    <select name="bed_type" class="form-control">
                        <option value="">Tất cả các loại giường</option>
                        <option value="King" <?= (strpos(($filters['bed_type'] ?? ''), 'King') !== false) ? 'selected' : '' ?>>Giường King Bed (Cỡ lớn)</option>
                        <option value="Twin" <?= (strpos(($filters['bed_type'] ?? ''), 'Twin') !== false) ? 'selected' : '' ?>>2 Giường đơn (Twin Beds)</option>
                        <option value="Queen" <?= (strpos(($filters['bed_type'] ?? ''), 'Queen') !== false) ? 'selected' : '' ?>>Giường Queen Bed</option>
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
                    <label class="form-label">Mức Giá Tối Đa / Đêm</label>
                    <select name="max_price" class="form-control">
                        <option value="">Không giới hạn mức giá</option>
                        <option value="3500000" <?= (($filters['max_price'] ?? '') == '3500000') ? 'selected' : '' ?>>Dưới 3.500.000 ₫</option>
                        <option value="6000000" <?= (($filters['max_price'] ?? '') == '6000000') ? 'selected' : '' ?>>Dưới 6.000.000 ₫</option>
                        <option value="10000000" <?= (($filters['max_price'] ?? '') == '10000000') ? 'selected' : '' ?>>Dưới 10.000.000 ₫</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Số Khách Tối Thiểu</label>
                    <select name="guests" class="form-control">
                        <option value="">Mọi sức chứa</option>
                        <option value="1" <?= (($filters['guests'] ?? '') == '1') ? 'selected' : '' ?>>1 khách</option>
                        <option value="2" <?= (($filters['guests'] ?? '') == '2') ? 'selected' : '' ?>>2 khách</option>
                        <option value="4" <?= (($filters['guests'] ?? '') == '4') ? 'selected' : '' ?>>4 khách trở lên (Villa)</option>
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
                        Tìm thấy <strong style="color: var(--primary);"><?= count($rooms) ?></strong> hạng phòng phù hợp
                        <?php if (!empty($filters['keyword'])): ?>
                            từ khóa <span class="badge badge-gold" style="text-transform: none; font-size: 12px; margin-left: 4px;"><?= htmlspecialchars($filters['keyword']) ?></span>
                        <?php endif; ?>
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
                    <svg width="48" height="48" fill="none" stroke="var(--text-muted)" viewBox="0 0 24 24" style="margin-bottom: 16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <h3 style="font-size: 20px; margin-bottom: 8px;">Không tìm thấy hạng phòng phù hợp</h3>
                    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 24px;">Vui lòng thử nới lỏng các tiêu chí tìm kiếm hoặc xóa bộ lọc để khám phá các hạng phòng khác.</p>
                    <a href="<?= $baseUrl ?>room" class="btn btn-gold">Xem Tất Cả Hạng Phòng</a>
                </div>
            <?php else: ?>
                <div class="room-grid" id="roomContainer">
                    <?php foreach ($rooms as $room): ?>
                        <div class="stay-card">
                            <div class="stay-card-media">
                                <img src="<?= htmlspecialchars($room['primary_image']) ?>" alt="<?= htmlspecialchars($room['name']) ?>" class="stay-card-img" loading="lazy">
                                <span class="stay-card-badge"><?= htmlspecialchars($room['view_direction'] ?? 'Ocean View') ?></span>
                            </div>

                            <div class="stay-card-body">
                                <span class="stay-card-hotel">Hotel Manager</span>
                                <h3 class="stay-card-title"><?= htmlspecialchars($room['name']) ?></h3>

                                <div class="stay-card-specs">
                                    <span><?= htmlspecialchars($room['bed_type']) ?></span>
                                    <span>&bull;</span>
                                    <span><?= htmlspecialchars($room['size_m2']) ?> m²</span>
                                    <span>&bull;</span>
                                    <span>Tối đa <?= htmlspecialchars($room['capacity_adults']) ?> người lớn</span>
                                </div>

                                <div class="stay-card-footer">
                                    <div class="stay-card-price">
                                        <?= Helper::formatVND($room['base_price']) ?>
                                        <span>/ đêm</span>
                                    </div>
                                    <a href="<?= $baseUrl ?>room/detail/<?= $room['id'] ?><?= !empty($filters['check_in']) ? '?check_in=' . urlencode($filters['check_in']) . '&check_out=' . urlencode($filters['check_out']) : '' ?>" class="btn btn-outline btn-sm">Xem Chi Tiết</a>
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
