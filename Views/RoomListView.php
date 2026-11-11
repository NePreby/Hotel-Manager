<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 60px;">
    <div style="margin-bottom: 32px;">
        <span class="section-subtitle">Tìm Kiếm &amp; Bộ Lọc</span>
        <h1 class="section-title">Danh Sách Buồng Phòng &amp; Biệt Thự</h1>
        <p style="color: var(--text-muted);">Tìm thấy <strong><?= count($rooms) ?></strong> lựa chọn nghỉ dưỡng phù hợp với tiêu chí của quý khách.</p>
    </div>

    <div style="display: grid; grid-template-columns: 280px 1fr; gap: 32px; align-items: start;">
        <!-- BỘ LỌC BÊN TRÁI -->
        <aside style="background: var(--surface); padding: 24px; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 18px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border);">Bộ Lọc Tìm Kiếm</h3>

            <form action="<?= $baseUrl ?>room" method="GET" style="display: flex; flex-direction: column; gap: 20px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Điểm Đến / Thành Phố</label>
                    <input type="text" name="city" class="form-control" placeholder="Đà Nẵng, Phú Quốc..." value="<?= htmlspecialchars($filters['city'] ?? '') ?>">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Chọn Khu Nghỉ Dưỡng</label>
                    <select name="hotel_id" class="form-control">
                        <option value="">Tất cả khu nghỉ dưỡng</option>
                        <?php foreach ($hotels as $h): ?>
                            <option value="<?= $h['id'] ?>" <?= (($filters['hotel_id'] ?? '') == $h['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($h['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Mức Giá Tối Đa (VNĐ)</label>
                    <select name="max_price" class="form-control">
                        <option value="">Không giới hạn giá</option>
                        <option value="3000000" <?= (($filters['max_price'] ?? '') == '3000000') ? 'selected' : '' ?>>Dưới 3.000.000 ₫</option>
                        <option value="5000000" <?= (($filters['max_price'] ?? '') == '5000000') ? 'selected' : '' ?>>Dưới 5.000.000 ₫</option>
                        <option value="10000000" <?= (($filters['max_price'] ?? '') == '10000000') ? 'selected' : '' ?>>Dưới 10.000.000 ₫</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Số Khách Tối Thiểu</label>
                    <select name="guests" class="form-control">
                        <option value="">Mọi sức chứa</option>
                        <option value="1" <?= (($filters['guests'] ?? '') == '1') ? 'selected' : '' ?>>1 khách</option>
                        <option value="2" <?= (($filters['guests'] ?? '') == '2') ? 'selected' : '' ?>>2 khách</option>
                        <option value="4" <?= (($filters['guests'] ?? '') == '4') ? 'selected' : '' ?>>4 khách trở lên</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Áp Dụng Bộ Lọc</button>
                <a href="<?= $baseUrl ?>room" class="btn btn-outline btn-block btn-sm" style="text-align: center;">Xóa Bộ Lọc</a>
            </form>
        </aside>

        <!-- DANH SÁCH THẺ PHÒNG -->
        <div>
            <?php if (empty($rooms)): ?>
                <div style="background: var(--surface); padding: 48px; text-align: center; border-radius: var(--radius-lg); border: 1px solid var(--border);">
                    <h3 style="font-size: 20px; margin-bottom: 12px;">Không tìm thấy phòng phù hợp</h3>
                    <p style="color: var(--text-muted); margin-bottom: 24px;">Quý khách vui lòng thử điều chỉnh lại mức giá hoặc lựa chọn điểm đến khác.</p>
                    <a href="<?= $baseUrl ?>room" class="btn btn-gold">Xem Toàn Bộ Phòng</a>
                </div>
            <?php else: ?>
                <div class="room-grid" style="margin-bottom: 0;">
                    <?php foreach ($rooms as $room): ?>
                        <div class="stay-card">
                            <div class="stay-card-media">
                                <img src="<?= htmlspecialchars($room['primary_image']) ?>" alt="<?= htmlspecialchars($room['name']) ?>" class="stay-card-img">
                                <span class="stay-card-badge"><?= htmlspecialchars($room['hotel_city']) ?></span>
                            </div>
                            <div class="stay-card-body">
                                <span class="stay-card-hotel"><?= htmlspecialchars($room['hotel_name']) ?></span>
                                <h3 class="stay-card-title"><?= htmlspecialchars($room['name']) ?></h3>
                                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= htmlspecialchars($room['description']) ?>
                                </p>
                                <div class="stay-card-specs">
                                    <span><?= htmlspecialchars($room['bed_type']) ?></span>
                                    <span>&bull;</span>
                                    <span><?= htmlspecialchars($room['size_m2']) ?> m²</span>
                                    <span>&bull;</span>
                                    <span><?= htmlspecialchars($room['capacity_adults']) ?> người lớn</span>
                                </div>
                                <div class="stay-card-footer">
                                    <div class="stay-card-price">
                                        <?= Helper::formatVND($room['base_price']) ?>
                                        <span>/ đêm</span>
                                    </div>
                                    <a href="<?= $baseUrl ?>room/detail/<?= $room['id'] ?>" class="btn btn-gold btn-sm">Xem &amp; Đặt Phòng</a>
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
