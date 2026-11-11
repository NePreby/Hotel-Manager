// ==============================================================
// AURASTAY ADMIN JAVASCRIPT
// ==============================================================

document.addEventListener('DOMContentLoaded', () => {
    // Xác nhận khi xóa hoặc thao tác quan trọng
    const confirmButtons = document.querySelectorAll('[data-confirm]');
    confirmButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const message = btn.getAttribute('data-confirm') || 'Bạn có chắc chắn muốn thực hiện thao tác này?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
});
