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
        <p class="hero-desc">Đắm mình trong không gian nghỉ dưỡng thượng lưu bên bờ biển với 2 hạng phòng chuẩn mực: VIP sang trọng và Standard thanh lịch. Đặt phòng linh hoạt theo Giờ, Qua Đêm hoặc Cả Ngày.</p>
        
        <!-- SEARCH DOCK CHO HOTEL MANAGER -->
        <form action="<?= $baseUrl ?>room" method="GET" class="search-dock">
            <div class="search-field">
                <label class="search-label">Hạng Phòng</label>
                <select name="room_type" class="search-input">
                    <option value="">Tất Cả Hạng Phòng</option>
                    <option value="VIP">Hạng VIP</option>
                    <option value="Standard">Hạng Standard</option>
                </select>
            </div>

            <div class="search-field">
                <label class="search-label">Ngày Nhận Phòng</label>
                <input type="date" name="check_in" id="home_check_in" class="search-input" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
            </div>

            <div class="search-field">
                <label class="search-label">Ngày Trả Phòng</label>
                <input type="date" name="check_out" id="home_check_out" class="search-input" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" required>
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
                Tìm Phòng Ngay
            </button>
        </form>
    </div>
</section>

<!-- DANH MỤC PHÒNG NỔI BẬT HOTEL MANAGER -->
<section class="container" style="margin-top: 60px;">
    <div class="section-header" style="text-align: center;">
        <span class="section-subtitle">Bộ Sưu Tập Buồng Phòng Chuẩn 5 Sao</span>
        <h2 class="section-title">Danh Sách Buồng Phòng Nổi Bật</h2>
        <p style="color: var(--text-muted); font-size: 15px; max-width: 650px; margin: 10px auto 0;">
            Lựa chọn không gian nghỉ dưỡng hoàn hảo giữa Hạng VIP xa hoa view biển và Hạng Standard tiện nghi, ấm cúng.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 28px; margin-top: 30px;">
        <?php foreach ($featuredRooms as $rm): ?>
            <?php 
                $isVip = ($rm['room_type_id'] == 1 || strtoupper($rm['room_type_name'] ?? '') === 'VIP');
                $roomImg = !empty($rm['effective_image']) ? $rm['effective_image'] : ($rm['image_url'] ?? 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&auto=format&fit=crop&q=80');
                if (strpos($roomImg, 'http') !== 0) {
                    $roomImg = $baseUrl . ltrim($roomImg, '/');
                }
                $displayName = !empty($rm['name']) ? $rm['name'] : ($rm['display_name'] ?? ('Phòng ' . $rm['room_number']));
                $priceHour = (float)($rm['effective_price_hour'] ?? 100000);
                $priceOvernight = (float)($rm['effective_price_overnight'] ?? 600000);
                $priceDay = (float)($rm['effective_price_day'] ?? 1200000);
            ?>
            <div class="stay-card" style="box-shadow: var(--shadow-sm); border-top: 4px solid <?= $isVip ? 'var(--secondary)' : 'var(--primary)' ?>; display: flex; flex-direction: column;">
                <div class="stay-card-media" style="height: 220px; position: relative;">
                    <img src="<?= htmlspecialchars($roomImg) ?>" alt="<?= htmlspecialchars($displayName) ?>" class="stay-card-img" loading="lazy">
                    <span class="stay-card-badge" style="background: <?= $isVip ? 'rgba(197, 160, 89, 0.95)' : 'rgba(15, 23, 42, 0.9)' ?>; color: #FFFFFF; font-weight: 800;">
                        <?= $isVip ? '★ HẠNG VIP' : '✦ HẠNG STANDARD' ?>
                    </span>
                    <span style="position: absolute; bottom: 10px; left: 12px; background: rgba(15, 23, 42, 0.85); color: #FFFFFF; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 4px;">
                        Số Phòng: <?= htmlspecialchars($rm['room_number']) ?> &bull; Tầng <?= htmlspecialchars($rm['floor']) ?>
                    </span>
                </div>
                <div class="stay-card-body" style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column;">
                    <span class="stay-card-hotel">Khách Sạn Hotel Manager</span>
                    <h3 class="stay-card-title" style="font-size: 18px; margin-bottom: 6px;">
                        <a href="<?= $baseUrl ?>room/detail/<?= $rm['id'] ?>" style="color: inherit; text-decoration: none;">
                            <?= htmlspecialchars($displayName) ?>
                        </a>
                    </h3>

                    <div class="stay-card-specs" style="font-size: 12.5px; margin-bottom: 12px;">
                        <span><?= htmlspecialchars($rm['effective_bed_type'] ?? '1 King Bed') ?></span>
                        <span>&bull;</span>
                        <span><?= htmlspecialchars($rm['effective_size_m2'] ?? 35) ?> m²</span>
                        <span>&bull;</span>
                        <span><?= htmlspecialchars($rm['effective_view_direction'] ?? 'City View') ?></span>
                    </div>

                    <!-- BẢNG 3 MỨC GIÁ -->
                    <div style="background: var(--surface-dim); border: 1px solid var(--border); border-radius: 8px; padding: 8px 10px; margin-bottom: 14px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 4px; text-align: center;">
                            <div style="background: #FFFFFF; padding: 5px 2px; border-radius: 4px; border: 1px solid #E2E8F0;">
                                <div style="font-size: 9.5px; color: #0284C7; font-weight: 700;">⏱️ Theo Giờ</div>
                                <div style="font-size: 11.5px; font-weight: 800; color: #0F172A;"><?= Helper::formatVND($priceHour) ?></div>
                            </div>
                            <div style="background: #FFFFFF; padding: 5px 2px; border-radius: 4px; border: 1px solid #E2E8F0;">
                                <div style="font-size: 9.5px; color: #6366F1; font-weight: 700;">🌙 Qua Đêm</div>
                                <div style="font-size: 11.5px; font-weight: 800; color: #0F172A;"><?= Helper::formatVND($priceOvernight) ?></div>
                            </div>
                            <div style="background: #FFFFFF; padding: 5px 2px; border-radius: 4px; border: 1px solid #E2E8F0;">
                                <div style="font-size: 9.5px; color: #B45309; font-weight: 700;">☀️ Cả Ngày</div>
                                <div style="font-size: 11.5px; font-weight: 800; color: #0F172A;"><?= Helper::formatVND($priceDay) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="stay-card-footer" style="margin-top: auto; padding-top: 10px; border-top: 1px solid var(--border);">
                        <div>
                            <span style="font-size: 11px; color: var(--text-muted); display: block;">Chỉ từ</span>
                            <div class="stay-card-price" style="font-size: 18px;">
                                <?= Helper::formatVND($priceHour) ?>
                                <span style="font-size: 12px;">/ giờ</span>
                            </div>
                        </div>
                        <a href="<?= $baseUrl ?>room/detail/<?= $rm['id'] ?>" class="btn <?= $isVip ? 'btn-gold' : 'btn-outline' ?> btn-sm" style="font-weight: 700; padding: 8px 14px;">
                            Xem &amp; Đặt &rarr;
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="text-align: center; margin-top: 40px;">
        <a href="<?= $baseUrl ?>room" class="btn btn-primary" style="padding: 12px 32px; font-size: 15px; font-weight: 700;">
            Khám Phá Toàn Bộ Buồng Phòng Hotel Manager &rarr;
        </a>
    </div>
</section>

<!-- GIỚI THIỆU KHÁCH SẠN HOTEL MANAGER -->
<section class="container" style="margin-top: 90px;">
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
                    <p style="font-size: 12.5px; color: var(--text-muted); margin-top: 4px;">Dịch vụ quản gia và lễ tân 24/7 chu toàn từng khoảnh khắc.</p>
                </div>
                <div style="background: #FFFFFF; padding: 18px; border-radius: 12px; border: 1px solid var(--border);">
                    <div class="value-num">500m</div>
                    <div class="value-title">Bãi Biển Riêng</div>
                    <p style="font-size: 12.5px; color: var(--text-muted); margin-top: 4px;">Bờ cát trắng mịn, an ninh riêng tư tuyệt đối.</p>
                </div>
            </div>
            <div style="margin-top: 24px; display: flex; gap: 14px; flex-wrap: wrap;">
                <a href="<?= $baseUrl ?>about" class="btn btn-outline">Tìm Hiểu Về Hotel Manager &rarr;</a>
                <a href="<?= $baseUrl ?>room" class="btn btn-gold">Đặt Phòng Nghỉ Ngay &rarr;</a>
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

    <div style="text-align: center; margin-top: 36px;">
        <a href="<?= $baseUrl ?>about" class="btn btn-outline" style="padding: 12px 32px; font-weight: 700;">
            Xem Thêm Lịch Sử &amp; Kiến Trúc Hotel Manager &rarr;
        </a>
    </div>
</section>

<!-- DỊCH VỤ & TIỆN ÍCH 5 SAO -->
<section class="container" style="margin-top: 100px; margin-bottom: 80px;">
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

    <div style="text-align: center; margin-top: 36px;">
        <a href="<?= $baseUrl ?>service" class="btn btn-outline" style="padding: 12px 32px; font-weight: 700;">
            Khám Phá Toàn Bộ Dịch Vụ &amp; Tiện Ích Độc Quyền &rarr;
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
