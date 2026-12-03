<?php

require_once __DIR__ . '/../Models/Booking.php';
require_once __DIR__ . '/../Models/Payment.php';

class DashboardController
{
    private Booking $bookingModel;
    private Payment $paymentModel;

    public function __construct()
    {
         $this->bookingModel = new Booking();
         $this->paymentModel = new Payment();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    private function requireLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /?page=login');
            exit;
        }
    }

    public function index()
    {
        $this->requireLogin();

        $pageTitle = 'My Dashboard';

        $userId = $_SESSION['user_id'];

        $stats = $this->bookingModel->getBookingStats($userId);
        $bookings = $this->bookingModel->getUserBookings($userId);

        // Calculate the amount paid and outstanding balance.
        foreach ($bookings as &$booking) {

            $booking['total_paid'] =
                $this->paymentModel->getTotalPaid($booking['id']);

            $booking['balance'] = max(
                0,
                round(
                    (float)$booking['total_amount'] -
                    (float)$booking['total_paid'],
                    2
                )
            );
        }

        unset($booking);

        // Only display the five most recent bookings on the dashboard.
        $recentBookings = array_slice($bookings, 0, 5);

        ob_start();

        require __DIR__ . '/../Views/pages/dashboard.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    public function bookings()
    {
        $this->requireLogin();

        $pageTitle = 'My Bookings';

        $userId = $_SESSION['user_id'];

        $bookings = $this->bookingModel->getUserBookings($userId);

        ob_start();

        require __DIR__ . '/../Views/pages/bookings/index.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

   public function cancelBooking()
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /?page=my-bookings');
            exit;
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            header('Location: /?page=my-bookings&error=security');
            exit;
        }

        $bookingId = filter_input(
            INPUT_POST,
            'booking_id',
            FILTER_VALIDATE_INT
        );

        if (!$bookingId) {
            header('Location: /?page=my-bookings&error=invalid');
            exit;
        }

        $success = $this->bookingModel->cancelBooking(
            $bookingId,
            $_SESSION['user_id']
        );

        if ($success) {
            header('Location: /?page=my-bookings&cancelled=1');
        } else {
            header('Location: /?page=my-bookings&error=cancel');
        }

        exit;
    }
}  