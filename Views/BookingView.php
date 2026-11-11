<?php
use Core\Helper;
use Core\Config;
$baseUrl = Config::getBaseUrl();
require_once __DIR__ . '/Layout/ClientHeader.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 80px;">
    <div style="margin-bottom: 32px;">
        <span class="section-subtitle">Bước 2: Xác Nhận &amp; Thanh Toán</span>
        <h1 class="section-title">Thông Tin Đặt Phòng Thượng Lưu</h1>
    </div>

    <form action="<?= $baseUrl ?>booking/store" method="POST" class="checkout-main-layout">
        <?= Helper::csrfField() ?>
        <input type="hidden" name="room_type_id" value="<?= $room['id'] ?>">
        <input type="hidden" name="check_in" value="<?= htmlspecialchars($checkIn) ?>">
        <input type="hidden" name="check_out" value="<?= htmlspecialchars($checkOut) ?>">

        <!-- CỘT TRÁI: FORM THÔNG TIN KHÁCH HÀNG & PHƯƠNG THỨC THANH TOÁN -->
        <div>
            <!-- KHỐI 1: THÔNG TIN KHÁCH HÀNG -->
            <div style="background: var(--surface); padding: 32px; border-radius: var(--radius-lg); border: 1px solid var(--border); margin-bottom: 32px; box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 20px; margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--border); color: var(--primary);">
                    1. Thông Tin Khách Lưu Trú
                </h3>

                <div class="form-group">
                    <label class="form-label">Họ và Tên Khách Hàng <span style="color: var(--danger);">*</span></label>
                    <input type="text" name="customer_name" class="form-control" required
                           value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" placeholder="Ví dụ: Nguyễn Hoàng Nam">
                </div>

                <div class="form-grid-2">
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
                    <label class="form-label">Yêu Cầu Đặc Biệt Cho Quản Gia (Tùy chọn)</label>
                    <textarea name="special_requests" class="form-control" rows="3" 
                              placeholder="Ví dụ: Yêu cầu phòng tầng cao, phòng không hút thuốc, đón tiễn sân bay, giờ nhận phòng dự kiến..."></textarea>
                </div>
            </div>

            <!-- KHỐI 2: CHỌN PHƯƠNG THỨC THANH TOÁN -->
            <div style="background: var(--surface); padding: 32px; border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 20px; margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--border); color: var(--primary);">
                    2. Phương Thức Thanh Toán
                </h3>

                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <!-- OPTION 1: VNPAY -->
                    <label class="payment-option-card">
                        <input type="radio" name="payment_method" value="vnpay" checked style="margin-top: 4px; accent-color: var(--secondary);">
                        <div>
                            <strong style="display: block; font-size: 16px; color: var(--primary);">Thanh Toán Trực Tuyến Qua VNPay Sandbox (Khuyên dùng)</strong>
                            <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px; line-height: 1.5;">
                                Hỗ trợ quét mã VNPAY-QR trên mọi ứng dụng ngân hàng, thẻ ATM nội địa và thẻ thanh toán quốc tế Visa/MasterCard. Xác nhận tức thời.
                            </p>
                        </div>
                    </label>

                    <!-- OPTION 2: TIỀN MẶT -->
                    <label class="payment-option-card">
                        <input type="radio" name="payment_method" value="cash" style="margin-top: 4px; accent-color: var(--secondary);">
                        <div>
                            <strong style="display: block; font-size: 16px; color: var(--primary);">Thanh Toán Tại Quầy Lễ Tân (Tiền mặt / Thẻ POS)</strong>
                            <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px; line-height: 1.5;">
                                Thanh toán trực tiếp khi quý khách đến làm thủ tục nhận phòng (Check-in) tại sảnh chính khu nghỉ dưỡng.
                            </p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- CỘT PHẢI: TÓM TẮT ĐƠN ĐẶT PHÒNG -->
        <aside style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 28px; box-shadow: var(--shadow-md); position: sticky; top: 100px;">
            <h3 style="font-size: 18px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border); color: var(--primary);">
                Tóm Tắt Đơn Đặt Chỗ
            </h3>

            <div style="margin-bottom: 20px;">
                <span style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 700;"><?= htmlspecialchars($room['hotel_name']) ?></span>
                <h4 style="font-size: 20px; color: var(--primary); margin: 4px 0 8px;"><?= htmlspecialchars($room['name']) ?></h4>
                <p style="font-size: 13px; color: var(--text-muted);"><?= htmlspecialchars($room['bed_type']) ?> &bull; <?= htmlspecialchars($room['size_m2']) ?> m²</p>
            </div>

            <div style="background: var(--surface-dim); padding: 18px; border-radius: var(--radius-md); margin-bottom: 24px; font-size: 13px; display: flex; flex-direction: column; gap: 9px;">
                <div style="display: flex; justify-content: space-between;">
                    <span>Nhận phòng:</span>
                    <strong><?= Helper::formatDate($checkIn) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Trả phòng:</span>
                    <strong><?= Helper::formatDate($checkOut) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Thời gian lưu trú:</span>
                    <strong><?= $nights ?> đêm</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Đơn giá theo đêm:</span>
                    <span><?= Helper::formatVND($room['base_price']) ?></span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Thuế GTGT &amp; Phí quản gia:</span>
                    <span style="color: var(--success); font-weight: 600;">Đã bao gồm</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 17px; font-weight: 700; color: var(--primary); padding-top: 10px; border-top: 1px solid #CBD5E1;">
                    <span>Tổng thanh toán:</span>
                    <span style="color: var(--secondary); font-size: 19px;"><?= Helper::formatVND($totalAmount) ?></span>
                </div>
            </div>

            <button type="submit" class="btn btn-gold btn-block" style="padding: 16px; font-size: 15px;">
                Xác Nhận &amp; Tiếp Tục Thanh Toán
            </button>
            <p style="font-size: 12px; color: var(--text-muted); text-align: center; margin-top: 14px; line-height: 1.5;">
                Bằng cách nhấn xác nhận, quý khách đồng ý với Chính sách bảo mật và Quy chế lưu trú của AuraStay Hotels &amp; Resorts.
            </p>
        </aside>
    </form>
</div>

<?php require_once __DIR__ . '/Layout/ClientFooter.php'; ?>
