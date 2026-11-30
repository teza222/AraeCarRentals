<?php

$statusColors = [
    'pending'   => 'warning',
    'approved'  => 'success',
    'rejected'  => 'danger',
    'cancelled' => 'secondary',
    'completed' => 'primary'
];

?>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h2>Booking Management</h2>
            <p class="text-muted mb-0">
                Manage customer rental requests and reservations.
            </p>
        </div>

    </div>

    <!-- Feedback messages -->

    <?php if (isset($_GET['updated'])): ?>

        <div class="alert alert-success">
            Booking status updated successfully.
        </div>

    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>

        <div class="alert alert-danger">
            The booking could not be updated. Please check the booking and try again.
        </div>

    <?php endif; ?>

    <!-- Statistics -->

    <div class="row g-3 mb-4">

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <small class="text-muted">All Bookings</small>
                    <h3><?= (int)($stats['total'] ?? 0) ?></h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <small class="text-muted">Pending</small>
                    <h3 class="text-warning">
                        <?= (int)($stats['pending'] ?? 0) ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <small class="text-muted">Approved</small>
                    <h3 class="text-success">
                        <?= (int)($stats['approved'] ?? 0) ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <small class="text-muted">Completed</small>
                    <h3 class="text-primary">
                        <?= (int)($stats['completed'] ?? 0) ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <small class="text-muted">Rejected</small>
                    <h3 class="text-danger">
                        <?= (int)($stats['rejected'] ?? 0) ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <small class="text-muted">Cancelled</small>
                    <h3 class="text-secondary">
                        <?= (int)($stats['cancelled'] ?? 0) ?>
                    </h3>
                </div>
            </div>
        </div>

    </div>

    <!-- Filters -->

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET" action="/" class="row g-3 align-items-end">

                <input type="hidden" name="page" value="admin-bookings">

                <div class="col-md-4">

                    <label class="form-label">
                        Filter by Booking Status
                    </label>

                    <select name="status" class="form-select">

                        <option value="" <?= $status === '' ? 'selected' : '' ?>>
                            All Bookings
                        </option>

                        <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>
                            Pending
                        </option>

                        <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>
                            Approved
                        </option>

                        <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>
                            Rejected
                        </option>

                        <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>
                            Cancelled
                        </option>

                        <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>
                            Completed
                        </option>

                    </select>

                </div>

                <div class="col-md-auto">

                    <button type="submit" class="btn btn-primary">
                        Apply Filter
                    </button>

                    <a href="/?page=admin-bookings"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>

                </div>

            </form>

        </div>

    </div>

    <!-- Booking table -->

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Rental Requests</h5>
        </div>

        <div class="card-body">

            <?php if (empty($bookings)): ?>

                <div class="text-center py-5">

                    <h5>No bookings found</h5>

                    <p class="text-muted">
                        There are no bookings matching this filter.
                    </p>

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>Booking</th>
                                <th>Customer</th>
                                <th>Vehicle</th>
                                <th>Rental Period</th>
                                <th>Services</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($bookings as $booking): ?>

                                <?php

                                $bookingStatus = $booking['status'];

                                $badgeColor = $statusColors[$bookingStatus]
                                    ?? 'secondary';

                                ?>

                                <tr>

                                    <!-- Booking ID -->

                                    <td>

                                        <strong>
                                            #<?= (int)$booking['id'] ?>
                                        </strong>

                                        <div class="small text-muted">

                                            <?= htmlspecialchars(
                                                date(
                                                    'M d, Y',
                                                    strtotime($booking['created_at'])
                                                )
                                            ) ?>

                                        </div>

                                    </td>

                                    <!-- Customer -->

                                    <td>

                                        <strong>
                                            <?= htmlspecialchars(
                                                $booking['first_name'] . ' ' .
                                                $booking['last_name']
                                            ) ?>
                                        </strong>

                                        <div class="small">
                                            <?= htmlspecialchars($booking['email']) ?>
                                        </div>

                                        <div class="small text-muted">
                                            <?= htmlspecialchars($booking['phone'] ?? '') ?>
                                        </div>

                                    </td>

                                    <!-- Vehicle -->

                                    <td>

                                        <strong>
                                            <?= htmlspecialchars($booking['vehicle_name']) ?>
                                        </strong>

                                        <div class="small text-muted">

                                            <?= htmlspecialchars($booking['brand'] ?? '') ?>
                                            <?= htmlspecialchars($booking['model'] ?? '') ?>

                                        </div>

                                        <div class="small">

                                            <?= htmlspecialchars(
                                                $booking['registration_number'] ?? ''
                                            ) ?>

                                        </div>

                                    </td>

                                    <!-- Rental period -->

                                    <td>

                                        <div>
                                            <strong>Pickup:</strong>
                                            <?= htmlspecialchars($booking['pickup_date']) ?>
                                        </div>

                                        <div>
                                            <strong>Return:</strong>
                                            <?= htmlspecialchars($booking['return_date']) ?>
                                        </div>

                                        <hr class="my-1">

                                        <div class="small">

                                            <strong>From:</strong>
                                            <?= htmlspecialchars($booking['pickup_location']) ?>

                                        </div>

                                        <div class="small">

                                            <strong>To:</strong>
                                            <?= htmlspecialchars($booking['dropoff_location']) ?>

                                        </div>

                                    </td>

                                    <!-- Services -->

                                    <td>

                                        <?php if (!empty($booking['requires_driver'])): ?>
                                            <span class="badge bg-info text-dark mb-1">
                                                Driver
                                            </span>
                                        <?php endif; ?>

                                        <?php if (!empty($booking['home_delivery'])): ?>
                                            <span class="badge bg-info text-dark mb-1">
                                                Delivery
                                            </span>
                                        <?php endif; ?>

                                        <?php if (!empty($booking['roadside_assistance'])): ?>
                                            <span class="badge bg-info text-dark mb-1">
                                                Roadside Assistance
                                            </span>
                                        <?php endif; ?>

                                        <?php if (
                                            empty($booking['requires_driver']) &&
                                            empty($booking['home_delivery']) &&
                                            empty($booking['roadside_assistance'])
                                        ): ?>

                                            <span class="text-muted small">
                                                None
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <!-- Total -->

                                    <td>

                                        <strong>
                                            $<?= number_format(
                                                (float)$booking['total_amount'],
                                                2
                                            ) ?>
                                        </strong>

                                    </td>

                                    <!-- Status -->

                                    <td>

                                        <span class="badge bg-<?= $badgeColor ?>">
                                            <?= htmlspecialchars(
                                                ucfirst($bookingStatus)
                                            ) ?>
                                        </span>

                                    </td>

                                    <!-- Actions -->

                                    <td>

                                        <?php if ($bookingStatus === 'pending'): ?>

                                            <div class="d-flex flex-column gap-1">

                                                <form method="POST"
                                                      action="/?page=admin-booking-update">

                                                    <input type="hidden"
                                                           name="csrf_token"
                                                           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                                    <input type="hidden"
                                                           name="booking_id"
                                                           value="<?= (int)$booking['id'] ?>">

                                                    <input type="hidden"
                                                           name="current_status"
                                                           value="pending">

                                                    <input type="hidden"
                                                           name="new_status"
                                                           value="approved">

                                                    <button type="submit"
                                                            class="btn btn-sm btn-success w-100"
                                                            onclick="return confirm('Approve this booking?');">

                                                        Approve

                                                    </button>

                                                </form>

                                                <form method="POST"
                                                      action="/?page=admin-booking-update">

                                                    <input type="hidden"
                                                           name="csrf_token"
                                                           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                                    <input type="hidden"
                                                           name="booking_id"
                                                           value="<?= (int)$booking['id'] ?>">

                                                    <input type="hidden"
                                                           name="current_status"
                                                           value="pending">

                                                    <input type="hidden"
                                                           name="new_status"
                                                           value="rejected">

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger w-100"
                                                            onclick="return confirm('Reject this booking?');">

                                                        Reject

                                                    </button>

                                                </form>

                                            </div>

                                        <?php elseif ($bookingStatus === 'approved'): ?>

                                            <form method="POST"
                                                  action="/?page=admin-booking-update">

                                                <input type="hidden"
                                                       name="csrf_token"
                                                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                                <input type="hidden"
                                                       name="booking_id"
                                                       value="<?= (int)$booking['id'] ?>">

                                                <input type="hidden"
                                                       name="current_status"
                                                       value="approved">

                                                <input type="hidden"
                                                       name="new_status"
                                                       value="completed">

                                                <button type="submit"
                                                        class="btn btn-sm btn-primary w-100"
                                                        onclick="return confirm('Mark this rental as completed?');">

                                                    Complete Rental

                                                </button>

                                            </form>

                                        <?php else: ?>

                                            <span class="text-muted small">
                                                No action
                                            </span>

                                        <?php endif; ?>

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