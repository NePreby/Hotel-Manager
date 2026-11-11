<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';

$nights = Helper::calculateNights($checkIn, $checkOut);
$estimatedTotal = $room['base_price'] * $nights;
?>

<div class="container" style="margin-top: 40px; margin-bottom: 80px;">
    <!-- TIÊU ĐỀ & ĐỊA ĐIỂM -->
    <div style="margin-bottom: 24px;">
        <span class="section-subtitle"><?= htmlspecialchars($room['hotel_name']) ?> &bull; <?= htmlspecialchars($room['hotel_city']) ?></span>
        <h1 style="font-size: 40px; margin-top: 4px;"><?= htmlspecialchars($room['name']) ?></h1>
        <p style="color: var(--text-muted); font-size: 14px;"><?= htmlspecialchars($room['hotel_address']) ?></p>
    </div>

    <!-- ALBUM ẢNH PHÒNG NGHỈ -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px; border-radius: var(--radius-lg); overflow: hidden; margin-bottom: 40px;">
        <div style="height: 480px; overflow: hidden;">
            <img src="<?= htmlspecialchars(!empty($images) ? $images[0]['image_url'] : 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200') ?>" 
                 alt="<?= htmlspecialchars($room['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <div style="display: flex; flex-direction: column; gap: 16px; height: 480px;">
            <?php 
                $subImages = array_slice($images, 1, 2);
                if (empty($subImages)) {
                    $subImages = [
                        ['image_url' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800'],
                        ['image_url' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800']
                    ];
                }
                foreach ($subImages as $img):
            ?>
                <div style="flex: 1; overflow: hidden;">
                    <img src="<?= htmlspecialchars($img['image_url']) ?>" alt="Gallery" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- NỘI DUNG CHI TIẾT & BOOKING DOCK -->
    <div style="display: grid; grid-template-columns: 1fr 380px; gap: 48px; align-items: start;">
        <!-- CỘT TRÁI: THÔNG TIN CHI TIẾT -->
        <div>
            <!-- THÔNG SỐ CƠ BẢN -->
            <div style="display: flex; gap: 32px; padding: 24px; background: var(--surface); border-radius: var(--radius-lg); border: 1px solid var(--border); margin-bottom: 32px;">
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700;">Diện Tích</span>
                    <p style="font-size: 16px; font-weight: 600; color: var(--primary);"><?= htmlspecialchars($room['size_m2']) ?> m²</p>
                </div>
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700;">Loại Giường</span>
                    <p style="font-size: 16px; font-weight: 600; color: var(--primary);"><?= htmlspecialchars($room['bed_type']) ?></p>
                </div>
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700;">Sức Chứa</span>
                    <p style="font-size: 16px; font-weight: 600; color: var(--primary);"><?= htmlspecialchars($room['capacity_adults']) ?> người lớn, <?= htmlspecialchars($room['capacity_children']) ?> trẻ em</p>
                </div>
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700;">Tầm Nhìn</span>
                    <p style="font-size: 16px; font-weight: 600; color: var(--primary);"><?= htmlspecialchars($room['view_direction']) ?></p>
                </div>
            </div>

            <div style="margin-bottom: 36px;">
                <h3 style="font-size: 22px; margin-bottom: 16px;">Mô Tả Không Gian</h3>
                <p style="line-height: 1.8; color: #334155; font-size: 15px; white-space: pre-line;"><?= htmlspecialchars($room['description']) ?></p>
            </div>

            <!-- TIỆN NGHI CAO CẤP -->
            <div style="margin-bottom: 40px;">
                <h3 style="font-size: 22px; margin-bottom: 20px;">Đặc Quyền &amp; Tiện Nghi Buồng Phòng</h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                    <?php if (!empty($amenities)): ?>
                        <?php foreach ($amenities as $amenity): ?>
                            <div style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-md);">
                                <span style="color: var(--secondary); font-weight: 700;">&bull;</span>
                                <span style="font-weight: 500; font-size: 14px;"><?= htmlspecialchars($amenity['name']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color: var(--text-muted);">Đã bao gồm bữa sáng buffet và wifi tốc độ cao.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ĐÁNH GIÁ CỦA KHÁCH HÀNG -->
            <div>
                <h3 style="font-size: 22px; margin-bottom: 20px;">Đánh Giá Từ Khách Hàng (<?= count($reviews) ?>)</h3>
                <?php if (empty($reviews)): ?>
                    <p style="color: var(--text-muted); font-style: italic;">Chưa có đánh giá nào cho loại phòng này. Hãy là người đầu tiên trải nghiệm!</p>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <?php foreach ($reviews as $rev): ?>
                            <div style="background: var(--surface); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border);">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                    <strong style="color: var(--primary);"><?= htmlspecialchars($rev['user_name'] ?? 'Khách hàng') ?></strong>
                                    <span style="color: var(--secondary); font-weight: 700;"><?= str_repeat('★', (int)$rev['rating']) ?></span>
                                </div>
                                <h4 style="font-size: 15px; margin-bottom: 6px;"><?= htmlspecialchars($rev['title'] ?? '') ?></h4>
                                <p style="font-size: 14px; color: var(--text-muted);"><?= htmlspecialchars($rev['comment']) ?></p>
                                <span style="font-size: 12px; color: #94A3B8; margin-top: 8px; display: block;"><?= Helper::formatDate($rev['created_at']) ?></span>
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
                    <small style="display: block; font-size: 11px; color: var(--text-muted); margin-top: 4px;">* Ngày nhận phòng phải sau ngày hiện tại</small>
                </div>

                <div class="form-group">
                    <label class="form-label">Ngày Trả Phòng (Check-out)</label>
                    <input type="date" name="check_out" id="check_out_input" class="form-control" 
                           min="<?= htmlspecialchars($checkIn) ?>" 
                           value="<?= htmlspecialchars($checkOut) ?>" required>
                    <small style="display: block; font-size: 11px; color: var(--text-muted); margin-top: 4px;">* Ngày trả phòng phải từ ngày nhận phòng trở đi</small>
                </div>

                <!-- TÍNH TOÁN DỰ KIẾN -->
                <div style="background: var(--surface-dim); padding: 16px; border-radius: var(--radius-md); margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px;">
                        <span>Thời gian lưu trú:</span>
                        <strong id="nights_count"><?= $nights ?> đêm</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px;">
                        <span>Thuế GTGT &amp; Phí phục vụ:</span>
                        <span>Đã bao gồm</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; color: var(--primary); padding-top: 8px; border-top: 1px solid #CBD5E1;">
                        <span>Tổng chi phí:</span>
                        <span id="total_calculated" style="color: var(--secondary);"><?= Helper::formatVND($estimatedTotal) ?></span>
                    </div>
                </div>

                <?php if ($availableCount > 0): ?>
                    <button type="submit" class="btn btn-gold btn-block" style="padding: 14px;">
                        Tiến Hành Đặt Phòng
                    </button>
                <?php else: ?>
                    <button type="button" class="btn btn-outline btn-block" disabled style="opacity: 0.6; cursor: not-allowed;">
                        Đã Hết Phòng Trong Kỳ Này
                    </button>
                <?php endif; ?>
            </form>
        </aside>
    </div>
</div>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
