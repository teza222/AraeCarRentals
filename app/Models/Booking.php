
<?php

require_once __DIR__ . '/../../core/database.php';

class Booking
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    /**
     * Check whether a vehicle is available
     * during the requested rental period.
     */
    public function isVehicleAvailable($vehicleId, $pickupDate, $returnDate)
    {
        $sql = "SELECT COUNT(*) FROM bookings
                WHERE vehicle_id = :vehicle_id
                AND status IN ('pending', 'approved')
                AND pickup_date < :return_date
                AND return_date > :pickup_date";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'vehicle_id' => $vehicleId,
            'pickup_date' => $pickupDate,
            'return_date' => $returnDate
        ]);

        return (int)$stmt->fetchColumn() === 0;
    }


    /**
     * Create a new booking.
     */
    public function create($data)
    {
        $sql = "INSERT INTO bookings (
                    user_id,
                    vehicle_id,
                    pickup_date,
                    return_date,
                    pickup_location,
                    dropoff_location,
                    requires_driver,
                    home_delivery,
                    roadside_assistance,
                    total_amount,
                    status
                ) VALUES (
                    :user_id,
                    :vehicle_id,
                    :pickup_date,
                    :return_date,
                    :pickup_location,
                    :dropoff_location,
                    :requires_driver,
                    :home_delivery,
                    :roadside_assistance,
                    :total_amount,
                    :status
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }


    /**
     * Get bookings belonging to a customer.
     */
    public function getUserBookings($userId)
    {
        $sql = "SELECT
                    b.*,
                    v.name AS vehicle_name,
                    v.brand,
                    v.model,
                    v.year,
                    v.image,
                    v.vehicle_type,
                    v.registration_number
                FROM bookings b
                JOIN vehicles v ON b.vehicle_id = v.id
                WHERE b.user_id = :user_id
                ORDER BY b.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }


    /**
     * Get one booking belonging to a customer.
     */
    public function getUserBookingById($bookingId, $userId)
    {
        $sql = "SELECT b.*, v.name AS vehicle_name,
                       v.brand, v.model, v.image
                FROM bookings b
                JOIN vehicles v ON b.vehicle_id = v.id
                WHERE b.id = :booking_id
                AND b.user_id = :user_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'booking_id' => $bookingId,
            'user_id' => $userId
        ]);

        return $stmt->fetch();
    }


    public function getBookingStats($userId)
    {
        $sql = "SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
                    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS approved,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled,
                    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected
                FROM bookings
                WHERE user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetch();
    }


    public function cancelBooking($bookingId, $userId)
    {
        $sql = "UPDATE bookings
                SET status = 'cancelled'
                WHERE id = :booking_id
                AND user_id = :user_id
                AND status = 'pending'";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'booking_id' => $bookingId,
            'user_id' => $userId
        ]);

        return $stmt->rowCount() > 0;
    }


    public function getAllBookings($status = '')
    {
        $sql = "SELECT
                    b.*,
                    u.first_name,
                    u.last_name,
                    u.email,
                    u.phone,
                    v.name AS vehicle_name,
                    v.brand,
                    v.model,
                    v.year,
                    v.registration_number,
                    v.image,
                    v.vehicle_type
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                JOIN vehicles v ON b.vehicle_id = v.id";

        $params = [];

        if (!empty($status) && in_array($status, [
            'pending',
            'approved',
            'rejected',
            'cancelled',
            'completed'
        ])) {
            $sql .= " WHERE b.status = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY b.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }


    public function getAdminBookingStats()
    {
        $sql = "SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
                    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS approved,
                    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed
                FROM bookings";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function updateBookingStatus($bookingId, $newStatus, $currentStatus)
    {
          $allowedTransitions = [
            'pending' => ['approved', 'rejected'],
            'approved' => ['paid', 'cancelled'],
            'paid' => ['completed']
        ];
        
        if (
            !isset($allowedTransitions[$currentStatus]) ||
            !in_array($newStatus, $allowedTransitions[$currentStatus])
        ) {
            return false;
        }

        $sql = "UPDATE bookings
                SET status = :new_status
                WHERE id = :booking_id
                AND status = :current_status";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'new_status' => $newStatus,
            'booking_id' => $bookingId,
            'current_status' => $currentStatus
        ]);

        return $stmt->rowCount() > 0;
    }

    
}
