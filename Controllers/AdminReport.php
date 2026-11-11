<?php
// ==============================================================
// CONTROLLER: ADMIN REPORT (BÁO CÁO THỐNG KÊ DOANH THU & TÀI CHÍNH)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\BookingModel;
use Model\PaymentModel;

class AdminReport extends Controller {
    public function __construct() {
        $this->requireStaffOrAdmin();
    }

    /**
     * Báo cáo tài chính, doanh thu theo thời gian và tỷ lệ sử dụng phòng
     */
    public function index(): void {
        $bookingModel = new BookingModel();
        $paymentModel = new PaymentModel();

        $stats = $bookingModel->getDashboardStats();
        $monthlyRevenue = $paymentModel->getMonthlyRevenue();
        $recentPayments = $paymentModel->getRecentPayments(20);

        $this->view('AdminReportView', [
            'pageTitle'      => 'Báo cáo Doanh thu & Tỷ lệ Sử dụng Phòng | Hotel Manager Admin',
            'stats'          => $stats,
            'monthlyRevenue' => $monthlyRevenue,
            'recentPayments' => $recentPayments
        ]);
    }
}
