<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 70px;">
    <div style="margin-bottom: 32px;">
        <span class="section-subtitle">Bộ Sưu Tập Buồng Phòng Thượng Lưu</span>
        <h1 class="section-title">Danh Sách Phòng Khách Sạn Hotel Manager</h1>
        <p style="color: var(--text-muted); font-size: 15px; margin-top: 6px;">
            Khách sạn <?= htmlspecialchars($hotel['name'] ?? 'Hotel Manager') ?> cung cấp hệ thống phòng nghỉ sang trọng với cấu hình linh hoạt: <strong>Theo Giờ</strong>, <strong>Qua Đêm</strong> và <strong>Cả Ngày</strong>.
        </p>
    </div>

    <div class="room-list-layout">
        <!-- BỘ LỌC BÊN TRÁI -->
        <aside class="filter-sidebar-card">
            <h3 style="font-size: 18px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border);">
                Bộ Lọc Tìm Phòng
            </h3>

            <form action="<?= $baseUrl ?>room" method="GET" style="display: flex; flex-direction: column; gap: 18px;">
                <!-- CHỌN HẠNG PHÒNG -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Hạng Phòng</label>
                    <select name="room_type" class="form-control">
                        <option value="">Tất cả hạng phòng</option>
                        <option value="VIP" <?= (($filters['room_type'] ?? '') == 'VIP' || ($filters['keyword'] ?? '') == 'VIP') ? 'selected' : '' ?>>Hạng VIP</option>
                        <option value="Standard" <?= (($filters['room_type'] ?? '') == 'Standard' || ($filters['keyword'] ?? '') == 'Standard') ? 'selected' : '' ?>>Hạng Standard</option>
                    </select>
                </div>

                <!-- TỪ KHÓA TÌM KIẾM -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Số Phòng hoặc Tên</label>
                    <input type="text" name="keyword" class="form-control" placeholder="Ví dụ: 101, VIP, Panorama..." 
                           value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>">
                </div>

                <!-- SỐ KHÁCH -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Số Lượng Khách</label>
                    <select name="guests" class="form-control">
                        <option value="">Mọi số lượng khách</option>
                        <option value="1" <?= (($filters['guests'] ?? '') == '1') ? 'selected' : '' ?>>Tối thiểu 1 khách</option>
                        <option value="2" <?= (($filters['guests'] ?? '') == '2') ? 'selected' : '' ?>>Tối thiểu 2 khách</option>
                        <option value="3" <?= (($filters['guests'] ?? '') == '3') ? 'selected' : '' ?>>Tối thiểu 3 khách</option>
                    </select>
                </div>

                <!-- TẦNG -->
                <?php if (!empty($floors)): ?>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Tầng</label>
                        <select name="floor" class="form-control">
                            <option value="">Tất cả các tầng</option>
                            <?php foreach ($floors as $f): ?>
                                <option value="<?= $f ?>" <?= (($filters['floor'] ?? '') == $f) ? 'selected' : '' ?>>Tầng <?= $f ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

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
                        Hiển thị <strong style="color: var(--primary);"><?= count($rooms) ?></strong> phòng sẵn sàng phục vụ tại Hotel Manager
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
                    <h3 style="font-size: 20px; margin-bottom: 8px;">Không tìm thấy phòng phù hợp</h3>
                    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 24px;">Vui lòng thử điều chỉnh hoặc xóa bộ lọc để tìm kiếm các phòng khác.</p>
                    <a href="<?= $baseUrl ?>room" class="btn btn-gold">Xem Toàn Bộ Danh Sách Phòng</a>
                </div>
            <?php else: ?>
                <div class="room-grid" id="roomContainer">
                    <?php foreach ($rooms as $room): ?>
                        <?php 
                            $isVip = ($room['room_type_id'] == 1 || strtoupper($room['room_type_name']) === 'VIP'); 
                            $roomImg = !empty($room['effective_image']) ? $room['effective_image'] : ($room['image_url'] ?? 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&auto=format&fit=crop&q=80');
                            if (strpos($roomImg, 'http') !== 0) {
                                $roomImg = $baseUrl . ltrim($roomImg, '/');
                            }
                            $displayName = !empty($room['name']) ? $room['name'] : ($room['display_name'] ?? ('Phòng ' . $room['room_number']));
                            $priceHour = (float)($room['effective_price_hour'] ?? 100000);
                            $priceOvernight = (float)($room['effective_price_overnight'] ?? 600000);
                            $priceDay = (float)($room['effective_price_day'] ?? 1200000);
                        ?>
                        <div class="stay-card" style="box-shadow: var(--shadow-sm); border-top: 4px solid <?= $isVip ? 'var(--secondary)' : 'var(--primary)' ?>; display: flex; flex-direction: column;">
                            <div class="stay-card-media" style="height: 220px; position: relative;">
                                <img src="<?= htmlspecialchars($roomImg) ?>" alt="<?= htmlspecialchars($displayName) ?>" class="stay-card-img" loading="lazy">
                                <span class="stay-card-badge" style="background: <?= $isVip ? 'rgba(197, 160, 89, 0.95)' : 'rgba(15, 23, 42, 0.9)' ?>; color: #FFFFFF; font-weight: 800;">
                                    <?= $isVip ? '★ HẠNG VIP' : '✦ HẠNG STANDARD' ?>
                                </span>
                                <span style="position: absolute; bottom: 12px; left: 14px; background: rgba(15, 23, 42, 0.85); color: #FFFFFF; font-size: 11.5px; font-weight: 700; padding: 3px 8px; border-radius: 4px; backdrop-filter: blur(4px);">
                                    <?php if (!empty($room['room_code'])): ?>Mã: <?= htmlspecialchars($room['room_code']) ?> &bull; <?php endif; ?>Số Phòng: <?= htmlspecialchars($room['room_number']) ?> &bull; Tầng <?= htmlspecialchars($room['floor']) ?>
                                </span>
                            </div>

                            <div class="stay-card-body" style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column;">
                                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 6px;">
                                    <span class="stay-card-hotel">Khách Sạn Hotel Manager</span>
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">
                                        👥 <?= htmlspecialchars($room['effective_guests'] ?? $room['max_guests'] ?? 2) ?> khách
                                    </span>
                                </div>

                                <h3 class="stay-card-title" style="font-size: 18px; margin-bottom: 8px;">
                                    <a href="<?= $baseUrl ?>room/detail/<?= $room['id'] ?>" style="color: inherit; text-decoration: none;">
                                        <?= htmlspecialchars($displayName) ?>
                                    </a>
                                </h3>

                                <div class="stay-card-specs" style="font-size: 12.5px; margin-bottom: 18px;">
                                    <span><?= htmlspecialchars($room['effective_bed_type'] ?? '1 King Bed') ?></span>
                                    <span>&bull;</span>
                                    <span><?= htmlspecialchars($room['effective_size_m2'] ?? 35) ?> m²</span>
                                    <span>&bull;</span>
                                    <span><?= htmlspecialchars($room['effective_view_direction'] ?? 'City View') ?></span>
                                </div>

                                <div class="stay-card-footer" style="margin-top: auto; padding-top: 14px; border-top: 1px solid var(--border);">
                                    <div>
                                        <span style="font-size: 11px; color: var(--text-muted); display: block;">Chỉ từ</span>
                                        <div class="stay-card-price" style="font-size: 18px;">
                                            <?= Helper::formatVND($priceHour) ?>
                                            <span style="font-size: 12px;">/ giờ</span>
                                        </div>
                                    </div>
                                    <a href="<?= $baseUrl ?>room/detail/<?= $room['id'] ?>" class="btn <?= $isVip ? 'btn-gold' : 'btn-outline' ?> btn-sm" style="font-weight: 700; padding: 8px 16px;">
                                        Chọn Phòng &rarr;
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