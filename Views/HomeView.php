<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';

// Phân loại vùng miền cho các khách sạn
function getHotelRegion(string $city): string {
    $north = ['Hà Nội', 'Lào Cai', 'Quảng Ninh', 'Ninh Bình', 'Hòa Bình', 'Hải Phòng'];
    $central = ['Đà Nẵng', 'Quảng Nam', 'Khánh Hòa', 'Thừa Thiên Huế', 'Bình Định', 'Phú Yên', 'Bình Thuận'];
    if (in_array($city, $north)) return 'north';
    if (in_array($city, $central)) return 'central';
    return 'south';
}
?>

<!-- HERO BANNER -->
<section class="hero-section" style="background-image: url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1600&auto=format&fit=crop&q=80');">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <span class="hero-subtitle">Tuyệt tác Kiến trúc &amp; Nghỉ dưỡng Độc bản</span>
        <h1 class="hero-title">Nơi Kỳ Nghỉ Thượng Lưu Mở Lối Cho Những Trải Nghiệm Bất Tận</h1>
        <p class="hero-desc">Đắm mình trong không gian tĩnh lặng, biệt lập với dịch vụ quản gia 24/7 và cảnh quan thiên nhiên kỳ vĩ tại các điểm đến danh giá nhất Việt Nam.</p>
        
        <!-- SEARCH DOCK -->
        <form action="<?= $baseUrl ?>room" method="GET" class="search-dock">
            <div class="search-field">
                <label class="search-label">Điểm Đến / Khách Sạn</label>
                <select name="city" class="search-input">
                    <option value="">Tất cả 20 điểm đến toàn quốc</option>
                    <?php 
                    $cities = !empty($hotels) ? array_unique(array_column($hotels, 'city')) : [];
                    sort($cities);
                    foreach ($cities as $city): 
                    ?>
                        <option value="<?= htmlspecialchars($city) ?>"><?= htmlspecialchars($city) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="search-field">
                <label class="search-label">Ngày Nhận Phòng</label>
                <input type="date" name="check_in" id="search_check_in" class="search-input" value="<?= date('Y-m-d', strtotime('+1 day')) ?>">
            </div>

            <div class="search-field">
                <label class="search-label">Ngày Trả Phòng</label>
                <input type="date" name="check_out" id="search_check_out" class="search-input" value="<?= date('Y-m-d', strtotime('+3 days')) ?>">
            </div>

            <div class="search-field">
                <label class="search-label">Số Lượng Khách</label>
                <select name="guests" class="search-input">
                    <option value="2">2 Khách (Tiêu chuẩn)</option>
                    <option value="1">1 Khách</option>
                    <option value="4">4 Khách (Gia đình / Villa)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-gold btn-block" style="height: 44px; margin-top: auto;">
                Tìm Phòng
            </button>
        </form>
    </div>
</section>

<!-- DANH MỤC PHÒNG NỔI BẬT -->
<section class="container">
    <div class="section-header">
        <span class="section-subtitle">Bộ Sưu Tập Biệt Thự &amp; Buồng Phòng</span>
        <h2 class="section-title">Không Gian Nghỉ Dưỡng Thượng Lưu</h2>
    </div>

    <div class="room-grid">
        <?php foreach ($featuredRooms as $room): ?>
            <div class="stay-card">
                <div class="stay-card-media">
                    <img src="<?= htmlspecialchars($room['primary_image']) ?>" alt="<?= htmlspecialchars($room['name']) ?>" class="stay-card-img" loading="lazy">
                    <span class="stay-card-badge"><?= htmlspecialchars($room['hotel_city']) ?></span>
                </div>
                <div class="stay-card-body">
                    <span class="stay-card-hotel"><?= htmlspecialchars($room['hotel_name']) ?></span>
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
                        <a href="<?= $baseUrl ?>room/detail/<?= $room['id'] ?>" class="btn btn-outline btn-sm">Xem Chi Tiết</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="text-align: center; margin-bottom: 60px;">
        <a href="<?= $baseUrl ?>room" class="btn btn-primary" style="padding: 14px 36px;">
            Xem Toàn Bộ Buồng Phòng &rarr;
        </a>
    </div>
