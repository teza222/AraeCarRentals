
<?php

require_once __DIR__ . '/../../core/database.php';

class Payment
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    /**
     * Get all payment records
     */
    public function getAllPayments()
    {
        $sql = "SELECT
                    p.*,
                    b.user_id,
                    b.vehicle_id,
                    b.total_amount AS booking_amount,
                    b.status AS booking_status,
                    u.first_name,
                    u.last_name,
                    u.email,
                    v.name AS vehicle_name
                FROM payments p
                JOIN bookings b ON p.booking_id = b.id
                JOIN users u ON b.user_id = u.id
                JOIN vehicles v ON b.vehicle_id = v.id
                ORDER BY p.payment_date DESC, p.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get payments belonging to a customer
     */
    public function getUserPayments($userId)
    {
        $sql = "SELECT
                    p.*,
                    b.user_id,
                    b.total_amount AS booking_amount,
                    v.name AS vehicle_name
                FROM payments p
                JOIN bookings b ON p.booking_id = b.id
                JOIN vehicles v ON b.vehicle_id = v.id
                WHERE b.user_id = :user_id
                ORDER BY p.payment_date DESC, p.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    /**
     * Find a booking for payment
     */
    public function getBookingForPayment($bookingId)
    {
        $sql = "SELECT
                    b.*,
                    u.first_name,
                    u.last_name,
                    u.email,
                    v.name AS vehicle_name
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                JOIN vehicles v ON b.vehicle_id = v.id
                WHERE b.id = :booking_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['booking_id' => $bookingId]);

        return $stmt->fetch();
    }

    /**
     * Get total successful payments for a booking
     */
    public function getTotalPaid($bookingId)
    {
        $sql = "SELECT COALESCE(SUM(amount), 0)
                FROM payments
                WHERE booking_id = :booking_id
                AND status = 'paid'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['booking_id' => $bookingId]);

        return (float)$stmt->fetchColumn();
    }

    /**
     * Record payment
     */
    public function recordPayment($data)
    {
        $sql = "INSERT INTO payments
                (
                    booking_id,
                    amount,
                    payment_method,
                    transaction_reference,
                    status,
                    payment_date
                )
                VALUES
                (
                    :booking_id,
                    :amount,
                    :payment_method,
                    :transaction_reference,
                    :status,
                    NOW()
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'booking_id' => $data['booking_id'],
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'],
            'transaction_reference' => $data['transaction_reference'],
            'status' => $data['status']
        ]);
    }

    /**
     * Get all payment information for one booking
     */
    public function getBookingPayments($bookingId)
    {
        $sql = "SELECT *
                FROM payments
                WHERE booking_id = :booking_id
                ORDER BY payment_date DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['booking_id' => $bookingId]);

        return $stmt->fetchAll();
    }


    public function getUnpaidApprovedBookings()
    {
        $sql = "SELECT
                    b.id,
                    b.user_id,
                    b.vehicle_id,
                    b.pickup_date,
                    b.return_date,
                    b.total_amount,
                    b.status,
                    u.first_name,
                    u.last_name,
                    v.name AS vehicle_name,
                    COALESCE(
                        (SELECT SUM(p.amount)
                        FROM payments p
                        WHERE p.booking_id = b.id
                        AND p.status = 'paid'),
                        0
                    ) AS total_paid
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                JOIN vehicles v ON b.vehicle_id = v.id
                WHERE b.status = 'approved'
                HAVING total_paid < b.total_amount
                ORDER BY b.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

        
    /**
     * Record a customer payment.
     */
    
    public function recordCustomerMockPayment($bookingId, $userId, $amount, $reference)
    {
        try {
            $this->db->beginTransaction();

            // Lock the booking to prevent duplicate payment submissions.
            $bookingStmt = $this->db->prepare(
                "SELECT id, user_id, total_amount, status
                FROM bookings
                WHERE id = :booking_id
                FOR UPDATE"
            );

            $bookingStmt->execute([
                'booking_id' => $bookingId
            ]);

            $booking = $bookingStmt->fetch();

            // Confirm booking ownership and approval.
            if (
                !$booking ||
                (int)$booking['user_id'] !== (int)$userId ||
                $booking['status'] !== 'approved'
            ) {
                $this->db->rollBack();
                return false;
            }

            // Calculate payments already made.
            $paidStmt = $this->db->prepare(
                "SELECT COALESCE(SUM(amount), 0)
                FROM payments
                WHERE booking_id = :booking_id
                AND status = 'paid'"
            );

            $paidStmt->execute([
                'booking_id' => $bookingId
            ]);

            $alreadyPaid = (float)$paidStmt->fetchColumn();

            $balance = round(
                (float)$booking['total_amount'] - $alreadyPaid,
                2
            );

            // Only accept the exact outstanding balance.
            if (
                $balance <= 0 ||
                abs($balance - (float)$amount) > 0.009
            ) {
                $this->db->rollBack();
                return false;
            }

            // Insert the mock payment.
            $insert = $this->db->prepare(
                "INSERT INTO payments
                    (booking_id, amount, payment_method,
                    transaction_reference, status, payment_date)
                VALUES
                    (:booking_id, :amount, 'card',
                    :reference, 'paid', NOW())"
            );

            $insert->execute([
                'booking_id' => $bookingId,
                'amount' => $balance,
                'reference' => $reference
            ]);

            // Update booking status to paid.
            $updateBooking = $this->db->prepare(
                "UPDATE bookings
                SET status = 'paid'
                WHERE id = :booking_id"
            );

            $updateBooking->execute([
                'booking_id' => $bookingId
            ]);

            // Commit both database changes together.
            $this->db->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            error_log(
                'Mock payment transaction failed: ' . $e->getMessage()
            );

            return false;
        }
    }


   
}
