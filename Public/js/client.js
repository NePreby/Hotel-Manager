// ==============================================================
// HOTEL MANAGER CLIENT JAVASCRIPT - UI/UX 2.0
// ==============================================================

// 1. TOAST NOTIFICATION SYSTEM
window.showToast = function(type = 'info', title = '', message = '') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast-card toast-${type}`;

    let iconSymbol = 'ℹ';
    if (type === 'success') iconSymbol = '✓';
    else if (type === 'error') iconSymbol = '✕';

    toast.innerHTML = `
        <div class="toast-icon">${iconSymbol}</div>
        <div class="toast-body">
            ${title ? `<div class="toast-title">${title}</div>` : ''}
            <div class="toast-msg">${message}</div>
        </div>
        <button type="button" class="toast-close" title="Đóng">&times;</button>
        <div class="toast-progress">
            <div class="toast-progress-bar"></div>
        </div>
    `;

    container.appendChild(toast);

    // Kích hoạt animation trượt vào
    requestAnimationFrame(() => {
        toast.classList.add('show');
    });

    const closeBtn = toast.querySelector('.toast-close');
    let timer = setTimeout(dismissToast, 4000);

    function dismissToast() {
        toast.classList.remove('show');
        toast.classList.add('hide');
        setTimeout(() => {
            if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 350);
    }

    closeBtn.addEventListener('click', () => {
        clearTimeout(timer);
        dismissToast();
    });
};

// 2. FULLSCREEN LIGHTBOX CAROUSEL LOGIC
let currentLightboxIdx = 0;

window.openLightbox = function(index = 0) {
    if (!window.galleryData || !window.galleryData.length) return;
    const modal = document.getElementById('lightboxModal');
    if (!modal) return;

    currentLightboxIdx = index;
    updateLightboxUI();
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
};

window.closeLightbox = function() {
    const modal = document.getElementById('lightboxModal');
    if (modal) {
        modal.classList.remove('open');
        document.body.style.overflow = '';
    }
};

window.changeLightboxImage = function(direction) {
    if (!window.galleryData || !window.galleryData.length) return;
    currentLightboxIdx = (currentLightboxIdx + direction + window.galleryData.length) % window.galleryData.length;
    updateLightboxUI();
};

window.setLightboxIndex = function(index) {
    currentLightboxIdx = index;
    updateLightboxUI();
};

function updateLightboxUI() {
    const data = window.galleryData;
    if (!data || !data[currentLightboxIdx]) return;

    const activeItem = data[currentLightboxIdx];
    const imgEl = document.getElementById('lightboxActiveImg');
    const counterEl = document.getElementById('lightboxCounter');
    const captionEl = document.getElementById('lightboxCaption');
    const thumbs = document.querySelectorAll('.lightbox-thumb');

    if (imgEl) {
        imgEl.style.opacity = '0.3';
        imgEl.src = activeItem.url;
        imgEl.onload = () => { imgEl.style.opacity = '1'; };
    }
    if (counterEl) counterEl.textContent = `${currentLightboxIdx + 1} / ${data.length}`;
    if (captionEl) captionEl.textContent = activeItem.caption || '';

    thumbs.forEach((thumb, idx) => {
        if (idx === currentLightboxIdx) {
            thumb.classList.add('active');
            thumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        } else {
            thumb.classList.remove('active');
        }
    });
}

// Bắt sự kiện phím tắt điều hướng cho Lightbox (Esc, Mũi tên Trái / Phải)
document.addEventListener('keydown', (e) => {
    const modal = document.getElementById('lightboxModal');
    if (modal && modal.classList.contains('open')) {
        if (e.key === 'Escape') closeLightbox();
        else if (e.key === 'ArrowLeft') changeLightboxImage(-1);
        else if (e.key === 'ArrowRight') changeLightboxImage(1);
    }
});

// ==============================================================
// DOM READY HANDLERS
// ==============================================================
document.addEventListener('DOMContentLoaded', () => {
    // 3. Chuyển đổi qua lại giữa Tab Đăng nhập và Đăng ký (nếu có trên cùng màn hình)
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

    // 4. RÀNG BUỘC THỜI GIAN ĐẶT PHÒNG:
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
                window.showToast('error', 'Ngày không hợp lệ', 'Ngày nhận phòng phải sau ngày hiện tại (tối thiểu từ ngày mai).');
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
                window.showToast('error', 'Ngày không hợp lệ', 'Ngày trả phòng phải từ ngày nhận phòng trở đi.');
                outInput.value = inInput.value;
            }
            if (typeof onUpdate === 'function') onUpdate();
        });
    }

    // Thiết lập cho thanh tìm kiếm ở Trang chủ
    setupDatePair(document.getElementById('home_check_in'), document.getElementById('home_check_out'));

    // Thiết lập cho bộ lọc tìm kiếm tại trang Danh sách phòng (Sidebar Filter)
    setupDatePair(document.getElementById('filter_check_in'), document.getElementById('filter_check_out'));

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

    // 5. VIEW MODE SWITCHER CHO DANH SÁCH PHÒNG (LƯỚI HOẶC DANH SÁCH NGANG)
    const btnViewGrid = document.getElementById('btnViewGrid');
    const btnViewList = document.getElementById('btnViewList');
    const roomContainer = document.getElementById('roomContainer');

    if (btnViewGrid && btnViewList && roomContainer) {
        const savedMode = localStorage.getItem('hm_view_mode') || 'grid';
        applyViewMode(savedMode);

        btnViewGrid.addEventListener('click', () => {
            applyViewMode('grid');
            localStorage.setItem('hm_view_mode', 'grid');
        });

        btnViewList.addEventListener('click', () => {
            applyViewMode('list');
            localStorage.setItem('hm_view_mode', 'list');
        });

        function applyViewMode(mode) {
            const cards = roomContainer.querySelectorAll('.stay-card, .stay-card-horizontal');
            if (mode === 'list') {
                btnViewList.classList.add('active');
                btnViewGrid.classList.remove('active');
                roomContainer.classList.remove('room-grid');
                cards.forEach(card => {
                    card.className = 'stay-card-horizontal';
                });
            } else {
                btnViewGrid.classList.add('active');
                btnViewList.classList.remove('active');
                roomContainer.classList.add('room-grid');
                cards.forEach(card => {
                    card.className = 'stay-card';
                });
            }
        }
    }
});
