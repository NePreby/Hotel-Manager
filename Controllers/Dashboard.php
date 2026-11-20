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
    private BookingModel $bookingModel;
    private RoomModel $roomModel;
    private PaymentModel $paymentModel;

    public function __construct() {
        $this->requireStaffOrAdmin();
        $this->bookingModel = $this->model('BookingModel');
        $this->roomModel = $this->model('RoomModel');
        $this->paymentModel = $this->model('PaymentModel');
    }

    /**
     * Màn hình tổng quan KPI và hoạt động khách sạn
     */
    public function index(): void {
        $stats = $this->bookingModel->getDashboardStats();
        $recentBookings = array_slice($this->bookingModel->getAllForAdmin(), 0, 8);
        $recentPayments = $this->paymentModel->getRecentPayments(6);
        $rooms = $this->roomModel->getAllWithDetails();

        $this->view('DashboardView', [
            'pageTitle'      => 'Bảng điều khiển Quản trị | Hotel Manager PMS',
            'stats'          => $stats,
            'recentBookings' => $recentBookings,
            'recentPayments' => $recentPayments,
            'rooms'          => $rooms
        ]);
    }
}
