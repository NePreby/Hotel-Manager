<?php
// ==============================================================
// CONTROLLER: ADMIN REVIEW (KIỂM DUYỆT ĐÁNH GIÁ CỦA KHÁCH HÀNG)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\Session;
use Model\ReviewModel;

class AdminReview extends Controller {
    private ReviewModel $reviewModel;

    public function __construct() {
        $this->requireStaffOrAdmin();
        $this->reviewModel = $this->model('ReviewModel');
    }

    /**
     * Danh sách toàn bộ đánh giá của khách hàng
     */
    public function index(): void {
        $reviews = $this->reviewModel->getAllForAdmin();

        $this->view('AdminReviewView', [
            'pageTitle' => 'Kiểm duyệt Đánh giá | Hotel Manager Admin',
            'reviews'   => $reviews
        ]);
    }

    /**
     * Duyệt hoặc ẩn đánh giá
     */
    public function toggle_status(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['review_id'] ?? 0);
            $status = $_POST['status'] ?? 'approved';

            if ($id > 0 && in_array($status, ['approved', 'hidden'])) {
                $this->reviewModel->updateStatus($id, $status);
                Session::setFlash('success', "Cập nhật trạng thái đánh giá thành công.");
            }
        }
        $this->redirect('adminReview');
    }
}
