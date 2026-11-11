<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 70px;">
    <div style="margin-bottom: 32px;">
        <span class="section-subtitle">Tìm Kiếm &amp; Bộ Lọc Nghỉ Dưỡng</span>
        <h1 class="section-title">Danh Sách Buồng Phòng &amp; Biệt Thự</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 6px;">
            Đang hiển thị <strong><?= count($rooms) ?></strong> không gian lưu trú thượng lưu tại 20 điểm đến trên toàn quốc.
        </p>
    </div>

    <div class="room-list-layout">
        <!-- BỘ LỌC BÊN TRÁI -->
        <aside class="filter-sidebar-card">
            <h3 style="font-size: 18px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border);">
                Bộ Lọc Tìm Kiếm
            </h3>

            <form action="<?= $baseUrl ?>room" method="GET" style="display: flex; flex-direction: column; gap: 18px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Từ Khóa / Điểm Đến</label>
                    <input type="text" name="city" class="form-control" placeholder="Đà Nẵng, Phú Quốc, Sa Pa, Villa..." value="<?= htmlspecialchars($filters['city'] ?? '') ?>">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Khu Nghỉ Dưỡng / Khách Sạn</label>
                    <select name="hotel_id" class="form-control">
                        <option value="">Tất cả 20 khu nghỉ dưỡng</option>
                        <?php foreach ($hotels as $h): ?>
                            <option value="<?= $h['id'] ?>" <?= (($filters['hotel_id'] ?? '') == $h['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($h['name']) ?> (<?= htmlspecialchars($h['city']) ?>)
                            </option>
                        <?php endforeach; ?>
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
                        Tìm thấy <strong style="color: var(--primary);"><?= count($rooms) ?></strong> không gian nghỉ dưỡng
                        <?php if (!empty($filters['city'])): ?>
                            tại <span class="badge badge-gold" style="text-transform: none; font-size: 12px; margin-left: 4px;"><?= htmlspecialchars($filters['city']) ?></span>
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
                <div style="background: var(--surface); padding: 56px 24px; text-align: center; border-radius: var(--radius-lg); border: 1px solid var(--border);">
                    <h3 style="font-size: 22px; margin-bottom: 12px; color: var(--primary);">Không tìm thấy phòng phù hợp</h3>
                    <p style="color: var(--text-muted); margin-bottom: 28px; max-width: 480px; margin-left: auto; margin-right: auto;">
                        Quý khách vui lòng thử điều chỉnh lại mức giá, tiêu chí tìm kiếm hoặc lựa chọn điểm đến khác.
                    </p>
                    <a href="<?= $baseUrl ?>room" class="btn btn-gold">Xem Toàn Bộ Buồng Phòng</a>
                </div>
            <?php else: ?>
                <div class="room-grid" id="roomContainer" style="margin-bottom: 0;">
                    <?php foreach ($rooms as $room): ?>
                        <div class="stay-card">
                            <div class="stay-card-media">
                                <img src="<?= htmlspecialchars($room['primary_image']) ?>" alt="<?= htmlspecialchars($room['name']) ?>" class="stay-card-img" loading="lazy">
                                <span class="stay-card-badge"><?= htmlspecialchars($room['hotel_city']) ?></span>
                            </div>
                            <div class="stay-card-body">
                                <span class="stay-card-hotel"><?= htmlspecialchars($room['hotel_name']) ?></span>
                                <h3 class="stay-card-title"><?= htmlspecialchars($room['name']) ?></h3>
                                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.6;">
                                    <?= htmlspecialchars($room['description']) ?>
                                </p>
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
                                    <?php
                                    $detailParams = [];
                                    if (!empty($filters['check_in'])) $detailParams['check_in'] = $filters['check_in'];
                                    if (!empty($filters['check_out'])) $detailParams['check_out'] = $filters['check_out'];
                                    $detailUrl = $baseUrl . 'room/detail/' . $room['id'] . (!empty($detailParams) ? '?' . http_build_query($detailParams) : '');
                                    ?>
                                    <a href="<?= $detailUrl ?>" class="btn btn-gold btn-sm">Xem &amp; Đặt Phòng</a>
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
