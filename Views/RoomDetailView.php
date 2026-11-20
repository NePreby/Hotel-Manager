<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';

$displayName = !empty($room['name']) ? $room['name'] : ($room['display_name'] ?? ('Phòng ' . $room['room_number']));
$isVip = ($room['room_type_id'] == 1 || strtoupper($room['room_type_name'] ?? '') === 'VIP');

$priceHour = (float)($room['effective_price_hour'] ?? 100000);
$priceOvernight = (float)($room['effective_price_overnight'] ?? 650000);
$priceDay = (float)($room['effective_price_day'] ?? 1200000);

// Chuẩn bị album ảnh
$galleryImages = [];
if (!empty($images)) {
    foreach ($images as $img) {
        $galleryImages[] = [
            'url' => $img['image_url'],
            'caption' => !empty($img['caption']) ? $img['caption'] : $displayName
        ];
    }
}

$curatedFallbacks = [
    ['url' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1400&auto=format&fit=crop&q=80', 'caption' => 'Không gian phòng ngủ tổng thể sang trọng'],
    ['url' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=1000&auto=format&fit=crop&q=80', 'caption' => 'Phòng tắm cẩm thạch với bồn ngâm đôi'],
    ['url' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=1000&auto=format&fit=crop&q=80', 'caption' => 'Ban công ngắm nhìn trọn vẹn bình minh'],
    ['url' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1000&auto=format&fit=crop&q=80', 'caption' => 'Khu vực thưởng trà và thư giãn riêng tư'],
    ['url' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=1000&auto=format&fit=crop&q=80', 'caption' => 'Tiện nghi phòng nghỉ cao cấp chuẩn 5 sao']
];

$fbIndex = 0;
while (count($galleryImages) < 5 && $fbIndex < count($curatedFallbacks)) {
    $galleryImages[] = $curatedFallbacks[$fbIndex++];
}

function renderAmenityIcon(string $code): string {
    return match ($code) {
        'private_pool' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 6c.6.5 1.2 1 2.5 1C7 7 7 5 9.5 5c2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M2 12c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M2 18c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/></svg>',
        'private_butler' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>',
        'airport_limousine' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/></svg>',
        'buffet_breakfast' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>',
        'high_speed_wifi' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13a10 10 0 0 1 14 0"/><path d="M8.5 16.5a5 5 0 0 1 7 0"/><path d="M2 8.82a15 15 0 0 1 20 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>',
        'luxury_bathtub' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6h6"/><path d="M12 3v3"/><path d="M4 12h16c0 4.4-3.6 8-8 8s-8-3.6-8-8z"/><path d="M4 12V9a2 2 0 0 1 2-2h1"/><path d="M6 20l-1 2"/><path d="M18 20l1 2"/></svg>',
        'premium_minibar' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 22h8"/><path d="M12 11v11"/><path d="m19 3-4 8H9L5 3z"/></svg>',
        'daily_spa' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a5 5 0 0 0-5 5c0 3 5 8 5 8s5-5 5-8a5 5 0 0 0-5-5z"/><path d="M12 15c-3 0-8 2-8 5v2h16v-2c0-3-5-5-8-5z"/></svg>',
        default => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>'
    };
}
?>

<div class="container" style="margin-top: 40px; margin-bottom: 80px;">
    <!-- TIÊU ĐỀ & ĐỊA ĐIỂM -->
    <div class="detail-header-block" style="margin-bottom: 24px;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
            <span style="background: <?= $isVip ? '#FEF3C7' : '#E2E8F0' ?>; color: <?= $isVip ? '#92400E' : '#1E293B' ?>; font-weight: 800; padding: 4px 12px; border-radius: 6px; font-size: 13px;">
                <?= $isVip ? '★ HẠNG VIP' : '✦ HẠNG STANDARD' ?>
            </span>
            <span style="font-size: 14px; color: var(--text-muted); font-weight: 600;">
                <?php if (!empty($room['room_code'])): ?>Mã: <strong><?= htmlspecialchars($room['room_code']) ?></strong> &bull; <?php endif; ?>Số phòng: <strong><?= htmlspecialchars($room['room_number']) ?></strong> &bull; Tầng <?= htmlspecialchars($room['floor']) ?>
            </span>
        </div>
        <h1 style="font-size: 36px; margin: 0 0 8px;"><?= htmlspecialchars($displayName) ?></h1>
        <p style="color: var(--text-muted); font-size: 14.5px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: -2px; margin-right: 4px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            Khách Sạn <?= htmlspecialchars($room['hotel_name']) ?> &bull; <?= htmlspecialchars($room['hotel_address'] ?? 'Võ Nguyên Giáp, Ngũ Hành Sơn, Đà Nẵng') ?>
        </p>
    </div>

    <!-- MOSAIC 5-PHOTO GALLERY -->
    <div class="mosaic-gallery" id="roomGallery">
        <div class="mosaic-main" onclick="openLightbox(0)">
            <img src="<?= htmlspecialchars($galleryImages[0]['url']) ?>" alt="<?= htmlspecialchars($galleryImages[0]['caption']) ?>">
        </div>

        <div class="mosaic-grid-sub">
            <?php for ($i = 1; $i <= 4; $i++): ?>
                <?php if (isset($galleryImages[$i])): ?>
                    <div class="mosaic-sub-item" onclick="openLightbox(<?= $i ?>)">
                        <img src="<?= htmlspecialchars($galleryImages[$i]['url']) ?>" alt="<?= htmlspecialchars($galleryImages[$i]['caption']) ?>" loading="lazy">
                    </div>
                <?php endif; ?>
            <?php endfor; ?>
        </div>

        <button type="button" class="mosaic-badge-btn" onclick="openLightbox(0)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            Xem tất cả <?= count($galleryImages) ?> ảnh
        </button>
    </div>

    <!-- NỘI DUNG CHI TIẾT & BOOKING DOCK -->
    <div class="detail-main-layout" style="display: grid; grid-template-columns: 1fr 420px; gap: 40px; margin-top: 36px; align-items: start;">
        <!-- CỘT TRÁI: THÔNG TIN CHI TIẾT -->
        <div>
            <!-- THANH THÔNG SỐ BUỒNG PHÒNG -->
            <div class="detail-specs-strip" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; background: var(--surface); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border); margin-bottom: 32px;">
                <div class="detail-spec-item">
                    <span class="detail-spec-label" style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700;">Diện Tích</span>
                    <p class="detail-spec-val" style="font-size: 16px; font-weight: 700; color: var(--primary); margin: 4px 0 0;"><?= htmlspecialchars($room['effective_size_m2'] ?? 40) ?> m²</p>
                </div>
                <div class="detail-spec-item">
                    <span class="detail-spec-label" style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700;">Loại Giường</span>
                    <p class="detail-spec-val" style="font-size: 16px; font-weight: 700; color: var(--primary); margin: 4px 0 0;"><?= htmlspecialchars($room['effective_bed_type'] ?? '1 King Bed') ?></p>
                </div>
                <div class="detail-spec-item">
                    <span class="detail-spec-label" style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700;">Sức Chứa</span>
                    <p class="detail-spec-val" style="font-size: 16px; font-weight: 700; color: var(--primary); margin: 4px 0 0;">👥 <?= htmlspecialchars($room['effective_guests'] ?? $room['max_guests'] ?? 2) ?> khách</p>
                </div>
                <div class="detail-spec-item">
                    <span class="detail-spec-label" style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700;">Tầm Nhìn</span>
                    <p class="detail-spec-val" style="font-size: 16px; font-weight: 700; color: var(--primary); margin: 4px 0 0;"><?= htmlspecialchars($room['effective_view_direction'] ?? 'Ocean View') ?></p>
                </div>
            </div>

            <!-- BẢNG TỔNG QUAN 3 MỨC GIÁ -->
            <div style="background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: 12px; padding: 20px; margin-bottom: 36px;">
                <h3 style="font-size: 17px; font-weight: 800; color: var(--primary); margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.05em;">
                    💰 Biểu Phí &amp; 3 Hình Thức Thuê Phòng
                </h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px;">
                    <div style="background: #FFFFFF; border: 1px solid #BAE6FD; border-radius: 8px; padding: 14px;">
                        <span style="font-size: 12px; font-weight: 700; color: #0284C7; display: block; margin-bottom: 4px;">⏱️ THEO GIỜ</span>
                        <div style="font-size: 20px; font-weight: 800; color: #0F172A;"><?= Helper::formatVND($priceHour) ?></div>
                        <span style="font-size: 12px; color: var(--text-muted);">Mỗi giờ thuê</span>
                    </div>

                    <div style="background: #FFFFFF; border: 1px solid #C7D2FE; border-radius: 8px; padding: 14px;">
                        <span style="font-size: 12px; font-weight: 700; color: #4338CA; display: block; margin-bottom: 4px;">🌙 QUA ĐÊM</span>
                        <div style="font-size: 20px; font-weight: 800; color: #0F172A;"><?= Helper::formatVND($priceOvernight) ?></div>
                        <span style="font-size: 12px; color: var(--text-muted);">21:00 - 11:00 hôm sau</span>
                    </div>

                    <div style="background: #FFFFFF; border: 1px solid #FDE68A; border-radius: 8px; padding: 14px;">
                        <span style="font-size: 12px; font-weight: 700; color: #92400E; display: block; margin-bottom: 4px;">☀️ CẢ NGÀY</span>
                        <div style="font-size: 20px; font-weight: 800; color: #0F172A;"><?= Helper::formatVND($priceDay) ?></div>
                        <span style="font-size: 12px; color: var(--text-muted);">Nhận 14:00 - Trả 12:00</span>
                    </div>
                </div>
            </div>

            <!-- MÔ TẢ KHÔNG GIAN -->
            <div style="margin-bottom: 40px;">
                <h3 style="font-size: 22px; margin-bottom: 14px;">Mô Tả Không Gian &amp; Thiết Kế</h3>
                <p style="line-height: 1.85; color: #334155; font-size: 15px; white-space: pre-line;">
                    <?= htmlspecialchars($room['notes'] ?? ($room['description'] ?? 'Không gian phòng nghỉ được thiết kế tinh tế theo tiêu chuẩn 5 sao quốc tế, trang bị đầy đủ nội thất cao cấp và mang lại cảm giác thư thái tối đa.')) ?>
                </p>
            </div>

            <!-- TIỆN NGHI CAO CẤP -->
            <div style="margin-bottom: 44px;">
                <h3 style="font-size: 22px; margin-bottom: 20px;">Đặc Quyền &amp; Tiện Nghi Đi Kèm</h3>
                <div class="amenities-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px;">
                    <?php if (!empty($amenities)): ?>
                        <?php foreach ($amenities as $amenity): ?>
                            <div class="amenity-card" style="display: flex; align-items: center; gap: 12px; background: var(--surface); padding: 12px 16px; border-radius: 8px; border: 1px solid var(--border);">
                                <div class="amenity-icon-wrap" style="color: var(--secondary);">
                                    <?= renderAmenityIcon($amenity['code'] ?? '') ?>
                                </div>
                                <span class="amenity-name" style="font-size: 14px; font-weight: 500; color: var(--primary);"><?= htmlspecialchars($amenity['name']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="amenity-card" style="display: flex; align-items: center; gap: 12px; background: var(--surface); padding: 12px 16px; border-radius: 8px; border: 1px solid var(--border);">
                            <div class="amenity-icon-wrap" style="color: var(--secondary);"><?= renderAmenityIcon('buffet_breakfast') ?></div>
                            <span class="amenity-name" style="font-size: 14px; font-weight: 500;">Bữa sáng buffet thượng hạng miễn phí</span>
                        </div>
                        <div class="amenity-card" style="display: flex; align-items: center; gap: 12px; background: var(--surface); padding: 12px 16px; border-radius: 8px; border: 1px solid var(--border);">
                            <div class="amenity-icon-wrap" style="color: var(--secondary);"><?= renderAmenityIcon('high_speed_wifi') ?></div>
                            <span class="amenity-name" style="font-size: 14px; font-weight: 500;">Wifi tốc độ cao phủ sóng toàn phòng</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ĐÁNH GIÁ CỦA KHÁCH HÀNG -->
            <div>
                <h3 style="font-size: 22px; margin-bottom: 20px;">Đánh Giá Từ Khách Hàng (<?= count($reviews) ?>)</h3>
                <?php if (empty($reviews)): ?>
                    <div style="background: var(--surface); padding: 32px; border-radius: var(--radius-md); border: 1px solid var(--border); text-align: center;">
                        <p style="color: var(--text-muted); font-size: 14.5px;">Chưa có đánh giá nào cho phòng này. Hãy là vị khách đầu tiên trải nghiệm dịch vụ nghỉ dưỡng thượng lưu!</p>
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <?php foreach ($reviews as $rev): ?>
                            <div style="background: var(--surface); padding: 22px; border-radius: var(--radius-md); border: 1px solid var(--border);">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                    <strong style="color: var(--primary); font-size: 15px;"><?= htmlspecialchars($rev['user_name'] ?? 'Hội viên Hotel Manager') ?></strong>
                                    <span style="color: var(--secondary); font-size: 14px; letter-spacing: 2px;"><?= str_repeat('★', (int)$rev['rating']) ?></span>
                                </div>
                                <?php if (!empty($rev['title'])): ?>
                                    <h4 style="font-size: 15px; margin-bottom: 6px; font-weight: 700;"><?= htmlspecialchars($rev['title']) ?></h4>
                                <?php endif; ?>
                                <p style="font-size: 14px; color: #475569; line-height: 1.6;"><?= htmlspecialchars($rev['comment']) ?></p>
                                <span style="font-size: 12px; color: #94A3B8; margin-top: 10px; display: block;"><?= Helper::formatDate($rev['created_at']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- CỘT PHẢI: INTERACTIVE BOOKING DOCK VỚI 3 HÌNH THỨC THUÊ -->
        <aside class="sticky-booking-card" style="background: #FFFFFF; border: 1.5px solid var(--border); border-radius: 14px; padding: 24px; box-shadow: var(--shadow-md); position: sticky; top: 90px;">
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--border);">
                <div>
                    <span style="font-size: 26px; font-weight: 800; color: var(--primary);" id="display_active_price">
                        <?= Helper::formatVND($priceDay) ?>
                    </span>
                    <span style="font-size: 13px; color: var(--text-muted); font-weight: 500;" id="display_active_unit">/ ngày</span>
                </div>
                <span class="badge badge-success" style="background: #D1FAE5; color: #065F46; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 700;">
                    Sẵn sàng đón khách
                </span>
            </div>

            <!-- TAB LỰA CHỌN HÌNH THỨC THUÊ -->
            <div style="margin-bottom: 18px;">
                <label class="form-label" style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); display: block; margin-bottom: 8px;">
                    Lựa Chọn Hình Thức Đặt Phòng:
                </label>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 6px;" id="bookingTypeTabs">
                    <button type="button" class="type-tab-btn active" data-type="daily" style="padding: 10px 4px; border: 1.5px solid var(--primary); background: var(--primary); color: #FFFFFF; border-radius: 8px; font-weight: 700; font-size: 12px; cursor: pointer; text-align: center;">
                        ☀️ Cả Ngày
                    </button>
                    <button type="button" class="type-tab-btn" data-type="overnight" style="padding: 10px 4px; border: 1.5px solid var(--border); background: #F8FAFC; color: var(--text); border-radius: 8px; font-weight: 700; font-size: 12px; cursor: pointer; text-align: center;">
                        🌙 Qua Đêm
                    </button>
                    <button type="button" class="type-tab-btn" data-type="hourly" style="padding: 10px 4px; border: 1.5px solid var(--border); background: #F8FAFC; color: var(--text); border-radius: 8px; font-weight: 700; font-size: 12px; cursor: pointer; text-align: center;">
                        ⏱️ Theo Giờ
                    </button>
                </div>
            </div>

            <form action="<?= $baseUrl ?>booking" method="GET" id="bookingForm">
                <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                <input type="hidden" name="booking_type" id="input_booking_type" value="daily">

                <!-- KHỐI 1: FORM CẢ NGÀY (DAILY) -->
                <div id="section_daily">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Ngày Nhận Phòng (14:00)</label>
                        <input type="date" name="check_in" id="daily_check_in" class="form-control" 
                               min="<?= date('Y-m-d') ?>" 
                               value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Ngày Trả Phòng (12:00)</label>
                        <input type="date" name="check_out" id="daily_check_out" class="form-control" 
                               min="<?= date('Y-m-d', strtotime('+1 day')) ?>" 
                               value="<?= date('Y-m-d', strtotime('+2 days')) ?>" required>
                    </div>
                </div>

                <!-- KHỐI 2: FORM QUA ĐÊM (OVERNIGHT) -->
                <div id="section_overnight" style="display: none;">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Ngày Nhận Phòng Qua Đêm</label>
                        <input type="date" name="overnight_date" id="overnight_date" class="form-control" 
                               min="<?= date('Y-m-d') ?>" 
                               value="<?= date('Y-m-d') ?>">
                        <span style="font-size: 11.5px; color: #4338CA; font-weight: 600; display: block; margin-top: 6px;">
                            🌙 Khung giờ: Nhận từ 21:00 tối &bull; Trả trước 11:00 trưa hôm sau.
                        </span>
                    </div>
                </div>

                <!-- KHỐI 3: FORM THEO GIỜ (HOURLY) -->
                <div id="section_hourly" style="display: none;">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Ngày Thuê Phòng</label>
                        <input type="date" name="hourly_date" id="hourly_date" class="form-control" 
                               min="<?= date('Y-m-d') ?>" 
                               value="<?= date('Y-m-d') ?>">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Giờ Nhận</label>
                            <select name="check_in_time" id="hourly_time" class="form-control">
                                <?php for ($h = 6; $h <= 22; $h++): ?>
                                    <?php $t = sprintf('%02d:00', $h); ?>
                                    <option value="<?= $t ?>" <?= ($h == 14) ? 'selected' : '' ?>><?= $t ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Thời Gian Thuê</label>
                            <select name="hours" id="hourly_hours" class="form-control">
                                <option value="1">1 giờ</option>
                                <option value="2" selected>2 giờ</option>
                                <option value="3">3 giờ</option>
                                <option value="4">4 giờ</option>
                                <option value="5">5 giờ</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- TÍNH TOÁN CHI PHÍ THỜI GIAN THỰC -->
                <div class="booking-calc-box" style="background: var(--surface-dim); padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                    <div class="booking-calc-row" style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px;">
                        <span id="calc_label_duration">Thời gian lưu trú:</span>
                        <strong id="calc_value_duration" style="color: var(--primary);">1 ngày</strong>
                    </div>
                    <div class="booking-calc-row" style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 8px;">
                        <span>Đơn giá áp dụng:</span>
                        <span id="calc_value_unit_price" style="font-weight: 600;"><?= Helper::formatVND($priceDay) ?></span>
                    </div>
                    <div class="booking-calc-row" style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 10px;">
                        <span>Thuế &amp; Phí dịch vụ:</span>
                        <span style="color: var(--success); font-weight: 600;">Đã bao gồm</span>
                    </div>
                    <div class="booking-calc-row total" style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 800; padding-top: 10px; border-top: 1px solid #CBD5E1;">
                        <span>Tổng chi phí:</span>
                        <span id="calc_total_amount" style="color: var(--secondary); font-size: 20px;"><?= Helper::formatVND($priceDay) ?></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-gold btn-block" style="padding: 14px; font-size: 15px; font-weight: 700;">
                    Tiến Hành Đặt Phòng Ngay &rarr;
                </button>
            </form>
        </aside>
    </div>
</div>

<!-- FULLSCREEN LIGHTBOX MODAL DIALOG -->
<div id="lightboxModal" class="lightbox-modal">
    <div class="lightbox-header">
        <span class="lightbox-counter" id="lightboxCounter">1 / <?= count($galleryImages) ?></span>
        <button type="button" class="lightbox-close-btn" onclick="closeLightbox()" title="Đóng (Esc)">✕</button>
    </div>

    <div class="lightbox-stage">
        <button type="button" class="lightbox-arrow lightbox-prev" onclick="changeLightboxImage(-1)" title="Ảnh trước (←)">❮</button>
        <div class="lightbox-image-wrap">
            <img id="lightboxActiveImg" src="" alt="Room Gallery" class="lightbox-active-img">
        </div>
        <button type="button" class="lightbox-arrow lightbox-next" onclick="changeLightboxImage(1)" title="Ảnh kế (→)">❯</button>
    </div>

    <div>
        <div class="lightbox-caption" id="lightboxCaption"></div>
        <div class="lightbox-thumbs-bar" id="lightboxThumbs">
            <?php foreach ($galleryImages as $idx => $gImg): ?>
                <div class="lightbox-thumb <?= ($idx === 0) ? 'active' : '' ?>" onclick="setLightboxIndex(<?= $idx ?>)">
                    <img src="<?= htmlspecialchars($gImg['url']) ?>" alt="Thumbnail">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
    window.galleryData = <?= json_encode($galleryImages) ?>;

    const PRICE_HOUR = <?= $priceHour ?>;
    const PRICE_OVERNIGHT = <?= $priceOvernight ?>;
    const PRICE_DAY = <?= $priceDay ?>;

    function formatVND(num) {
        return new Intl.NumberFormat('vi-VN').format(num) + ' đ';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const tabBtns = document.querySelectorAll('.type-tab-btn');
        const inputType = document.getElementById('input_booking_type');

        const secDaily = document.getElementById('section_daily');
        const secOvernight = document.getElementById('section_overnight');
        const secHourly = document.getElementById('section_hourly');

        const displayActivePrice = document.getElementById('display_active_price');
        const displayActiveUnit = document.getElementById('display_active_unit');

        const calcLabelDuration = document.getElementById('calc_label_duration');
        const calcValueDuration = document.getElementById('calc_value_duration');
        const calcValueUnitPrice = document.getElementById('calc_value_unit_price');
        const calcTotalAmount = document.getElementById('calc_total_amount');

        // Inputs
        const dailyIn = document.getElementById('daily_check_in');
        const dailyOut = document.getElementById('daily_check_out');
        const overnightDate = document.getElementById('overnight_date');
        const hourlyDate = document.getElementById('hourly_date');
        const hourlyHours = document.getElementById('hourly_hours');

        let currentType = 'daily';

        function updateCalculation() {
            if (currentType === 'daily') {
                displayActivePrice.textContent = formatVND(PRICE_DAY);
                displayActiveUnit.textContent = '/ ngày';

                const inDate = new Date(dailyIn.value);
                const outDate = new Date(dailyOut.value);
                let diffTime = outDate - inDate;
                let nights = Math.round(diffTime / (1000 * 60 * 60 * 24));
                if (nights < 1 || isNaN(nights)) nights = 1;

                const total = nights * PRICE_DAY;
                calcLabelDuration.textContent = 'Thời gian lưu trú:';
                calcValueDuration.textContent = nights + ' ngày';
                calcValueUnitPrice.textContent = formatVND(PRICE_DAY) + '/ngày';
                calcTotalAmount.textContent = formatVND(total);
            } else if (currentType === 'overnight') {
                displayActivePrice.textContent = formatVND(PRICE_OVERNIGHT);
                displayActiveUnit.textContent = '/ đêm';

                calcLabelDuration.textContent = 'Thời gian lưu trú:';
                calcValueDuration.textContent = '1 đêm (21:00 - 11:00)';
                calcValueUnitPrice.textContent = formatVND(PRICE_OVERNIGHT) + '/đêm';
                calcTotalAmount.textContent = formatVND(PRICE_OVERNIGHT);
            } else if (currentType === 'hourly') {
                displayActivePrice.textContent = formatVND(PRICE_HOUR);
                displayActiveUnit.textContent = '/ giờ';

                const hours = parseInt(hourlyHours.value, 10) || 1;
                const total = hours * PRICE_HOUR;

                calcLabelDuration.textContent = 'Thời gian thuê:';
                calcValueDuration.textContent = hours + ' giờ';
                calcValueUnitPrice.textContent = formatVND(PRICE_HOUR) + '/giờ';
                calcTotalAmount.textContent = formatVND(total);
            }
        }

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                tabBtns.forEach(b => {
                    b.classList.remove('active');
                    b.style.background = '#F8FAFC';
                    b.style.borderColor = 'var(--border)';
                    b.style.color = 'var(--text)';
                });
                btn.classList.add('active');
                btn.style.background = 'var(--primary)';
                btn.style.borderColor = 'var(--primary)';
                btn.style.color = '#FFFFFF';

                currentType = btn.getAttribute('data-type');
                inputType.value = currentType;

                secDaily.style.display = (currentType === 'daily') ? 'block' : 'none';
                secOvernight.style.display = (currentType === 'overnight') ? 'block' : 'none';
                secHourly.style.display = (currentType === 'hourly') ? 'block' : 'none';

                updateCalculation();
            });
        });

        if (dailyIn) dailyIn.addEventListener('change', () => {
            dailyOut.min = dailyIn.value;
            if (dailyOut.value <= dailyIn.value) {
                const nextDay = new Date(dailyIn.value);
                nextDay.setDate(nextDay.getDate() + 1);
                dailyOut.value = nextDay.toISOString().split('T')[0];
            }
            updateCalculation();
        });
        if (dailyOut) dailyOut.addEventListener('change', updateCalculation);
        if (hourlyHours) hourlyHours.addEventListener('change', updateCalculation);

        updateCalculation();
    });
</script>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