</section>

<!-- BỘ SƯU TẬP 20 KHÁCH SẠN & RESORT TOÀN QUỐC CÓ TAB LỌC VÙNG MIỀN -->
<section class="container" id="hotels-section" style="margin-top: 40px; margin-bottom: 64px;">
    <div class="section-header">
        <span class="section-subtitle">Mạng Lưới 20 Điểm Đến Nghỉ Dưỡng Danh Giá</span>
        <h2 class="section-title">Khách Sạn &amp; Khu Nghỉ Dưỡng AuraStay</h2>
    </div>

    <!-- TABS LỌC THEO VÙNG MIỀN NHANH -->
    <div class="region-tabs">
        <button type="button" class="region-tab-btn active" data-filter="all">Tất Cả Điểm Đến (<?= count($hotels) ?>)</button>
        <button type="button" class="region-tab-btn" data-filter="north">Miền Bắc</button>
        <button type="button" class="region-tab-btn" data-filter="central">Miền Trung</button>
        <button type="button" class="region-tab-btn" data-filter="south">Miền Nam &amp; Tây Nguyên</button>
    </div>

    <div class="room-grid" id="hotels-grid">
        <?php foreach ($hotels as $hotel): 
            $region = getHotelRegion($hotel['city']);
        ?>
            <div class="stay-card hotel-item" data-region="<?= $region ?>">
                <div class="stay-card-media">
                    <img src="<?= htmlspecialchars($hotel['thumbnail']) ?>" alt="<?= htmlspecialchars($hotel['name']) ?>" class="stay-card-img" loading="lazy">
                    <span class="stay-card-badge"><?= htmlspecialchars($hotel['city']) ?></span>
                </div>
                <div class="stay-card-body">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <span class="stay-card-hotel" style="margin-bottom: 0;"><?= htmlspecialchars($hotel['city']) ?></span>
                        <span style="color: var(--secondary); font-size: 13px; font-weight: 600; letter-spacing: 2px;">
                            <?= str_repeat('★', (int)($hotel['star_rating'] ?? 5)) ?>
                        </span>
                    </div>
                    <h3 class="stay-card-title"><?= htmlspecialchars($hotel['name']) ?></h3>
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.6;">
                        <?= htmlspecialchars($hotel['description']) ?>
                    </p>
                    <div class="stay-card-specs" style="margin-bottom: 16px;">
                        <span><?= htmlspecialchars($hotel['address']) ?></span>
                    </div>
                    <div class="stay-card-footer" style="padding-top: 14px; border-top: 1px solid var(--border);">
                        <span style="font-size: 12px; color: var(--text-muted);"><?= htmlspecialchars($hotel['phone']) ?></span>
                        <a href="<?= $baseUrl ?>room?hotel_id=<?= $hotel['id'] ?>" class="btn btn-gold btn-sm">Xem Phòng</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- CAM KẾT DỊCH VỤ THƯỢNG LƯU AURASTAY -->
<section class="container">
    <div class="brand-values-grid">
        <div class="value-item">
            <div class="value-num">01</div>
            <h4 class="value-title">Vị Trí Độc Tôn &amp; Biệt Lập</h4>
            <p class="value-desc">Tọa lạc tại những địa thế kỳ vĩ nhất Việt Nam, từ gành đá biển hoang sơ đến thung lũng mây ngàn.</p>
        </div>
        <div class="value-item">
            <div class="value-num">02</div>
            <h4 class="value-title">Quản Gia Riêng 24/7</h4>
            <p class="value-desc">Trải nghiệm dịch vụ cá nhân hóa chuẩn quốc tế, chăm sóc mọi nhu cầu từ ẩm thực đến lịch trình du ngoạn.</p>
        </div>
        <div class="value-item">
            <div class="value-num">03</div>
            <h4 class="value-title">Thanh Toán &amp; Bảo Mật</h4>
            <p class="value-desc">Tích hợp cổng thanh toán trực tuyến bảo mật tiêu chuẩn ngân hàng VNPay Sandbox và chính sách linh hoạt.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
