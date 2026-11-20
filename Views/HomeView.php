<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<!-- HERO BANNER HOTEL MANAGER -->
<section class="hero-section" style="background-image: url('<?= htmlspecialchars($hotel['thumbnail'] ?? 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1600&auto=format&fit=crop&q=80') ?>');">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <span class="hero-subtitle">Khách Sạn &amp; Khu Nghỉ Dưỡng 5 Sao Quốc Tế</span>
        <h1 class="hero-title"><?= htmlspecialchars($hotel['name'] ?? 'Hotel Manager') ?></h1>
        <p class="hero-desc">Đắm mình trong không gian kiến trúc độc bản bên bờ biển tuyệt mỹ, tận hưởng dịch vụ quản gia 24/7 và hệ thống ẩm thực thượng lưu chuẩn quốc tế.</p>
        
        <!-- SEARCH DOCK CHO HOTEL MANAGER -->
        <form action="<?= $baseUrl ?>room" method="GET" class="search-dock">
            <div class="search-field">
                <label class="search-label">Hạng Phòng / Từ Khóa</label>
                <input type="text" name="keyword" placeholder="Villa, Suite, Deluxe..." class="search-input">
            </div>

            <div class="search-field">
                <label class="search-label">Ngày Nhận Phòng</label>
                <input type="date" name="check_in" id="home_check_in" class="search-input" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
            </div>

            <div class="search-field">
                <label class="search-label">Ngày Trả Phòng</label>
                <input type="date" name="check_out" id="home_check_out" class="search-input" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= date('Y-m-d', strtotime('+3 days')) ?>" required>
            </div>

            <div class="search-field">
                <label class="search-label">Số Khách</label>
                <select name="guests" class="search-input">
                    <option value="2">2 Khách (Tiêu chuẩn)</option>
                    <option value="1">1 Khách</option>
                    <option value="4">4 Khách (Gia đình / Villa)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-gold btn-block" style="height: 44px; margin-top: auto;">
                Tìm Phòng Trống
            </button>
        </form>
    </div>
</section>

<!-- DANH MỤC PHÒNG NỔI BẬT CỦA HOTEL MANAGER -->
<section class="container" style="margin-top: 60px;">
    <div class="section-header">
        <span class="section-subtitle">Bộ Sưu Tập Biệt Thự &amp; Buồng Phòng</span>
        <h2 class="section-title">Không Gian Nghỉ Dưỡng Sang Trọng</h2>
    </div>

    <div class="room-grid">
        <?php foreach ($featuredRooms as $room): ?>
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
                        <a href="<?= $baseUrl ?>room/detail/<?= $room['id'] ?>" class="btn btn-outline btn-sm">Xem Chi Tiết</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="text-align: center; margin-top: 36px;">
        <a href="<?= $baseUrl ?>room" class="btn btn-gold" style="padding: 12px 36px; font-weight: 700;">Xem Toàn Bộ <?= count($allRoomTypes ?? []) ?> Hạng Phòng &rarr;</a>
    </div>
</section>

