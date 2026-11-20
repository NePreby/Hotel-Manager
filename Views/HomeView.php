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
        <span class="hero-subtitle">Khách Sạn 5 Sao Quốc Tế</span>
        <h1 class="hero-title"><?= htmlspecialchars($hotel['name'] ?? 'Hotel Manager') ?></h1>
        <p class="hero-desc">Đắm mình trong không gian nghỉ dưỡng biệt lập hướng biển với 2 hạng phòng chuẩn mực: VIP thượng lưu và Standard thanh lịch, cùng dịch vụ quản gia 24/7.</p>
        
        <!-- SEARCH DOCK CHO HOTEL MANAGER -->
        <form action="<?= $baseUrl ?>room" method="GET" class="search-dock">
            <div class="search-field">
                <label class="search-label">Chọn Hạng Phòng</label>
                <select name="type_id" class="search-input">
                    <option value="">Cả 2 Hạng Phòng (VIP &amp; Standard)</option>
                    <option value="1">Hạng Phòng VIP</option>
                    <option value="2">Hạng Phòng Standard</option>
                </select>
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
                    <option value="3">3 Khách (Gia đình)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-gold btn-block" style="height: 44px; margin-top: auto;">
                Tìm Phòng Trống
            </button>
        </form>
    </div>
</section>

<!-- DANH MỤC 2 HẠNG PHÒNG HOTEL MANAGER: VIP & STANDARD -->
<section class="container" style="margin-top: 60px;">
    <div class="section-header" style="text-align: center;">
        <span class="section-subtitle">Bộ Sưu Tập Nghỉ Dưỡng Chuẩn 5 Sao</span>
        <h2 class="section-title">2 Hạng Phòng Khách Sạn Hotel Manager</h2>
        <p style="color: var(--text-muted); font-size: 15px; max-width: 650px; margin: 10px auto 0;">
            Lựa chọn không gian nghỉ dưỡng hoàn hảo giữa Hạng VIP xa hoa view biển trực diện và Hạng Standard tiện nghi, ấm cúng.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 32px; max-width: 1080px; margin: 0 auto;">
        <?php foreach ($allRoomTypes as $room): ?>
            <?php $isVip = ($room['id'] == 1 || strtoupper($room['name']) === 'VIP'); ?>
            <div class="stay-card" style="box-shadow: var(--shadow-md); border-top: 5px solid <?= $isVip ? 'var(--secondary)' : 'var(--primary)' ?>;">
                <div class="stay-card-media" style="height: 260px;">
                    <img src="<?= htmlspecialchars($room['primary_image']) ?>" alt="<?= htmlspecialchars($room['name']) ?>" class="stay-card-img" loading="lazy">
                    <span class="stay-card-badge" style="background: <?= $isVip ? 'rgba(197, 160, 89, 0.95)' : 'rgba(15, 23, 42, 0.9)' ?>; color: #FFFFFF; font-weight: 800;">
                        <?= $isVip ? '★ HẠNG PHÒNG VIP' : '✦ HẠNG STANDARD' ?>
                    </span>
                </div>
                <div class="stay-card-body" style="padding: 24px;">
                    <span class="stay-card-hotel">Khách Sạn Hotel Manager</span>
                    <h3 class="stay-card-title" style="font-size: 24px; margin-bottom: 8px;">Phòng <?= htmlspecialchars($room['name']) ?></h3>
                    
                    <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.6; margin-bottom: 16px;">
                        <?= htmlspecialchars($room['description']) ?>
                    </p>

                    <div class="stay-card-specs" style="margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid var(--border);">
                        <span><strong>Giường:</strong> <?= htmlspecialchars($room['bed_type']) ?></span>
                        <span>&bull;</span>
                        <span><strong>Diện tích:</strong> <?= htmlspecialchars($room['size_m2']) ?> m²</span>
                        <span>&bull;</span>
                        <span><strong>Hướng:</strong> <?= htmlspecialchars($room['view_direction']) ?></span>
                    </div>

                    <div class="stay-card-footer">
                        <div class="stay-card-price" style="font-size: 24px;">
                            <?= Helper::formatVND($room['base_price']) ?>
                            <span>/ đêm</span>
                        </div>
                        <a href="<?= $baseUrl ?>room/detail/<?= $room['id'] ?>" class="btn <?= $isVip ? 'btn-gold' : 'btn-outline' ?>" style="padding: 10px 22px; font-weight: 700;">
                            Xem Chi Tiết &amp; Đặt Phòng
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- GIỚI THIỆU KHÁCH SẠN HOTEL MANAGER -->
<section id="about" class="container" style="margin-top: 90px;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center;">
        <div>
            <span class="section-subtitle">Về Khách Sạn Hotel Manager</span>
            <h2 class="section-title" style="margin-bottom: 20px; font-size: 34px; line-height: 1.25;">Đẳng Cấp Thượng Lưu Mở Lối Cho Những Trải Nghiệm Bất Tận</h2>
            <p style="color: var(--text-muted); font-size: 15px; line-height: 1.7; margin-bottom: 18px;">
                <?= htmlspecialchars($hotel['description'] ?? 'Tọa lạc tại vị trí kim cương hướng ra vịnh biển trong xanh, Hotel Manager là tuyệt tác giao thoa giữa kiến trúc nhiệt đới đương đại và nét thanh lịch quý phái.') ?>
            </p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 24px;">
                <div style="background: #FFFFFF; padding: 18px; border-radius: 12px; border: 1px solid var(--border);">
                    <div class="value-num">5 Sao</div>
                    <div class="value-title">Tiêu Chuẩn Quốc Tế</div>
                    <p style="font-size: 12.5px; color: var(--text-muted); margin-top: 4px;">Quản gia phục vụ 24/7 chu toàn từng khoảnh khắc.</p>
                </div>
                <div style="background: #FFFFFF; padding: 18px; border-radius: 12px; border: 1px solid var(--border);">
                    <div class="value-num">500m</div>
                    <div class="value-title">Bãi Biển Riêng</div>
                    <p style="font-size: 12.5px; color: var(--text-muted); margin-top: 4px;">Bờ cát trắng mịn, an ninh riêng tư tuyệt đối.</p>
                </div>
            </div>
            <div style="margin-top: 24px;">
                <a href="<?= $baseUrl ?>about" class="btn btn-outline">Tìm Hiểu Thêm Về Chúng Tôi &rarr;</a>
            </div>
        </div>
        <div style="position: relative;">
            <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1000&auto=format&fit=crop&q=80" alt="Hotel Manager Experience" style="width: 100%; height: 460px; object-fit: cover; border-radius: 18px; box-shadow: var(--shadow-lg);">
            <div style="position: absolute; bottom: -20px; left: -20px; background: var(--primary); color: #FFFFFF; padding: 22px; border-radius: 14px; box-shadow: var(--shadow-md); max-width: 280px;">
                <span style="color: var(--secondary); font-size: 12px; font-weight: 700; text-transform: uppercase;">Địa chỉ chính thức</span>
                <p style="font-size: 13.5px; margin-top: 6px; line-height: 1.4;"><?= htmlspecialchars($hotel['address'] ?? 'Võ Nguyên Giáp, Ngũ Hành Sơn, Đà Nẵng') ?></p>
            </div>
        </div>
    </div>
