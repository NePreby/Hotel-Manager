// ==============================================================
// AURASTAY CLIENT JAVASCRIPT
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

    // 2. Tính toán số đêm và giá tự động khi người dùng thay đổi ngày nhận/trả phòng
    const checkInInput = document.getElementById('check_in_input');
    const checkOutInput = document.getElementById('check_out_input');
    const pricePerNightEl = document.getElementById('price_per_night');
    const nightsCountEl = document.getElementById('nights_count');
    const totalCalcEl = document.getElementById('total_calculated');

    function updateBookingSummary() {
        if (!checkInInput || !checkOutInput || !pricePerNightEl) return;
        const d1 = new Date(checkInInput.value);
        const d2 = new Date(checkOutInput.value);
        if (d2 > d1) {
            const diffTime = Math.abs(d2 - d1);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            const basePrice = parseFloat(pricePerNightEl.getAttribute('data-price') || 0);
            const total = diffDays * basePrice;

            if (nightsCountEl) nightsCountEl.textContent = `${diffDays} đêm`;
            if (totalCalcEl) totalCalcEl.textContent = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(total);
        }
    }

    if (checkInInput && checkOutInput) {
        checkInInput.addEventListener('change', updateBookingSummary);
        checkOutInput.addEventListener('change', updateBookingSummary);
    }
});
