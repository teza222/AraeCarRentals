<?php

$statusColors = [
    'pending'   => 'warning',
    'approved'  => 'success',
    'rejected'  => 'danger',
    'cancelled' => 'secondary',
    'completed' => 'primary'
];

?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <div>
            <h2>My Bookings</h2>
            <p class="text-muted mb-0">
                View and manage your vehicle rental requests.
            </p>
        </div>

        <a href="/?page=browse-vehicles"
           class="btn btn-primary">
            Book a Vehicle
        </a>

    </div>

    <?php if (isset($_GET['cancelled'])): ?>

        <div class="alert alert-success">
            Your booking has been successfully cancelled.
        </div>

    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>

        <div class="alert alert-danger">
            Unable to cancel this booking. It may already have been processed.
        </div>

    <?php endif; ?>

    <?php if (isset($_GET['payment_error'])): ?>

        <div class="alert alert-warning">
            <?php
            $paymentErrors = [
                'invalid' => 'The booking selected for payment is invalid.',
                'paid' => 'This booking has already been paid in full.',
                'security' => 'Your session expired. Please try again.',
                'processing' => 'The payment could not be completed. Please refresh and try again.'
            ];

            echo htmlspecialchars(
                $paymentErrors[$_GET['payment_error']]
                ?? 'Unable to process payment.'
            );
            ?>
        </div>

    <?php endif; ?>

    <?php if (empty($bookings)): ?>

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center py-5">

                <h4>No bookings found</h4>

                <p class="text-muted">
                    You haven't made any rental bookings yet.
                </p>

                <a href="/?page=browse-vehicles"
                   class="btn btn-primary">
                    Explore Vehicles
                </a>

            </div>

        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($bookings as $booking): ?>

                <?php

                $status = strtolower($booking['status']);
                $badgeColor = $statusColors[$status] ?? 'secondary';

                ?>

                <div class="col-12">

                    <div class="card border-0 shadow-sm">

                        <div class="card-body">

                            <div class="row g-3">

                                <!-- Vehicle image -->

                                <div class="col-md-3">

                                    <?php if (!empty($booking['image'])): ?>

                                        <img
                                            src="<?= htmlspecialchars($booking['image']) ?>"
                                            class="img-fluid rounded w-100"
                                            style="height:200px;object-fit:cover;"
                                            alt="<?= htmlspecialchars($booking['vehicle_name']) ?>">

                                    <?php else: ?>

                                        <div class="bg-light rounded d-flex justify-content-center align-items-center"
                                             style="height:200px;">

                                            <span class="text-muted">
                                                No vehicle image
                                            </span>

                                        </div>

                                    <?php endif; ?>

                                </div>

                                <!-- Booking information -->

                                <div class="col-md-9">

                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                                        <div>

                                            <h4 class="mb-1">
                                                <?= htmlspecialchars($booking['vehicle_name']) ?>
                                            </h4>

                                            <p class="text-muted mb-2">

                                                <?= htmlspecialchars($booking['brand'] ?? '') ?>

                                                <?= htmlspecialchars($booking['model'] ?? '') ?>

                                                <?= htmlspecialchars($booking['year'] ?? '') ?>

                                            </p>

                                        </div>

                                        <span class="badge bg-<?= $badgeColor ?> fs-6">
                                            <?= htmlspecialchars(ucfirst($status)) ?>
                                        </span>

                                    </div>

                                    <hr>

                                    <div class="row">

                                        <div class="col-md-6 mb-3">

                                            <strong>Pickup Date</strong>

                                            <div>
                                                <?= htmlspecialchars($booking['pickup_date']) ?>
                                            </div>

                                        </div>

                                        <div class="col-md-6 mb-3">

                                            <strong>Return Date</strong>

                                            <div>
                                                <?= htmlspecialchars($booking['return_date']) ?>
                                            </div>

                                        </div>

                                        <div class="col-md-6 mb-3">

                                            <strong>Pickup Location</strong>

                                            <div>
                                                <?= htmlspecialchars($booking['pickup_location']) ?>
                                            </div>

                                        </div>

                                        <div class="col-md-6 mb-3">

                                            <strong>Drop-off Location</strong>

                                            <div>
                                                <?= htmlspecialchars($booking['dropoff_location']) ?>
                                            </div>

                                        </div>

                                    </div>

                                    <hr>

                                    <div class="row align-items-center">

                                        <div class="col-md-6">

                                            <strong>Total Rental Cost</strong>

                                            <h4 class="text-primary mb-0">
                                                $<?= number_format(
                                                    (float)$booking['total_amount'],
                                                    2
                                                ) ?>
                                            </h4>

                                        </div>

                                        <div class="col-md-6 text-md-end">

                                            <?php if ($status === 'approved' && (float)($booking['total_amount'] ?? 0) > 0): ?>

                                                <div class="mb-2">
                                                    <div class="small text-muted">
                                                        Outstanding Balance
                                                    </div>

                                                    <strong class="text-danger">
                                                        $<?= number_format((float)$booking['total_amount'], 2) ?>
                                                    </strong>
                                                </div>

                                                <a href="/?page=checkout&booking_id=<?= (int)$booking['id'] ?>"
                                                class="btn btn-success">
                                                    Pay Now
                                                </a>

                                            <?php elseif (
                                                $status === 'approved' &&
                                                (float)($booking['total_amount'] ?? 0) <= 0
                                            ): ?>

                                                <span class="badge bg-success">
                                                    Paid in Full
                                                </span>

                                            <?php elseif ($status === 'pending'): ?>

                                                <form method="POST"
                                                    action="/?page=booking-cancel"
                                                    onsubmit="return confirm('Are you sure you want to cancel this booking?');">

                                                    <input type="hidden"
                                                        name="booking_id"
                                                        value="<?= (int)$booking['id'] ?>">

                                                    <input type="hidden"
                                                        name="csrf_token"
                                                        value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                                    <button type="submit" class="btn btn-outline-danger">
                                                        Cancel Booking
                                                    </button>

                                                </form>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>