
<?php

require_once __DIR__ . '/../Models/Payment.php';
require_once __DIR__ . '/../Services/EmailService.php';
require_once __DIR__ . '/../Models/User.php';

class PaymentController
{
    private Payment $paymentModel;

    public function __construct()
    {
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

    private function requireAdmin()
    {
        $this->requireLogin();

        if (($_SESSION['user_role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Access denied. Administrators only.');
        }
    }

    /**
     * Customer payment history
     */
    public function myPayments()
    {
        $this->requireLogin();

        $pageTitle = 'My Payments';

        $payments = $this->paymentModel->getUserPayments(
            $_SESSION['user_id']
        );

        ob_start();

        require __DIR__ . '/../Views/pages/payments/my-payments.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    /**
     * Admin payment management page
     */
    public function index()
    {
        $this->requireAdmin();

        $pageTitle = 'Payment Management';

        $payments = $this->paymentModel->getAllPayments();

        $unpaidBookings = $this->paymentModel->getUnpaidApprovedBookings();

        ob_start();

        require __DIR__ . '/../Views/pages/admin/payments.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    /**
     * Save payment for a booking
     */
    public function record()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /?page=admin-payments');
            exit;
        }

        // CSRF protection
        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            header('Location: /?page=admin-payments&error=security');
            exit;
        }

        $bookingId = filter_input(
            INPUT_POST,
            'booking_id',
            FILTER_VALIDATE_INT
        );

        $amount = filter_input(
            INPUT_POST,
            'amount',
            FILTER_VALIDATE_FLOAT
        );

        $paymentMethod = trim($_POST['payment_method'] ?? '');
        $transactionReference = trim($_POST['transaction_reference'] ?? '');

        $allowedMethods = [
            'cash',
            'bank_transfer',
            'card',
            'other'
        ];

        if (
            !$bookingId ||
            !$amount ||
            $amount <= 0 ||
            !in_array($paymentMethod, $allowedMethods)
        ) {
            header('Location: /?page=admin-payments&error=invalid');
            exit;
        }

        $booking = $this->paymentModel->getBookingForPayment($bookingId);

        if (!$booking || $booking['status'] !== 'approved') {
            header('Location: /?page=admin-payments&error=booking');
            exit;
        }

        $totalPaid = $this->paymentModel->getTotalPaid($bookingId);

        $balance = (float)$booking['total_amount'] - $totalPaid;

        // Prevent payments exceeding the booking balance.
        if ($amount > $balance) {
            header('Location: /?page=admin-payments&error=excess');
            exit;
        }

        $data = [
            'booking_id' => $bookingId,
            'amount' => $amount,
            'payment_method' => $paymentMethod,
            'transaction_reference' => $transactionReference,
            'status' => 'paid'
        ];

        $success = $this->paymentModel->recordPayment($data);

        if ($success) {
            header('Location: /?page=admin-payments&success=1');
            $userModel = new User();
            $customer = $userModel->findById($booking['user_id']);

            if ($customer && !empty($customer['email'])) {
                $emailService = new EmailService();

                $emailService->sendPaymentConfirmation(
                    $customer['email'],
                    $customer['first_name'] . ' ' . $customer['last_name'],
                    (int)$bookingId,
                    (float)$amount,
                    $paymentMethod,
                    $transactionReference
                );
}
        } else {
            header('Location: /?page=admin-payments&error=record');
        }

        exit;
    }

    /**
     * Payment form for administrators
     */
    public function create()
    {
        $this->requireAdmin();

        $bookingId = filter_input(
            INPUT_GET,
            'booking_id',
            FILTER_VALIDATE_INT
        );

        if (!$bookingId) {
            header('Location: /?page=admin-bookings');
            exit;
        }

        $booking = $this->paymentModel->getBookingForPayment($bookingId);

        if (!$booking || $booking['status'] !== 'approved') {
            header('Location: /?page=admin-bookings&error=payment');
            exit;
        }

        $totalPaid = $this->paymentModel->getTotalPaid($bookingId);

        $balance = (float)$booking['total_amount'] - $totalPaid;

        if ($balance <= 0) {
            header('Location: /?page=admin-payments&error=paid');
            exit;
        }

        $pageTitle = 'Record Payment';

        ob_start();

        require __DIR__ . '/../Views/pages/admin/payment-form.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    public function checkout(): void
    {
        $this->requireLogin();

        $bookingId = filter_input(
            INPUT_GET,
            'booking_id',
            FILTER_VALIDATE_INT
        );

        if (!$bookingId) {
            header('Location: /?page=my-bookings&payment_error=invalid');
            exit;
        }

        $booking = $this->paymentModel->getBookingForPayment($bookingId);

        // Verify that this booking belongs to the logged-in customer.
        if (
            !$booking ||
            (int)$booking['user_id'] !== (int)$_SESSION['user_id'] ||
            $booking['status'] !== 'approved'
        ) {
            http_response_code(403);
            exit('This booking is not available for payment.');
        }

        $totalPaid = $this->paymentModel->getTotalPaid($bookingId);

        $balance = round(
            (float)$booking['total_amount'] - $totalPaid,
            2
        );

        if ($balance <= 0) {
            header('Location: /?page=my-bookings&payment_error=paid');
            exit;
        }

        $pageTitle = 'Secure Checkout';

        ob_start();

        require __DIR__ . '/../Views/pages/payments/checkout.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

     public function processMockPayment(): void
    {
        $this->requireLogin();

        // Only accept POST requests.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /?page=my-bookings');
            exit;
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            header('Location: /?page=my-bookings&payment_error=security');
            exit;
        }

        $bookingId = filter_input(
            INPUT_POST,
            'booking_id',
            FILTER_VALIDATE_INT
        );

        if (!$bookingId) {
            header('Location: /?page=my-bookings&payment_error=invalid');
            exit;
        }

        // Verify booking ownership and approval
        $booking = $this->paymentModel->getBookingForPayment($bookingId);

        if (
            !$booking ||
            (int)$booking['user_id'] !== (int)$_SESSION['user_id'] ||
            $booking['status'] !== 'approved'
        ) {
            http_response_code(403);
            exit('This booking is not available for payment.');
        }

        // Calculate the outstanding balance.
        $totalPaid = $this->paymentModel->getTotalPaid($bookingId);

        $balance = round(
            (float)$booking['total_amount'] - $totalPaid,
            2
        );

        if ($balance <= 0) {
            header('Location: /?page=my-bookings&payment_error=paid');
            exit;
        }

        // Generate a mock transaction
        $reference = 'MOCK-' . strtoupper(bin2hex(random_bytes(5)));

        // Record the mock payment.
        $success = $this->paymentModel->recordCustomerMockPayment(
            (int)$bookingId,
            (int)$_SESSION['user_id'],
            $balance,
            $reference
        );

        if (!$success) {
            header('Location: /?page=my-bookings&payment_error=processing');
            exit;
        }

        // Send payment confirmation email.
        if (!empty($booking['email'])) {

            try {

                $emailService = new EmailService();

                $emailService->sendPaymentConfirmation(
                    $booking['email'],
                    trim($booking['first_name'] . ' ' . $booking['last_name']),
                    (int)$bookingId,
                    $balance,
                    'card',
                    $reference
                );

            } catch (Throwable $e) {

                error_log(
                    'Payment confirmation email failed: ' .
                    $e->getMessage()
                );
            }
        }

        header('Location: /?page=my-payments&payment_success=1');
        exit;
    }
}
