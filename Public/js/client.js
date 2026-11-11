// ==============================================================
// HOTEL MANAGER CLIENT JAVASCRIPT
// ==============================================================

document.addEventListener('DOMContentLoaded', () => {
    // 1. Chuyển đổi qua lại giữa Tab Đăng nhập và Đăng ký (nếu có trên cùng màn hình)
    const tabBtns = document.querySelectorAll('.auth-tab-btn');
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetTab = btn.getAttribute('data-tab');
            document.querySelectorAll('.auth-tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.auth-panel').forEach(p => p.style.display = 'none');

            btn.classList.add('active');
            const panel = document.getElementById(targetTab);
            if (panel) {
                panel.style.display = 'block';
            }
        });
    });

    // 2. RÀNG BUỘC THỜI GIAN ĐẶT PHÒNG:
    // - Ngày nhận phòng (check-in) phải > ngày hiện tại (tối thiểu từ ngày mai)
    // - Ngày trả phòng (check-out) phải >= ngày nhận phòng (check-in)
    function formatDateStr(date) {
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    const today = new Date();
    const tomorrow = new Date();
    tomorrow.setDate(today.getDate() + 1);

    const todayStr = formatDateStr(today);
    const tomorrowStr = formatDateStr(tomorrow);

    function setupDatePair(inInput, outInput, onUpdate) {
        if (!inInput || !outInput) return;

        // Ràng buộc min ngày nhận phòng > ngày hiện tại
        inInput.min = tomorrowStr;
        if (!inInput.value || inInput.value <= todayStr) {
            inInput.value = tomorrowStr;
        }

        // Ràng buộc min ngày trả phòng >= ngày nhận phòng
        outInput.min = inInput.value;
        if (!outInput.value || outInput.value < inInput.value) {
            outInput.value = inInput.value;
        }

        inInput.addEventListener('change', () => {
            if (inInput.value <= todayStr) {
                alert('Ngày nhận phòng phải sau ngày hiện tại (tối thiểu từ ngày mai).');
                inInput.value = tomorrowStr;
            }
            outInput.min = inInput.value;
            if (outInput.value < inInput.value) {
                outInput.value = inInput.value;
            }
            if (typeof onUpdate === 'function') onUpdate();
        });

        outInput.addEventListener('change', () => {
            if (outInput.value < inInput.value) {
                alert('Ngày trả phòng phải lớn hơn hoặc bằng ngày nhận phòng.');
                outInput.value = inInput.value;
            }
            if (typeof onUpdate === 'function') onUpdate();
        });
    }

    // Thiết lập cho thanh tìm kiếm ở Trang chủ
    setupDatePair(document.getElementById('home_check_in'), document.getElementById('home_check_out'));

    // Thiết lập cho trang Chi tiết phòng (Sticky Dock)
    const checkInInput = document.getElementById('check_in_input');
    const checkOutInput = document.getElementById('check_out_input');
    const pricePerNightEl = document.getElementById('price_per_night');
    const nightsCountEl = document.getElementById('nights_count');
    const totalCalcEl = document.getElementById('total_calculated');

    function updateBookingSummary() {
        if (!checkInInput || !checkOutInput || !pricePerNightEl) return;
        const d1 = new Date(checkInInput.value);
        const d2 = new Date(checkOutInput.value);

        let diffDays = 1;
        if (d2 > d1) {
            const diffTime = Math.abs(d2 - d1);
            diffDays = Math.max(1, Math.ceil(diffTime / (1000 * 60 * 60 * 24)));
        }

        const basePrice = parseFloat(pricePerNightEl.getAttribute('data-price') || 0);
        const total = diffDays * basePrice;

        if (nightsCountEl) nightsCountEl.textContent = `${diffDays} đêm`;
        if (totalCalcEl) totalCalcEl.textContent = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(total);

        // Kiểm tra phòng trống theo thời gian thực (AJAX)
        const roomTypeInput = document.querySelector('input[name="room_type_id"]');
        if (roomTypeInput && roomTypeInput.value) {
            const rootUrl = window.location.pathname.substring(0, window.location.pathname.indexOf('room/detail'));
            fetch(`${rootUrl}room/check?room_type_id=${roomTypeInput.value}&check_in=${checkInInput.value}&check_out=${checkOutInput.value}`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.status === 'success') {
                        const badge = document.querySelector('.badge-success, .badge-danger');
                        const submitBtn = document.querySelector('aside form button');
                        if (badge) {
                            if (data.available_count > 0) {
                                badge.className = 'badge badge-success';
                                badge.textContent = `Còn ${data.available_count} phòng trống`;
                                if (submitBtn) {
                                    submitBtn.disabled = false;
                                    submitBtn.type = 'submit';
                                    submitBtn.className = 'btn btn-gold btn-block';
                                    submitBtn.style.opacity = '1';
                                    submitBtn.style.cursor = 'pointer';
                                    submitBtn.textContent = 'Tiến Hành Đặt Phòng';
                                }
                            } else {
                                badge.className = 'badge badge-danger';
                                badge.textContent = 'Hết phòng';
                                if (submitBtn) {
                                    submitBtn.disabled = true;
                                    submitBtn.type = 'button';
                                    submitBtn.className = 'btn btn-outline btn-block';
                                    submitBtn.style.opacity = '0.6';
                                    submitBtn.style.cursor = 'not-allowed';
                                    submitBtn.textContent = 'Đã Hết Phòng Trong Kỳ Này';
                                }
                            }
                        }
                    }
                })
                .catch(() => {});
        }
    }

    if (checkInInput && checkOutInput) {
        setupDatePair(checkInInput, checkOutInput, updateBookingSummary);
        updateBookingSummary();
    }
});
