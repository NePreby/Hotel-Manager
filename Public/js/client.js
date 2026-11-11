// ==============================================================
// AURASTAY CLIENT JAVASCRIPT - LUXURY INTERACTION & UX ENGINE
// ==============================================================

document.addEventListener('DOMContentLoaded', () => {
    // 1. CHUYỂN ĐỔI TAB ĐĂNG NHẬP / ĐĂNG KÝ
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

    // 2. MOBILE MENU DRAWER
    const mobileMenuOpenBtn = document.getElementById('mobile_menu_open');
    const mobileMenuCloseBtn = document.getElementById('mobile_menu_close');
    const mobileDrawer = document.getElementById('mobile_drawer');
    const drawerBackdrop = document.getElementById('drawer_backdrop');

    function openDrawer() {
        if (mobileDrawer) mobileDrawer.classList.add('active');
        if (drawerBackdrop) drawerBackdrop.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {
        if (mobileDrawer) mobileDrawer.classList.remove('active');
        if (drawerBackdrop) drawerBackdrop.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (mobileMenuOpenBtn) mobileMenuOpenBtn.addEventListener('click', openDrawer);
    if (mobileMenuCloseBtn) mobileMenuCloseBtn.addEventListener('click', closeDrawer);
    if (drawerBackdrop) drawerBackdrop.addEventListener('click', closeDrawer);

    // 3. TABS LỌC KHÁCH SẠN THEO VÙNG MIỀN (TRANG CHỦ)
    const regionTabBtns = document.querySelectorAll('.region-tab-btn');
    const hotelCards = document.querySelectorAll('.hotel-item');

    regionTabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            regionTabBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');
            hotelCards.forEach(card => {
                const cardRegion = card.getAttribute('data-region');
                if (filter === 'all' || cardRegion === filter) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // 4. TƯƠNG TÁC GALLERY ẢNH & LIGHTBOX (TRANG CHI TIẾT PHÒNG)
    const mainGalleryImg = document.getElementById('main_gallery_img');
    const mainGalleryWrapper = document.getElementById('main_gallery_wrapper');
    const galleryThumbs = document.querySelectorAll('.detail-gallery-thumb');
    const lightboxModal = document.getElementById('lightbox_modal');
    const lightboxImg = document.getElementById('lightbox_img');
    const lightboxClose = document.getElementById('lightbox_close');

    galleryThumbs.forEach(thumb => {
        thumb.addEventListener('click', () => {
            const thumbImg = thumb.querySelector('img');
            if (thumbImg && mainGalleryImg) {
                const currentMainSrc = mainGalleryImg.src;
                mainGalleryImg.src = thumbImg.src;
                thumbImg.src = currentMainSrc;
            }
        });
    });

    if (mainGalleryWrapper && lightboxModal && lightboxImg) {
        mainGalleryWrapper.addEventListener('click', () => {
            lightboxImg.src = mainGalleryImg.src;
            lightboxModal.classList.add('open');
            document.body.style.overflow = 'hidden';
        });

        if (lightboxClose) {
            lightboxClose.addEventListener('click', () => {
                lightboxModal.classList.remove('open');
                document.body.style.overflow = '';
            });
        }

        lightboxModal.addEventListener('click', (e) => {
            if (e.target === lightboxModal) {
                lightboxModal.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    }

    // 5. TÍNH TOÁN GIÁ & KIỂM TRA PHÒNG TRỐNG THỜI GIAN THỰC (AJAX REAL-TIME)
    const checkInInput = document.getElementById('check_in_input');
    const checkOutInput = document.getElementById('check_out_input');
    const pricePerNightEl = document.getElementById('price_per_night');
    const nightsCountEl = document.getElementById('nights_count');
    const totalCalcEl = document.getElementById('total_calculated');
    const availabilityBadge = document.getElementById('availability_badge');
    const submitBookingBtn = document.getElementById('submit_booking_btn');
    const roomTypeIdInput = document.getElementById('room_type_id');

    async function checkAvailability(roomTypeId, checkIn, checkOut) {
        if (!roomTypeId || !checkIn || !checkOut || !availabilityBadge) return;
        try {
            availabilityBadge.innerHTML = '<span class="badge badge-slate">Đang kiểm tra tình trạng...</span>';
            const response = await fetch(`room/check?room_type_id=${encodeURIComponent(roomTypeId)}&check_in=${encodeURIComponent(checkIn)}&check_out=${encodeURIComponent(checkOut)}`);
            if (!response.ok) return;
            const data = await response.json();
            if (data.status === 'success') {
                if (data.available_count > 0) {
                    availabilityBadge.innerHTML = `<span class="badge badge-success">Còn ${data.available_count} phòng trống</span>`;
                    if (submitBookingBtn) {
                        submitBookingBtn.disabled = false;
                        submitBookingBtn.style.opacity = '1';
                        submitBookingBtn.style.cursor = 'pointer';
                        submitBookingBtn.textContent = 'Tiến Hành Đặt Phòng';
                    }
                } else {
                    availabilityBadge.innerHTML = `<span class="badge badge-danger">Hết phòng kỳ này</span>`;
                    if (submitBookingBtn) {
                        submitBookingBtn.disabled = true;
                        submitBookingBtn.style.opacity = '0.6';
                        submitBookingBtn.style.cursor = 'not-allowed';
                        submitBookingBtn.textContent = 'Đã Hết Phòng Trong Kỳ Này';
                    }
                }
            }
        } catch (err) {
            console.error('Availability check failed', err);
        }
    }

    function updateBookingSummary() {
        if (!checkInInput || !checkOutInput) return;

        // Tự động đẩy min check-out sau check-in ít nhất 1 ngày
        if (checkInInput.value) {
            const nextDay = new Date(checkInInput.value);
            nextDay.setDate(nextDay.getDate() + 1);
            const nextDayStr = nextDay.toISOString().split('T')[0];
            checkOutInput.min = nextDayStr;
            if (checkOutInput.value && checkOutInput.value <= checkInInput.value) {
                checkOutInput.value = nextDayStr;
            }
        }

        const d1 = new Date(checkInInput.value);
        const d2 = new Date(checkOutInput.value);

        if (d2 > d1 && pricePerNightEl) {
            const diffTime = Math.abs(d2 - d1);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            const basePrice = parseFloat(pricePerNightEl.getAttribute('data-price') || 0);
            const total = diffDays * basePrice;

            if (nightsCountEl) nightsCountEl.textContent = `${diffDays} đêm`;
            if (totalCalcEl) totalCalcEl.textContent = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(total);

            // Kiểm tra tình trạng phòng thực tế từ cơ sở dữ liệu
            if (roomTypeIdInput && roomTypeIdInput.value) {
                checkAvailability(roomTypeIdInput.value, checkInInput.value, checkOutInput.value);
            }
        }
    }

    if (checkInInput && checkOutInput) {
        checkInInput.addEventListener('change', updateBookingSummary);
        checkOutInput.addEventListener('change', updateBookingSummary);
    }
});