<!-- GIỚI THIỆU KHÁCH SẠN HOTEL MANAGER (ABOUT SECTION) -->
<section id="about" class="container" style="margin-top: 80px;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center;">
        <div>
            <span class="section-subtitle">Khách Sạn &amp; Khu Nghỉ Dưỡng 5 Sao</span>
            <h2 class="section-title" style="margin-bottom: 20px; font-size: 36px; line-height: 1.25;">Đẳng Cấp Thượng Lưu Mở Lối Cho Những Trải Nghiệm Bất Tận</h2>
            <p style="color: var(--text-muted); font-size: 15px; line-height: 1.7; margin-bottom: 18px;">
                <?= htmlspecialchars($hotel['description'] ?? 'Tọa lạc tại vị trí kim cương hướng ra vịnh biển trong xanh, Hotel Manager là tuyệt tác giao thoa giữa kiến trúc nhiệt đới đương đại và nét thanh lịch quý phái.') ?>
            </p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 24px;">
                <div style="background: #FFFFFF; padding: 20px; border-radius: 12px; border: 1px solid var(--border);">
                    <div class="value-num">5 Sao</div>
                    <div class="value-title">Tiêu Chuẩn Quốc Tế</div>
                    <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">Dịch vụ quản gia chuyên nghiệp 24/7 đáp ứng mọi mong muốn.</p>
                </div>
                <div style="background: #FFFFFF; padding: 20px; border-radius: 12px; border: 1px solid var(--border);">
                    <div class="value-num">100%</div>
                    <div class="value-title">Bãi Biển Riêng</div>
                    <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">Bờ cát trắng mịn riêng tư, an ninh tối mật tuyệt đối.</p>
                </div>
            </div>
        </div>
        <div style="position: relative;">
            <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1000&auto=format&fit=crop&q=80" alt="Hotel Manager Experience" style="width: 100%; height: 480px; object-fit: cover; border-radius: 18px; box-shadow: var(--shadow-lg);">
            <div style="position: absolute; bottom: -24px; left: -24px; background: var(--primary); color: #FFFFFF; padding: 24px; border-radius: 14px; box-shadow: var(--shadow-md); max-width: 260px;">
                <span style="color: var(--secondary); font-size: 13px; font-weight: 700; text-transform: uppercase;">Địa chỉ danh giá</span>
                <p style="font-size: 13.5px; margin-top: 6px; line-height: 1.4;"><?= htmlspecialchars($hotel['address'] ?? 'Võ Nguyên Giáp, Ngũ Hành Sơn, Đà Nẵng') ?></p>
            </div>
        </div>
    </div>
</section>

<!-- DỊCH VỤ & TIỆN ÍCH 5 SAO (SERVICES SECTION) -->
<section id="services" class="container" style="margin-top: 100px; margin-bottom: 80px;">
    <div class="section-header" style="text-align: center;">
        <span class="section-subtitle">Đặc Quyền Nghỉ Dưỡng Vượt Trội</span>
        <h2 class="section-title">Tiện Nghi &amp; Trải Nghiệm Độc Quyền</h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px;">
        <div class="stay-card" style="box-shadow: var(--shadow-sm);">
            <div class="stay-card-media" style="height: 200px;">
                <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?w=600&auto=format&fit=crop&q=80" alt="Infinity Pool" class="stay-card-img">
            </div>
            <div class="stay-card-body" style="padding: 20px;">
                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">Hồ Bơi Vô Cực Hướng Biển</h3>
                <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5;">Hồ bơi tràn bờ nước mặn công nghệ điện phân muối khoáng, view trực diện hoàng hôn lãng mạn.</p>
            </div>
        </div>

        <div class="stay-card" style="box-shadow: var(--shadow-sm);">
            <div class="stay-card-media" style="height: 200px;">
                <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=600&auto=format&fit=crop&q=80" alt="Lotus Spa" class="stay-card-img">
            </div>
            <div class="stay-card-body" style="padding: 20px;">
                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">Lotus Spa &amp; Wellness</h3>
                <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5;">Thư giãn tái tạo năng lượng với các bài trị liệu truyền thống và tinh dầu thảo mộc hữu cơ cao cấp.</p>
            </div>
        </div>

        <div class="stay-card" style="box-shadow: var(--shadow-sm);">
            <div class="stay-card-media" style="height: 200px;">
                <img src="https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?w=600&auto=format&fit=crop&q=80" alt="Fine Dining" class="stay-card-img">
            </div>
            <div class="stay-card-body" style="padding: 20px;">
                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">Ẩm Thực Thượng Hạng</h3>
                <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5;">Hương vị hải sản tươi sống đánh bắt trong ngày cùng menu thực đơn phong vị Á-Âu chuẩn Michelin.</p>
            </div>
        </div>

        <div class="stay-card" style="box-shadow: var(--shadow-sm);">
            <div class="stay-card-media" style="height: 200px;">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600&auto=format&fit=crop&q=80" alt="Sky Bar Lounge" class="stay-card-img">
            </div>
            <div class="stay-card-body" style="padding: 20px;">
                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">Horizon Sky Lounge</h3>
                <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5;">Thưởng thức cocktail đặc chế cùng âm nhạc acoustic êm dịu trên tầng cao lộng gió biển.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
