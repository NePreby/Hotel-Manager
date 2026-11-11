<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';

$nights = Helper::calculateNights($checkIn, $checkOut);
$estimatedTotal = $room['base_price'] * $nights;
$primaryImgUrl = !empty($images) ? $images[0]['image_url'] : 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 80px;">
    <!-- TIÊU ĐỀ & ĐỊA ĐIỂM -->
    <div style="margin-bottom: 28px;">
        <span class="section-subtitle"><?= htmlspecialchars($room['hotel_name']) ?> &bull; <?= htmlspecialchars($room['hotel_city']) ?></span>
        <h1 style="font-size: 38px; margin-top: 6px; line-height: 1.25;"><?= htmlspecialchars($room['name']) ?></h1>
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;"><?= htmlspecialchars($room['hotel_address']) ?></p>
    </div>

    <!-- ALBUM ẢNH PHÒNG NGHỈ (CLICK ĐỔI ẢNH CHÍNH HOẶC MỞ XEM LỚN) -->
    <div class="detail-gallery-grid">
        <div class="detail-gallery-main" id="main_gallery_wrapper" title="Nhấp để xem ảnh đầy đủ">
            <img src="<?= htmlspecialchars($primaryImgUrl) ?>" 
                 alt="<?= htmlspecialchars($room['name']) ?>" id="main_gallery_img">
        </div>
        <div class="detail-gallery-thumbs">
            <?php 
                $subImages = array_slice($images, 1, 2);
                if (empty($subImages)) {
                    $subImages = [
                        ['image_url' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800'],
                        ['image_url' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800']
                    ];
                }
                foreach ($subImages as $idx => $img):
            ?>
                <div class="detail-gallery-thumb" data-full-src="<?= htmlspecialchars($img['image_url']) ?>" title="Nhấp để đổi sang ảnh chính">
                    <img src="<?= htmlspecialchars($img['image_url']) ?>" alt="Gallery <?= $idx + 1 ?>">
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- NỘI DUNG CHI TIẾT & BOOKING DOCK -->
    <div class="detail-main-layout">
        <!-- CỘT TRÁI: THÔNG TIN CHI TIẾT -->
        <div>
            <!-- THÔNG SỐ CƠ BẢN (RESPONSIVE GRID) -->
            <div class="detail-specs-bar">
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; display: block; margin-bottom: 4px;">Diện Tích</span>
                    <p style="font-size: 16px; font-weight: 700; color: var(--primary);"><?= htmlspecialchars($room['size_m2']) ?> m²</p>
                </div>
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; display: block; margin-bottom: 4px;">Loại Giường</span>
                    <p style="font-size: 16px; font-weight: 700; color: var(--primary);"><?= htmlspecialchars($room['bed_type']) ?></p>
                </div>
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; display: block; margin-bottom: 4px;">Sức Chứa</span>
                    <p style="font-size: 16px; font-weight: 700; color: var(--primary);"><?= htmlspecialchars($room['capacity_adults']) ?> lớn, <?= htmlspecialchars($room['capacity_children']) ?> trẻ em</p>
                </div>
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; display: block; margin-bottom: 4px;">Tầm Nhìn</span>
                    <p style="font-size: 16px; font-weight: 700; color: var(--primary);"><?= htmlspecialchars($room['view_direction']) ?></p>
                </div>
            </div>

            <div style="margin-bottom: 36px;">
                <h3 style="font-size: 22px; margin-bottom: 16px; color: var(--primary);">Mô Tả Không Gian Lưu Trú</h3>
                <p style="line-height: 1.8; color: #334155; font-size: 15px; white-space: pre-line;"><?= htmlspecialchars($room['description']) ?></p>
            </div>

            <!-- TIỆN NGHI CAO CẤP -->
            <div style="margin-bottom: 44px;">
                <h3 style="font-size: 22px; margin-bottom: 20px; color: var(--primary);">Đặc Quyền &amp; Tiện Nghi Buồng Phòng</h3>
                <div class="form-grid-2">
                    <?php if (!empty($amenities)): ?>
                        <?php foreach ($amenities as $amenity): ?>
                            <div style="display: flex; align-items: center; gap: 12px; padding: 14px 18px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md);">
                                <span style="color: var(--secondary); font-weight: 700; font-size: 18px;">&bull;</span>
                                <span style="font-weight: 600; font-size: 14px; color: var(--primary);"><?= htmlspecialchars($amenity['name']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="padding: 14px 18px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md);">
                            <span style="color: var(--text-muted);">Bao gồm bữa sáng buffet thượng hạng, wifi 500Mbps và quản gia phục vụ.</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ĐÁNH GIÁ CỦA KHÁCH HÀNG -->
            <div>
                <h3 style="font-size: 22px; margin-bottom: 20px; color: var(--primary);">Nhận Xét Từ Khách Hàng (<?= count($reviews) ?>)</h3>
                <?php if (empty($reviews)): ?>
                    <div style="background: var(--surface); padding: 32px; text-align: center; border-radius: var(--radius-md); border: 1px solid var(--border);">
                        <p style="color: var(--text-muted); font-style: italic;">Chưa có nhận xét nào cho loại phòng này. Hãy là vị khách đầu tiên trải nghiệm dịch vụ!</p>
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <?php foreach ($reviews as $rev): ?>
                            <div style="background: var(--surface); padding: 22px; border-radius: var(--radius-md); border: 1px solid var(--border);">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <strong style="color: var(--primary); font-size: 15px;"><?= htmlspecialchars($rev['user_name'] ?? 'Hội viên AuraStay') ?></strong>
                                    <span style="color: var(--secondary); font-weight: 700; letter-spacing: 2px;"><?= str_repeat('★', (int)$rev['rating']) ?></span>
                                </div>
                                <?php if (!empty($rev['title'])): ?>
                                    <h4 style="font-size: 15px; margin-bottom: 6px; color: var(--primary); font-weight: 600;"><?= htmlspecialchars($rev['title']) ?></h4>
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
        <aside style="position: sticky; top: 100px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 28px; box-shadow: var(--shadow-lg);">
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid var(--border);">
                <div>
                    <span style="font-size: 28px; font-weight: 700; font-family: var(--font-serif); color: var(--primary);" id="price_per_night" data-price="<?= $room['base_price'] ?>">
                        <?= Helper::formatVND($room['base_price']) ?>
                    </span>
                    <span style="font-size: 13px; color: var(--text-muted);">/ đêm</span>
                </div>
                <div id="availability_badge">
                    <?php if ($availableCount > 0): ?>
                        <span class="badge badge-success">Còn <?= $availableCount ?> phòng trống</span>
                    <?php else: ?>
                        <span class="badge badge-danger">Hết phòng</span>
                    <?php endif; ?>
                </div>
            </div>

            <form action="<?= $baseUrl ?>booking" method="GET" id="booking_form">
                <input type="hidden" name="room_type_id" id="room_type_id" value="<?= $room['id'] ?>">

                <div class="form-group">
                    <label class="form-label">Ngày Nhận Phòng (Check-in)</label>
                    <input type="date" name="check_in" id="check_in_input" class="form-control" 
                           value="<?= htmlspecialchars($checkIn) ?>" 
                           min="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Ngày Trả Phòng (Check-out)</label>
                    <input type="date" name="check_out" id="check_out_input" class="form-control" 
                           value="<?= htmlspecialchars($checkOut) ?>" 
                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                </div>

                <!-- TÍNH TOÁN DỰ KIẾN -->
                <div style="background: var(--surface-dim); padding: 18px; border-radius: var(--radius-md); margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px;">
                        <span>Thời gian lưu trú:</span>
                        <strong id="nights_count"><?= $nights ?> đêm</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px;">
                        <span>Thuế GTGT &amp; Phí quản gia:</span>
                        <span style="color: var(--success); font-weight: 600;">Đã bao gồm</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; color: var(--primary); padding-top: 10px; border-top: 1px solid #CBD5E1;">
                        <span>Tổng chi phí:</span>
                        <span id="total_calculated" style="color: var(--secondary); font-size: 18px;"><?= Helper::formatVND($estimatedTotal) ?></span>
                    </div>
                </div>

                <button type="submit" id="submit_booking_btn" class="btn btn-gold btn-block" style="padding: 15px; font-size: 15px;" <?= ($availableCount <= 0) ? 'disabled style="opacity: 0.6; cursor: not-allowed;"' : '' ?>>
                    <?= ($availableCount > 0) ? 'Tiến Hành Đặt Phòng' : 'Đã Hết Phòng Trong Kỳ Này' ?>
                </button>
            </form>
        </aside>
    </div>
</div>

<!-- LIGHTBOX MODAL (XEM ẢNH FULLSCREEN) -->
<div class="lightbox-modal" id="lightbox_modal">
    <div class="lightbox-content">
        <button type="button" class="lightbox-close" id="lightbox_close">&times;</button>
        <img src="" id="lightbox_img" alt="Zoomed Preview">
    </div>
</div>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
