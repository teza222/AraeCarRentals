<?php

require_once __DIR__ . '/../Models/Booking.php';
require_once __DIR__ . '/../Services/EmailService.php';
require_once __DIR__ . '/../Models/User.php';

class AdminBookingController
{
    private Booking $bookingModel;

    public function __construct()
    {
        $this->bookingModel = new Booking();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    private function requireAdmin()
    {
        if (
            !isset($_SESSION['user_id']) ||
            ($_SESSION['user_role'] ?? '') !== 'admin'
        ) {
            http_response_code(403);

            die('Access denied. Administrators only.');
        }
    }

    public function index()
    {
        $this->requireAdmin();

        $pageTitle = 'Booking Management';

        $status = $_GET['status'] ?? '';

        $validStatuses = [
            '',
            'pending',
            'approved',
            'rejected',
            'cancelled',
            'completed'
        ];

        if (!in_array($status, $validStatuses)) {
            $status = '';
        }

        $bookings = $this->bookingModel->getAllBookings($status);

        $stats = $this->bookingModel->getAdminBookingStats();

        ob_start();

        require __DIR__ . '/../Views/pages/admin/bookings.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    public function updateStatus()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /?page=admin-bookings');
            exit;
        }

        // Validate CSRF token
        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            header('Location: /?page=admin-bookings&error=security');
            exit;
        }

        $bookingId = filter_input(
            INPUT_POST,
            'booking_id',
            FILTER_VALIDATE_INT
        );

        $newStatus = $_POST['new_status'] ?? '';
        $currentStatus = $_POST['current_status'] ?? '';

        $allowedTransitions = [
            'pending' => ['approved', 'rejected'],
            'approved' => ['paid', 'cancelled'],
            'paid' => ['completed']
        ];

        if (
            !$bookingId ||
            !isset($allowedTransitions[$currentStatus]) ||
            !in_array($newStatus, $allowedTransitions[$currentStatus])
        ) {
            header('Location: /?page=admin-bookings&error=invalid');
            exit;
        }

        $success = $this->bookingModel->updateBookingStatus(
            $bookingId,
            $newStatus,
            $currentStatus
        );

        if ($success) {
            header('Location: /?page=admin-bookings&updated=1');
            $userModel = new User();
            $bookings = $this->bookingModel->getAllBookings('');

            foreach ($bookings as $booking) {
                if ((int)$booking['id'] === (int)$bookingId) {
                    $customer = $userModel->findById($booking['user_id']);

                    if ($customer && !empty($customer['email'])) {
                        $emailService = new EmailService();

                        $emailService->sendBookingStatus(
                            $customer['email'],
                            $customer['first_name'] . ' ' . $customer['last_name'],
                            $bookingId,
                            $newStatus
                        );
                    }

                    break;
                }
            }
        } else {
            header('Location: /?page=admin-bookings&error=update');
        }

        exit;
    }
}