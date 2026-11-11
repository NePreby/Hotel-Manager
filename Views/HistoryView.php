<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 80px;">
    <!-- THẺ TỔNG QUAN HỒ SƠ HỘI VIÊN -->
    <div style="background: var(--primary); color: #FFFFFF; border-radius: var(--radius-xl); padding: 40px; margin-bottom: 48px; box-shadow: var(--shadow-lg); display: grid; grid-template-columns: 1fr auto; gap: 32px; align-items: center;">
        <div style="display: flex; gap: 24px; align-items: center;">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--secondary); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700; font-family: var(--font-serif); border: 3px solid rgba(255,255,255,0.2);">
                <?= strtoupper(substr($user['full_name'] ?? 'U', 0, 1)) ?>
            </div>
            <div>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 6px;">
                    <h2 style="font-size: 28px; color: #FFFFFF; margin-bottom: 0;"><?= htmlspecialchars($user['full_name'] ?? 'Khách hàng') ?></h2>
                    <span class="badge badge-gold"><?= htmlspecialchars($user['membership_tier'] ?? 'Aura Classic') ?></span>
                </div>
                <p style="color: #94A3B8; font-size: 14px;">
                    Email: <?= htmlspecialchars($user['email'] ?? '') ?> &bull; SĐT: <?= htmlspecialchars($user['phone'] ?? 'Chưa cập nhật') ?>
                </p>
                <div style="margin-top: 12px; display: flex; gap: 24px; font-size: 13px;">
                    <span>Điểm tích lũy: <strong style="color: var(--secondary); font-size: 16px;"><?= number_format($user['points'] ?? 0) ?> pts</strong></span>
                    <span>Thành viên từ: <strong><?= Helper::formatDate($user['created_at'] ?? date('Y-m-d')) ?></strong></span>
                </div>
            </div>
        </div>

        <div>
            <!-- Form cập nhật hồ sơ nhanh -->
            <button type="button" class="btn btn-outline" style="border-color: rgba(255,255,255,0.2); color: #FFFFFF;" onclick="document.getElementById('edit-profile-box').style.display = (document.getElementById('edit-profile-box').style.display === 'none' ? 'block' : 'none')">
                Chỉnh Sửa Hồ Sơ
            </button>
        </div>
    </div>

    <!-- KHUNG CHỈNH SỬA HỒ SƠ ẨN / HIỆN -->
    <div id="edit-profile-box" style="display: none; background: var(--surface); padding: 24px; border-radius: var(--radius-lg); border: 1px solid var(--border); margin-bottom: 32px;">
        <h3 style="font-size: 18px; margin-bottom: 16px;">Cập Nhật Thông Tin Cá Nhân</h3>
        <form action="<?= $baseUrl ?>profile/update" method="POST" style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 16px; align-items: flex-end;">
            <?= Helper::csrfField() ?>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Họ và Tên</label>
                <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Số Điện Thoại</label>
                <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary" style="height: 44px;">Lưu Thay Đổi</button>
        </form>
    </div>

    <!-- DANH SÁCH LỊCH SỬ ĐẶT PHÒNG -->
    <div style="margin-bottom: 32px;">
        <span class="section-subtitle">Hành Trình Nghỉ Dưỡng</span>
        <h2 class="section-title">Lịch Sử Các Chuyến Đi (<?= count($bookings) ?>)</h2>
    </div>

    <?php if (empty($bookings)): ?>
        <div style="background: var(--surface); padding: 64px; text-align: center; border-radius: var(--radius-lg); border: 1px solid var(--border);">
            <h3 style="font-size: 22px; margin-bottom: 12px;">Quý khách chưa có chuyến đi nào</h3>
            <p style="color: var(--text-muted); margin-bottom: 24px;">Hãy cùng khám phá bộ sưu tập khu nghỉ dưỡng và biệt thự sang trọng của chúng tôi.</p>
            <a href="<?= $baseUrl ?>room" class="btn btn-gold">Khám Phá Phòng Ngay</a>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <?php foreach ($bookings as $b): ?>
                <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 28px; box-shadow: var(--shadow-sm); display: grid; grid-template-columns: 1fr auto; gap: 24px; align-items: center;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                            <span style="font-weight: 700; color: var(--primary); font-size: 16px;">Mã Đơn: #<?= htmlspecialchars($b['booking_code']) ?></span>
                            
                            <?php if ($b['booking_status'] === 'confirmed'): ?>
                                <span class="badge badge-success">Đã Xác Nhận</span>
                            <?php elseif ($b['booking_status'] === 'checked_in'): ?>
                                <span class="badge badge-gold">Đang Lưu Trú</span>
                            <?php elseif ($b['booking_status'] === 'checked_out'): ?>
                                <span class="badge badge-slate">Đã Hoàn Thành</span>
                            <?php elseif ($b['booking_status'] === 'cancelled'): ?>
                                <span class="badge badge-danger">Đã Hủy</span>
                            <?php else: ?>
                                <span class="badge badge-gold">Chờ Xử Lý</span>
                            <?php endif; ?>

                            <?php if ($b['payment_status'] === 'paid'): ?>
                                <span class="badge badge-success">Đã Thanh Toán</span>
                            <?php else: ?>
                                <span class="badge badge-slate">Chưa Thanh Toán</span>
                            <?php endif; ?>
                        </div>

                        <h3 style="font-size: 22px; color: var(--primary); margin-bottom: 4px;">
                            <?= htmlspecialchars($b['room_type_name'] ?? 'Phòng Khách Sạn') ?>
                        </h3>
                        <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 12px;">
                            <?= htmlspecialchars($b['hotel_name'] ?? 'Khu nghỉ dưỡng Hotel Manager') ?>
                            <?php if (!empty($b['room_number'])): ?>
                                &bull; <strong>Số phòng: <?= htmlspecialchars($b['room_number']) ?></strong>
                            <?php endif; ?>
                        </p>

                        <div style="display: flex; gap: 24px; font-size: 14px;">
                            <span>Lịch trình: <strong><?= Helper::formatDate($b['check_in']) ?> &rarr; <?= Helper::formatDate($b['check_out']) ?></strong> (<?= $b['nights'] ?> đêm)</span>
                            <span>Tổng chi phí: <strong style="color: var(--secondary); font-size: 16px;"><?= Helper::formatVND($b['total_amount']) ?></strong></span>
                        </div>
                    </div>

                    <!-- NÚT HÀNH ĐỘNG -->
                    <div style="display: flex; flex-direction: column; gap: 8px; min-width: 180px;">
                        <!-- Nút hủy phòng (chỉ khi đơn chưa hoàn thành hoặc chưa hủy) -->
                        <?php if (in_array($b['booking_status'], ['pending', 'confirmed'])): ?>
                            <a href="<?= $baseUrl ?>profile/cancel/<?= $b['id'] ?>" class="btn btn-outline btn-sm" 
                               onclick="return confirm('Quý khách có chắc chắn muốn hủy đơn đặt phòng này không?');"
                               style="color: var(--danger); border-color: #FECACA;">
                                Hủy Đặt Phòng
                            </a>
                        <?php endif; ?>

                        <!-- Nút đánh giá sau lưu trú (khi đã check-out hoặc đã hoàn thành) -->
                        <?php if ($b['booking_status'] === 'checked_out' && empty($b['review_id'])): ?>
                            <button type="button" class="btn btn-gold btn-sm" 
                                    onclick="openReviewModal(<?= $b['id'] ?>, <?= $b['room_type_id'] ?>, '<?= htmlspecialchars($b['room_type_name']) ?>')">
                                Đánh Giá Kỳ Nghỉ
                            </button>
                        <?php elseif (!empty($b['review_id'])): ?>
                            <span style="font-size: 12px; color: var(--success); text-align: center;">✓ Đã gửi đánh giá</span>
                        <?php endif; ?>

                        <!-- Nếu chưa thanh toán VNPay thì có nút thanh toán ngay -->
                        <?php if ($b['payment_status'] === 'unpaid' && $b['booking_status'] !== 'cancelled'): ?>
                            <a href="<?= $baseUrl ?>payment/create/<?= $b['booking_code'] ?>" class="btn btn-primary btn-sm">
                                Thanh Toán VNPay
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- MODAL ĐÁNH GIÁ CHẤT LƯỢNG KỲ NGHỈ -->
<div id="review-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15,23,42,0.6); z-index: 999; backdrop-filter: blur(8px); align-items: center; justify-content: center;">
    <div style="background: var(--surface); padding: 36px; border-radius: var(--radius-lg); width: 100%; max-width: 520px; box-shadow: var(--shadow-lg);">
        <h3 style="font-size: 22px; margin-bottom: 8px;" id="modal-room-name">Đánh Giá Trải Nghiệm</h3>
        <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 24px;">Ý kiến đóng góp quý báu của quý khách giúp chúng tôi nâng tầm chất lượng dịch vụ.</p>

        <form action="<?= $baseUrl ?>review/submit" method="POST">
            <?= Helper::csrfField() ?>
            <input type="hidden" name="booking_id" id="modal-booking-id" value="">
            <input type="hidden" name="room_type_id" id="modal-room-type-id" value="">

            <div class="form-group">
                <label class="form-label">Xếp Hạng (Số Sao)</label>
                <select name="rating" class="form-control">
                    <option value="5">★★★★★ - Tuyệt hảo (5 sao)</option>
                    <option value="4">★★★★☆ - Rất tốt (4 sao)</option>
                    <option value="3">★★★☆☆ - Hài lòng (3 sao)</option>
                    <option value="2">★★☆☆☆ - Cần cải thiện (2 sao)</option>
                    <option value="1">★☆☆☆☆ - Không hài lòng (1 sao)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Tiêu Đề Đánh Giá</label>
                <input type="text" name="title" class="form-control" placeholder="Ví dụ: Kỳ nghỉ tuyệt vời, dịch vụ quản gia chu đáo">
            </div>

            <div class="form-group">
                <label class="form-label">Cảm Nhận Chi Tiết</label>
                <textarea name="comment" class="form-control" rows="4" required placeholder="Chia sẻ cảm nhận của quý khách về không gian phòng, ẩm thực và phong cách phục vụ..."></textarea>
            </div>

            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px;">
                <button type="button" class="btn btn-outline btn-sm" onclick="closeReviewModal()">Đóng</button>
                <button type="submit" class="btn btn-gold btn-sm">Gửi Đánh Giá (+500 Điểm)</button>
            </div>
        </form>
    </div>
</div>

<script>
function openReviewModal(bookingId, roomTypeId, roomName) {
    document.getElementById('modal-booking-id').value = bookingId;
    document.getElementById('modal-room-type-id').value = roomTypeId;
    document.getElementById('modal-room-name').textContent = 'Đánh Giá: ' + roomName;
    document.getElementById('review-modal').style.display = 'flex';
}

function closeReviewModal() {
    document.getElementById('review-modal').style.display = 'none';
}
</script>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
