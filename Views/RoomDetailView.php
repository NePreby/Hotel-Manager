<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';

$nights = Helper::calculateNights($checkIn, $checkOut);
$estimatedTotal = $room['base_price'] * $nights;

// Chuẩn bị album tối thiểu 5 ảnh chất lượng cao để hiển thị Mosaic Grid chuẩn quốc tế
$galleryImages = [];
if (!empty($images)) {
    foreach ($images as $img) {
        $galleryImages[] = [
            'url' => $img['image_url'],
            'caption' => !empty($img['caption']) ? $img['caption'] : $room['name']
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

// Hàm render SVG Icon tương ứng với mã tiện nghi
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
    <div class="detail-header-block">
        <span class="section-subtitle"><?= htmlspecialchars($room['hotel_name']) ?> &bull; <?= htmlspecialchars($room['hotel_city']) ?></span>
        <h1 style="font-size: 38px; margin-top: 4px; margin-bottom: 6px;"><?= htmlspecialchars($room['name']) ?></h1>
        <p style="color: var(--text-muted); font-size: 14.5px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: -1px; margin-right: 4px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <?= htmlspecialchars($room['hotel_address']) ?>
        </p>
    </div>

    <!-- MOSAIC 5-PHOTO GALLERY -->
    <div class="mosaic-gallery" id="roomGallery">
        <!-- ẢNH LỚN BÊN TRÁI -->
        <div class="mosaic-main" onclick="openLightbox(0)">
            <img src="<?= htmlspecialchars($galleryImages[0]['url']) ?>" alt="<?= htmlspecialchars($galleryImages[0]['caption']) ?>">
        </div>

        <!-- 4 ẢNH NHỎ LƯỚI 2x2 BÊN PHẢI -->
        <div class="mosaic-grid-sub">
            <?php for ($i = 1; $i <= 4; $i++): ?>
                <?php if (isset($galleryImages[$i])): ?>
                    <div class="mosaic-sub-item" onclick="openLightbox(<?= $i ?>)">
                        <img src="<?= htmlspecialchars($galleryImages[$i]['url']) ?>" alt="<?= htmlspecialchars($galleryImages[$i]['caption']) ?>" loading="lazy">
                    </div>
                <?php endif; ?>
            <?php endfor; ?>
        </div>

        <!-- NÚT XEM TẤT CẢ ẢNH -->
        <button type="button" class="mosaic-badge-btn" onclick="openLightbox(0)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            Xem tất cả <?= count($galleryImages) ?> ảnh
        </button>
    </div>

    <!-- NỘI DUNG CHI TIẾT & BOOKING DOCK -->
    <div class="detail-main-layout">
        <!-- CỘT TRÁI: THÔNG TIN CHI TIẾT -->
        <div>
            <!-- THANH THÔNG SỐ BUỒNG PHÒNG -->
            <div class="detail-specs-strip">
                <div class="detail-spec-item">
                    <span class="detail-spec-label">Diện Tích</span>
                    <p class="detail-spec-val"><?= htmlspecialchars($room['size_m2']) ?> m²</p>
                </div>
                <div class="detail-spec-item">
                    <span class="detail-spec-label">Loại Giường</span>
                    <p class="detail-spec-val"><?= htmlspecialchars($room['bed_type']) ?></p>
                </div>
                <div class="detail-spec-item">
                    <span class="detail-spec-label">Sức Chứa</span>
                    <p class="detail-spec-val"><?= htmlspecialchars($room['capacity_adults']) ?> người lớn, <?= htmlspecialchars($room['capacity_children']) ?> trẻ em</p>
                </div>
                <div class="detail-spec-item">
                    <span class="detail-spec-label">Tầm Nhìn</span>
                    <p class="detail-spec-val"><?= htmlspecialchars($room['view_direction']) ?></p>
                </div>
            </div>

            <div style="margin-bottom: 40px;">
                <h3 style="font-size: 22px; margin-bottom: 14px;">Mô Tả Không Gian</h3>
                <p style="line-height: 1.85; color: #334155; font-size: 15px; white-space: pre-line;"><?= htmlspecialchars($room['description']) ?></p>
            </div>

            <!-- TIỆN NGHI CAO CẤP VỚI SVG ICONS -->
            <div style="margin-bottom: 44px;">
                <h3 style="font-size: 22px; margin-bottom: 20px;">Đặc Quyền &amp; Tiện Nghi Buồng Phòng</h3>
                <div class="amenities-grid">
                    <?php if (!empty($amenities)): ?>
                        <?php foreach ($amenities as $amenity): ?>
                            <div class="amenity-card">
                                <div class="amenity-icon-wrap">
                                    <?= renderAmenityIcon($amenity['code'] ?? '') ?>
                                </div>
                                <span class="amenity-name"><?= htmlspecialchars($amenity['name']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="amenity-card">
                            <div class="amenity-icon-wrap">
                                <?= renderAmenityIcon('buffet_breakfast') ?>
                            </div>
                            <span class="amenity-name">Bữa sáng buffet thượng hạng miễn phí</span>
                        </div>
                        <div class="amenity-card">
                            <div class="amenity-icon-wrap">
                                <?= renderAmenityIcon('high_speed_wifi') ?>
                            </div>
                            <span class="amenity-name">Wifi tốc độ cao 500Mbps toàn khu</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ĐÁNH GIÁ CỦA KHÁCH HÀNG -->
            <div>
                <h3 style="font-size: 22px; margin-bottom: 20px;">Đánh Giá Từ Khách Hàng (<?= count($reviews) ?>)</h3>
                <?php if (empty($reviews)): ?>
                    <div style="background: var(--surface); padding: 32px; border-radius: var(--radius-md); border: 1px solid var(--border); text-align: center;">
                        <p style="color: var(--text-muted); font-size: 14.5px;">Chưa có đánh giá nào cho loại phòng này. Hãy là vị khách đầu tiên trải nghiệm dịch vụ nghỉ dưỡng độc bản!</p>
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

        <!-- CỘT PHẢI: STICKY BOOKING DOCK -->
        <aside class="sticky-booking-card">
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid var(--border);">
                <div>
                    <span style="font-size: 28px; font-weight: 800; color: var(--primary);" id="price_per_night" data-price="<?= $room['base_price'] ?>">
                        <?= Helper::formatVND($room['base_price']) ?>
                    </span>
                    <span style="font-size: 13px; color: var(--text-muted); font-weight: 500;">/ đêm</span>
                </div>
                <?php if ($availableCount > 0): ?>
                    <span class="badge badge-success">Còn <?= $availableCount ?> phòng trống</span>
                <?php else: ?>
                    <span class="badge badge-danger">Hết phòng</span>
                <?php endif; ?>
            </div>

            <form action="<?= $baseUrl ?>booking" method="GET">
                <input type="hidden" name="room_type_id" value="<?= $room['id'] ?>">

                <div class="form-group">
                    <label class="form-label">Ngày Nhận Phòng (Check-in)</label>
                    <input type="date" name="check_in" id="check_in_input" class="form-control" 
                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>" 
                           value="<?= htmlspecialchars($checkIn) ?>" required>
                    <small style="display: block; font-size: 11px; color: var(--text-muted); margin-top: 4px;">* Tối thiểu từ ngày mai</small>
                </div>

                <div class="form-group">
                    <label class="form-label">Ngày Trả Phòng (Check-out)</label>
                    <input type="date" name="check_out" id="check_out_input" class="form-control" 
                           min="<?= htmlspecialchars($checkIn) ?>" 
                           value="<?= htmlspecialchars($checkOut) ?>" required>
                    <small style="display: block; font-size: 11px; color: var(--text-muted); margin-top: 4px;">* Tối thiểu từ ngày nhận phòng</small>
                </div>

                <!-- TÍNH TOÁN DỰ KIẾN -->
                <div class="booking-calc-box">
                    <div class="booking-calc-row">
                        <span>Thời gian lưu trú:</span>
                        <strong id="nights_count" style="color: var(--primary);"><?= $nights ?> đêm</strong>
                    </div>
                    <div class="booking-calc-row">
                        <span>Thuế GTGT &amp; Phí dịch vụ:</span>
                        <span style="color: var(--success); font-weight: 600;">Đã bao gồm</span>
                    </div>
                    <div class="booking-calc-row total">
                        <span>Tổng chi phí dự kiến:</span>
                        <span id="total_calculated" style="color: var(--secondary); font-size: 18px; font-weight: 800;"><?= Helper::formatVND($estimatedTotal) ?></span>
                    </div>
                </div>

                <?php if ($availableCount > 0): ?>
                    <button type="submit" class="btn btn-gold btn-block" style="padding: 14px; font-size: 15px;">
                        Tiến Hành Đặt Phòng
                    </button>
                <?php else: ?>
                    <button type="button" class="btn btn-outline btn-block" disabled style="opacity: 0.6; cursor: not-allowed; padding: 14px;">
                        Đã Hết Phòng Trong Kỳ Này
                    </button>
                <?php endif; ?>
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
    // Lưu danh sách dữ liệu ảnh phòng vào biến JS
    window.galleryData = <?= json_encode($galleryImages) ?>;
</script>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
