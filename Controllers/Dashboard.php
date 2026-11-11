<?php
// ==============================================================
// CONTROLLER: DASHBOARD (TỔNG QUAN BẢNG ĐIỀU KHIỂN QUẢN TRỊ ADMIN)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\BookingModel;
use Model\RoomModel;
use Model\PaymentModel;

class Dashboard extends Controller {
    public function __construct() {
        $this->requireStaffOrAdmin();
    }

    /**
     * Màn hình tổng quan KPI và hoạt động khách sạn
     */
    public function index(): void {
        $bookingModel = new BookingModel();
        $roomModel = new RoomModel();
        $paymentModel = new PaymentModel();

        $stats = $bookingModel->getDashboardStats();
        $recentBookings = array_slice($bookingModel->getAllForAdmin(), 0, 8);
        $recentPayments = $paymentModel->getRecentPayments(6);
        $rooms = $roomModel->getAllWithDetails();

        $this->view('DashboardView', [
            'pageTitle'      => 'Bảng điều khiển Quản trị | AuraStay Management',
            'stats'          => $stats,
            'recentBookings' => $recentBookings,
            'recentPayments' => $recentPayments,
            'rooms'          => $rooms
        ]);
    }
}
