<?php

$firstName = $_SESSION['user_name'] ?? 'Customer';

function dashboardStatusBadge($status)
{
    $colors = [
        'pending' => 'warning',
        'approved' => 'success',
        'rejected' => 'danger',
        'cancelled' => 'secondary',
        'completed' => 'primary'
    ];

    $color = $colors[$status] ?? 'secondary';

    return '<span class="badge bg-' . $color . '">' .
        ucfirst(htmlspecialchars($status)) .
        '</span>';
}

?>

<div class="container py-4">

    <div class="mb-4">
        <h2>Welcome back, <?= htmlspecialchars($firstName) ?>!</h2>
        <p class="text-muted">
            Manage your vehicle rentals and keep track of your bookings.
        </p>
    </div>

    <!-- Dashboard statistics -->

    <div class="row g-3 mb-4">

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Bookings</h6>
                    <h2><?= (int)($stats['total'] ?? 0) ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Pending</h6>
                    <h2 class="text-warning">
                        <?= (int)($stats['pending'] ?? 0) ?>
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Approved</h6>
                    <h2 class="text-success">
                        <?= (int)($stats['approved'] ?? 0) ?>
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Completed</h6>
                    <h2 class="text-primary">
                        <?= (int)($stats['completed'] ?? 0) ?>
                    </h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick actions -->

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <h5 class="mb-3">Quick Actions</h5>

            <div class="d-flex flex-wrap gap-2">

                <a href="/?page=browse-vehicles"
                   class="btn btn-primary">
                    Browse Vehicles
                </a>

                <a href="/?page=my-bookings"
                   class="btn btn-outline-primary">
                    View My Bookings
                </a>

                 <a href="/?page=my-payments"
                   class="btn btn-outline-primary">
                    Payment History
                </a>

            </div>

        </div>
    </div>

    <!-- Recent bookings -->

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Recent Bookings</h5>

            <a href="/?page=my-bookings"
               class="btn btn-sm btn-outline-primary">
                View All
            </a>
        </div>

        <div class="card-body">

            <?php if (empty($recentBookings)): ?>

                <div class="text-center py-5">

                    <h5>No bookings yet</h5>

                    <p class="text-muted">
                        You haven't booked a vehicle yet.
                    </p>

                    <a href="/?page=browse-vehicles"
                       class="btn btn-primary">
                        Browse Available Vehicles
                    </a>

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>Vehicle</th>
                                <th>Pickup</th>
                                <th>Return</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($recentBookings as $booking): ?>

                                <tr>

                                    <td>
                                        <strong>
                                            <?= htmlspecialchars(
                                                $booking['vehicle_name']
                                            ) ?>
                                        </strong>

                                        <div class="small text-muted">
                                            <?= htmlspecialchars(
                                                $booking['brand'] ?? ''
                                            ) ?>
                                            <?= htmlspecialchars(
                                                $booking['model'] ?? ''
                                            ) ?>
                                        </div>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $booking['pickup_date']
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $booking['return_date']
                                        ) ?>
                                    </td>

                                    <td>
                                        $<?= number_format(
                                            (float)$booking['total_amount'],
                                            2
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= dashboardStatusBadge(
                                            $booking['status']
                                        ) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>