</section>

<!-- DỊCH VỤ & TIỆN ÍCH 5 SAO -->
<section id="services" class="container" style="margin-top: 100px; margin-bottom: 80px;">
    <div class="section-header" style="text-align: center;">
        <span class="section-subtitle">Dịch Vụ Nghỉ Dưỡng Vượt Trội</span>
        <h2 class="section-title">Tiện Nghi Độc Quyền Tại Hotel Manager</h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px;">
        <div class="stay-card">
            <div class="stay-card-media" style="height: 190px;">
                <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?w=600&auto=format&fit=crop&q=80" alt="Infinity Pool" class="stay-card-img">
            </div>
            <div class="stay-card-body" style="padding: 20px;">
                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">Hồ Bơi Vô Cực Nước Mặn</h3>
                <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">Hồ bơi tràn bờ công nghệ điện phân muối khoáng, view trực diện hoàng hôn.</p>
            </div>
        </div>

        <div class="stay-card">
            <div class="stay-card-media" style="height: 190px;">
                <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=600&auto=format&fit=crop&q=80" alt="Lotus Spa" class="stay-card-img">
            </div>
            <div class="stay-card-body" style="padding: 20px;">
                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">Lotus Holistic Spa</h3>
                <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">Liệu trình thảo mộc xông hơi đá muối Himalaya giải tỏa căng thẳng.</p>
            </div>
        </div>

        <div class="stay-card">
            <div class="stay-card-media" style="height: 190px;">
                <img src="https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?w=600&auto=format&fit=crop&q=80" alt="Fine Dining" class="stay-card-img">
            </div>
            <div class="stay-card-body" style="padding: 20px;">
                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">Ẩm Thực The Ocean Pavilion</h3>
                <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">Hải sản tươi sống cao cấp và thực đơn phong vị Á-Âu chuẩn quốc tế.</p>
            </div>
        </div>

        <div class="stay-card">
            <div class="stay-card-media" style="height: 190px;">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600&auto=format&fit=crop&q=80" alt="Horizon Sky Lounge" class="stay-card-img">
            </div>
            <div class="stay-card-body" style="padding: 20px;">
                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">Horizon Sky Lounge</h3>
                <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5;">Cocktail đặc chế độc quyền cùng âm nhạc Jazz acoustic trên tầng cao.</p>
            </div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 32px;">
        <a href="<?= $baseUrl ?>service" class="btn btn-outline" style="padding: 10px 28px;">Xem Toàn Bộ Dịch Vụ &amp; Tiện Ích &rarr;</a>
    </div>
</section>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
