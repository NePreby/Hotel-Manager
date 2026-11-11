<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 80px;">
    <div style="margin-bottom: 32px;">
        <span class="section-subtitle">Bước 2: Xác Nhận &amp; Thanh Toán</span>
        <h1 class="section-title">Thông Tin Đặt Phòng</h1>
    </div>

    <form action="<?= $baseUrl ?>booking/store" method="POST" style="display: grid; grid-template-columns: 1fr 420px; gap: 48px; align-items: start;">
        <?= Helper::csrfField() ?>
        <input type="hidden" name="room_type_id" value="<?= $room['id'] ?>">
        <input type="hidden" name="check_in" value="<?= htmlspecialchars($checkIn) ?>">
        <input type="hidden" name="check_out" value="<?= htmlspecialchars($checkOut) ?>">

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
                              placeholder="Ví dụ: Yêu cầu phòng tầng cao, phòng không hút thuốc, giờ nhận phòng dự kiến..."></textarea>
                </div>
            </div>

            <!-- KHỐI 2: CHỌN PHƯƠNG THỨC THANH TOÁN -->
            <div style="background: var(--surface); padding: 32px; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 20px; margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--border);">2. Phương Thức Thanh Toán</h3>

                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <!-- OPTION 1: VNPAY -->
                    <label style="display: flex; align-items: flex-start; gap: 16px; padding: 20px; border: 2px solid var(--secondary); background: var(--secondary-light); border-radius: var(--radius-md); cursor: pointer;">
                        <input type="radio" name="payment_method" value="vnpay" checked style="margin-top: 4px;">
                        <div>
                            <strong style="display: block; font-size: 16px; color: var(--primary);">Thanh Toán Trực Tuyến Qua VNPay Sandbox (Khuyên dùng)</strong>
                            <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">Hỗ trợ thẻ ATM nội địa, ứng dụng Mobile Banking quét mã VNPAY-QR, thẻ tín dụng Visa/MasterCard bảo mật tuyệt đối.</p>
                        </div>
                    </label>

                    <!-- OPTION 2: TIỀN MẶT -->
                    <label style="display: flex; align-items: flex-start; gap: 16px; padding: 20px; border: 1px solid var(--border); background: var(--surface); border-radius: var(--radius-md); cursor: pointer;">
                        <input type="radio" name="payment_method" value="cash" style="margin-top: 4px;">
                        <div>
                            <strong style="display: block; font-size: 16px; color: var(--primary);">Thanh Toán Tại Quầy Lễ Tân (Tiền mặt / Thẻ)</strong>
                            <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">Thanh toán toàn bộ chi phí khi quý khách đến nhận phòng tại khu nghỉ dưỡng.</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- CỘT PHẢI: TÓM TẮT ĐƠN ĐẶT PHÒNG -->
        <aside style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 28px; box-shadow: var(--shadow-md);">
            <h3 style="font-size: 18px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border);">Tóm Tắt Đơn Hàng</h3>

            <div style="margin-bottom: 20px;">
                <span style="font-size: 12px; color: var(--text-muted); text-transform: uppercase;"><?= htmlspecialchars($room['hotel_name']) ?></span>
                <h4 style="font-size: 20px; color: var(--primary); margin: 4px 0 8px;"><?= htmlspecialchars($room['name']) ?></h4>
                <p style="font-size: 13px; color: var(--text-muted);"><?= htmlspecialchars($room['bed_type']) ?> &bull; <?= htmlspecialchars($room['size_m2']) ?> m²</p>
            </div>

            <div style="background: var(--surface-dim); padding: 16px; border-radius: var(--radius-md); margin-bottom: 24px; font-size: 13px; display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; justify-content: space-between;">
                    <span>Nhận phòng:</span>
                    <strong><?= Helper::formatDate($checkIn) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Trả phòng:</span>
                    <strong><?= Helper::formatDate($checkOut) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Số đêm:</span>
                    <strong><?= $nights ?> đêm</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Giá mỗi đêm:</span>
                    <span><?= Helper::formatVND($room['base_price']) ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; color: var(--primary); padding-top: 10px; border-top: 1px solid #CBD5E1;">
                    <span>Tổng thanh toán:</span>
                    <span style="color: var(--secondary);"><?= Helper::formatVND($totalAmount) ?></span>
                </div>
            </div>

            <button type="submit" class="btn btn-gold btn-block" style="padding: 16px; font-size: 15px;">
                Xác Nhận &amp; Tiếp Tục
            </button>
            <p style="font-size: 12px; color: var(--text-muted); text-align: center; margin-top: 12px;">Bằng cách xác nhận, quý khách đồng ý với Chính sách bảo mật và Quy định đặt phòng của Hotel Manager.</p>
        </aside>
    </form>
</div>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
