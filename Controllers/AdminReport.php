<?php
// ==============================================================
// CONTROLLER: ADMIN REPORT (BÁO CÁO THỐNG KÊ DOANH THU & TÀI CHÍNH)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\BookingModel;
use Model\PaymentModel;

class AdminReport extends Controller {
    private BookingModel $bookingModel;
    private PaymentModel $paymentModel;

    public function __construct() {
        $this->requireStaffOrAdmin();
        $this->bookingModel = $this->model('BookingModel');
        $this->paymentModel = $this->model('PaymentModel');
    }

    /**
     * Báo cáo tài chính, doanh thu theo thời gian và tỷ lệ sử dụng phòng
     */
    public function index(): void {
        $stats = $this->bookingModel->getDashboardStats();
        $monthlyRevenue = $this->paymentModel->getMonthlyRevenue();
        $recentPayments = $this->paymentModel->getRecentPayments(20);

        $this->view('AdminReportView', [
            'pageTitle'      => 'Báo cáo Doanh thu & Tỷ lệ Sử dụng Phòng | Hotel Manager Admin',
            'stats'          => $stats,
            'monthlyRevenue' => $monthlyRevenue,
            'recentPayments' => $recentPayments
        ]);
    }
}
