<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';

$displayName = !empty($room['name']) ? $room['name'] : ($room['display_name'] ?? ('Phòng ' . $room['room_number']));
$isVip = ($room['room_type_id'] == 1 || strtoupper($room['room_type_name'] ?? '') === 'VIP');

$typeNameText = match($bookingType) {
    'hourly'    => '⏱️ Thuê Theo Giờ',
    'overnight' => '🌙 Thuê Qua Đêm',
    default     => '☀️ Thuê Cả Ngày'
};
?>

<div class="container" style="margin-top: 40px; margin-bottom: 80px;">
    <div style="margin-bottom: 32px;">
        <span class="section-subtitle">Bước 2: Xác Nhận &amp; Thanh Toán</span>
        <h1 class="section-title">Thông Tin Đặt Phòng</h1>
    </div>

    <form action="<?= $baseUrl ?>booking/store" method="POST" style="display: grid; grid-template-columns: 1fr 420px; gap: 48px; align-items: start;">
        <?= Helper::csrfField() ?>
        <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
        <input type="hidden" name="booking_type" value="<?= htmlspecialchars($bookingType) ?>">
        <input type="hidden" name="check_in" value="<?= htmlspecialchars($checkIn) ?>">
        <input type="hidden" name="check_out" value="<?= htmlspecialchars($checkOut) ?>">
        <input type="hidden" name="check_in_time" value="<?= htmlspecialchars($checkInTime) ?>">
        <input type="hidden" name="check_out_time" value="<?= htmlspecialchars($checkOutTime) ?>">
        <input type="hidden" name="rental_hours" value="<?= (int)($rentalHours ?? 0) ?>">

        <!-- CỘT TRÁI: FORM THÔNG TIN KHÁCH HÀNG & PHƯƠNG THỨC THANH TOÁN -->
        <div>
            <!-- KHỐI 1: THÔNG TIN KHÁCH HÀNG -->
            <div style="background: var(--surface); padding: 32px; border-radius: var(--radius-lg); border: 1px solid var(--border); margin-bottom: 32px; box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 20px; margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--border);">1. Thông Tin Khách Lưu Trú</h3>

                <div class="form-group">
                    <label class="form-label">Họ và Tên Khách Hàng <span style="color: var(--danger);">*</span></label>
                    <input type="text" name="customer_name" class="form-control" required
                           value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" placeholder="Ví dụ: Nguyễn Hoàng Nam">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Địa Chỉ Email <span style="color: var(--danger);">*</span></label>
                        <input type="email" name="customer_email" class="form-control" required
                               value="<?= htmlspecialchars($user['email'] ?? '') ?>" placeholder="email@domain.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số Điện Thoại <span style="color: var(--danger);">*</span></label>
                        <input type="tel" name="customer_phone" class="form-control" required
                               value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="0912 345 678">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Yêu Cầu Đặc Biệt (Tùy chọn)</label>
                    <textarea name="special_requests" class="form-control" rows="3" 
                              placeholder="Ví dụ: Yêu cầu chuẩn bị phòng chu đáo, thêm gối, giờ đến dự kiến..."></textarea>
                </div>
            </div>

            <!-- KHỐI 2: CHỌN PHƯƠNG THỨC THANH TOÁN -->
            <div style="background: var(--surface); padding: 32px; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 20px; margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--border);">2. Phương Thức Thanh Toán</h3>

                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <!-- OPTION 1: VNPAY -->
                    <div style="border: 2px solid var(--secondary); background: var(--secondary-light); border-radius: var(--radius-md); padding: 20px;">
                        <label style="display: flex; align-items: flex-start; gap: 16px; cursor: pointer; margin-bottom: 0;">
                            <input type="radio" name="payment_method" value="vnpay" checked style="margin-top: 4px;" id="pm_vnpay">
                            <div style="flex: 1;">
                                <strong style="display: block; font-size: 16px; color: var(--primary);">Thanh Toán Trực Tuyến Qua VNPay Sandbox (Khuyên dùng)</strong>
                                <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px; margin-bottom: 12px;">Hỗ trợ thẻ ATM nội địa, ứng dụng Mobile Banking quét mã VNPAY-QR, thẻ tín dụng Visa/MasterCard bảo mật tuyệt đối.</p>
                                
                                <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                                    <label style="font-size: 12px; font-weight: 600; color: var(--text-muted); margin: 0;">Hình thức cổng:</label>
                                    <select name="bank_code" class="form-control" style="max-width: 280px; padding: 6px 12px; font-size: 13px; height: auto;">
                                        <option value="">Cổng VNPay (Khách tự chọn QR / Thẻ / App)</option>
                                        <option value="NCB">Ngân hàng NCB (Thẻ Test Sandbox)</option>
                                        <option value="VNPAYQR">Quét mã VNPAY-QR</option>
                                        <option value="VNBANK">Thẻ ATM / Tài khoản ngân hàng</option>
                                        <option value="INTCARD">Thẻ quốc tế (Visa / MasterCard / JCB)</option>
                                    </select>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- OPTION 2: TIỀN MẶT -->
                    <label style="display: flex; align-items: flex-start; gap: 16px; padding: 20px; border: 1px solid var(--border); background: var(--surface); border-radius: var(--radius-md); cursor: pointer;">
                        <input type="radio" name="payment_method" value="cash" style="margin-top: 4px;">
                        <div>
                            <strong style="display: block; font-size: 16px; color: var(--primary);">Thanh Toán Tại Quầy Lễ Tân (Tiền mặt / Thẻ)</strong>
                            <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">Thanh toán toàn bộ chi phí khi quý khách đến nhận phòng tại khách sạn.</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- CỘT PHẢI: TÓM TẮT ĐƠN ĐẶT PHÒNG -->
        <aside style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 28px; box-shadow: var(--shadow-md);">
            <h3 style="font-size: 18px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border);">Tóm Tắt Đơn Đặt Phòng</h3>

            <div style="margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <span style="font-size: 12px; color: var(--text-muted); text-transform: uppercase;">Khách Sạn <?= htmlspecialchars($room['hotel_name']) ?></span>
                    <span style="background: <?= $isVip ? '#FEF3C7' : '#E2E8F0' ?>; color: <?= $isVip ? '#92400E' : '#1E293B' ?>; font-weight: 800; padding: 2px 8px; border-radius: 4px; font-size: 11px;">
                        <?= $isVip ? '★ VIP' : '✦ Standard' ?>
                    </span>
                </div>
                <h4 style="font-size: 20px; color: var(--primary); margin: 0 0 6px;"><?= htmlspecialchars($displayName) ?></h4>
                <p style="font-size: 13px; color: var(--gold); font-weight: 700; margin-bottom: 4px;">Số Phòng: <?= htmlspecialchars($room['room_number']) ?> &bull; Tầng <?= htmlspecialchars($room['floor']) ?></p>
                <p style="font-size: 12.5px; color: var(--text-muted);"><?= htmlspecialchars($room['effective_bed_type'] ?? '1 King Bed') ?> &bull; <?= htmlspecialchars($room['effective_size_m2'] ?? 35) ?> m²</p>
            </div>

            <div style="background: var(--surface-dim); padding: 16px; border-radius: var(--radius-md); margin-bottom: 24px; font-size: 13px; display: flex; flex-direction: column; gap: 10px;">
                <div style="display: flex; justify-content: space-between;">
                    <span>Hình thức thuê:</span>
                    <strong style="color: var(--primary);"><?= $typeNameText ?></strong>
                </div>

                <?php if ($bookingType === 'hourly'): ?>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Ngày thuê:</span>
                        <strong><?= Helper::formatDate($checkIn) ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Khung giờ:</span>
                        <strong><?= htmlspecialchars($checkInTime) ?> - <?= htmlspecialchars($checkOutTime) ?> (<?= $rentalHours ?> giờ)</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Đơn giá theo giờ:</span>
                        <span><?= Helper::formatVND($unitPrice) ?>/h</span>
                    </div>
                <?php elseif ($bookingType === 'overnight'): ?>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Ngày nhận phòng:</span>
                        <strong><?= Helper::formatDate($checkIn) ?> (từ 21:00)</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Ngày trả phòng:</span>
                        <strong><?= Helper::formatDate($checkOut) ?> (trước 11:00)</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Thời lượng:</span>
                        <strong>Trọn gói 1 đêm</strong>
                    </div>
                <?php else: ?>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Nhận phòng:</span>
                        <strong><?= Helper::formatDate($checkIn) ?> (14:00)</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Trả phòng:</span>
                        <strong><?= Helper::formatDate($checkOut) ?> (12:00)</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Thời gian lưu trú:</span>
                        <strong><?= $nights ?> ngày / đêm</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Đơn giá cả ngày:</span>
                        <span><?= Helper::formatVND($unitPrice) ?>/ngày</span>
                    </div>
                <?php endif; ?>

                <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; color: var(--primary); padding-top: 10px; border-top: 1px solid #CBD5E1;">
                    <span>Tổng thanh toán:</span>
                    <span style="color: var(--secondary); font-size: 18px;"><?= Helper::formatVND($totalAmount) ?></span>
                </div>
            </div>

            <button type="submit" class="btn btn-gold btn-block" style="padding: 16px; font-size: 15px; font-weight: 700;">
                Xác Nhận &amp; Tiếp Tục
            </button>
            <p style="font-size: 12px; color: var(--text-muted); text-align: center; margin-top: 12px;">Bằng cách xác nhận, quý khách đồng ý với Chính sách đặt phòng của Hotel Manager.</p>
        </aside>
    </form>
</div>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
