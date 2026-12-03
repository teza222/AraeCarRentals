<?php

ob_start();

error_reporting(E_ALL);
ini_set('display_errors', '1');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/VehicleController.php';
require_once __DIR__ . '/../app/Controllers/PublicVehicleController.php';
require_once __DIR__ . '/../app/Controllers/BookingController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/AdminBookingController.php';
require_once __DIR__ . '/../app/Controllers/PaymentController.php';
require_once __DIR__ . '/../app/Controllers/AdminDashboardController.php';
require_once __DIR__ . '/../app/Controllers/AboutController.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {

    case 'register':
        $controller = new AuthController();
        $controller->register();
        break;

    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'vehicles':
        $controller = new VehicleController();
        $controller->index();
        break;

    case 'vehicle-create':
        $controller = new VehicleController();
        $controller->create();
        break;
    case 'vehicle-delete':
        $controller = new VehicleController();
        $controller->delete();
        break;

    case 'browse-vehicles':
        $controller = new PublicVehicleController();
        $controller->index();
        break;

    case 'vehicle-details':
        $controller = new PublicVehicleController();
        $controller->details();
        break;

    case 'booking-create':
        $controller = new BookingController();
        $controller->create();
        break;

    case 'dashboard':
        $controller = new DashboardController();
        $controller->index();
        break;

    case 'my-bookings':
        $controller = new DashboardController();
        $controller->bookings();
        break;

    case 'booking-cancel':
        $controller = new DashboardController();
        $controller->cancelBooking();
        break;

    case 'admin-bookings':
        $controller = new AdminBookingController();
        $controller->index();
        break;

    case 'admin-booking-update':
        $controller = new AdminBookingController();
        $controller->updateStatus();
        break;

    case 'admin-payments':
        $controller = new PaymentController();
        $controller->index();
        break;

    case 'payment-create':
        $controller = new PaymentController();
        $controller->create();
        break;

    case 'payment-record':
        $controller = new PaymentController();
        $controller->record();
        break;

    case 'my-payments':
        $controller = new PaymentController();
        $controller->myPayments();
        break;

    case 'checkout':

        $controller = new PaymentController();
        $controller->checkout();
        break;

    case 'process-mock-payment':
        $controller = new PaymentController();
        $controller->processMockPayment();
        break;
    
    case 'admin-dashboard':
        $adminDashboardController = new AdminDashboardController();
        $adminDashboardController->index();
        break;

    case 'about':
        $aboutController = new AboutController();
        $aboutController->index();
        break;
    
    case 'home':
    default:
        $controller = new HomeController();
        $controller->index();
        break;
}