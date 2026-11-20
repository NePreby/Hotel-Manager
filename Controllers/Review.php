<?php
// ==============================================================
// CONTROLLER: REVIEW (GỬI ĐÁNH GIÁ & NHẬN XÉT SAU LƯU TRÚ)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\Session;
use Core\Helper;
use Model\ReviewModel;

class Review extends Controller {
    private ReviewModel $reviewModel;

    public function __construct() {
        $this->reviewModel = $this->model('ReviewModel');
    }

    /**
     * Khách hàng gửi đánh giá sau khi hoàn thành lưu trú
     */
    public function submit(): void {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('profile');
        }

        $bookingId = (int)($_POST['booking_id'] ?? 0);
        $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
        $rating = (int)($_POST['rating'] ?? 5);
        $title = trim($_POST['title'] ?? '');
        $comment = trim($_POST['comment'] ?? '');

        if ($bookingId <= 0 || empty($comment)) {
            Session::setFlash('error', 'Vui lòng cung cấp nội dung nhận xét chi tiết.');
            $this->redirect('profile');
        }

        $user = Session::user();

        $this->reviewModel->createReview([
            'booking_id'   => $bookingId,
            'user_id'      => (int)$user['id'],
            'room_type_id' => $roomTypeId,
            'rating'       => max(1, min(5, $rating)),
            'title'        => $title,
            'comment'      => $comment
        ]);

        Session::setFlash('success', 'Cảm ơn quý khách đã gửi đánh giá trải nghiệm nghỉ dưỡng tại Hotel Manager! Quý khách được cộng +500 điểm tích lũy.');
        $this->redirect('profile');
    }
}
