
<?php

$statusColors = [
    'paid' => 'success',
    'pending' => 'warning',
    'failed' => 'danger',
    'refunded' => 'secondary'
];

?>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h2>Payment Management</h2>
            <p class="text-muted mb-0">
                Record payments and monitor rental balances.
            </p>
        </div>

    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            Payment recorded successfully.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>

        <div class="alert alert-danger">

            <?php
            $errorMessages = [
                'invalid' => 'Please check the payment information.',
                'booking' => 'Payments can only be recorded for approved bookings.',
                'excess' => 'The payment amount exceeds the outstanding balance.',
                'record' => 'The payment could not be saved.',
                'security' => 'Security validation failed.',
                'paid' => 'This booking has already been fully paid.'
            ];

            echo htmlspecialchars(
                $errorMessages[$_GET['error']] ?? 'An error occurred.'
            );
            ?>

        </div>

    <?php endif; ?>


<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Outstanding Payments</h5>
    </div>

    <div class="card-body">

        <?php if (empty($unpaidBookings)): ?>

            <div class="alert alert-success mb-0">
                All approved bookings have been fully paid.
            </div>

        <?php else: ?>

            <div class="table-responsive">

                    <table class="table align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>Booking</th>
                                <th>Customer</th>
                                <th>Vehicle</th>
                                <th>Total</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($unpaidBookings as $booking): ?>

                                <?php
                                $balance = (float)$booking['total_amount']
                                    - (float)$booking['total_paid'];
                                ?>

                                <tr>

                                    <td>
                                        #<?= (int)$booking['id'] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $booking['first_name'] . ' ' .
                                            $booking['last_name']
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($booking['vehicle_name']) ?>
                                    </td>

                                    <td>
                                        $<?= number_format(
                                            (float)$booking['total_amount'],
                                            2
                                        ) ?>
                                    </td>

                                    <td>
                                        $<?= number_format(
                                            (float)$booking['total_paid'],
                                            2
                                        ) ?>
                                    </td>

                                    <td>
                                        <strong class="text-danger">
                                            $<?= number_format($balance, 2) ?>
                                        </strong>
                                    </td>

                                    <td>

                                        <a href="/?page=payment-create&booking_id=<?= (int)$booking['id'] ?>"
                                        class="btn btn-sm btn-success">

                                            Record Payment

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>



    <!-- Payment records -->

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Payment Records</h5>
        </div>

        <div class="card-body">

            <?php if (empty($payments)): ?>

                <div class="text-center py-5">

                    <h5>No payments recorded</h5>

                    <p class="text-muted">
                        Payment records will appear here.
                    </p>

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>Payment ID</th>
                                <th>Customer</th>
                                <th>Booking</th>
                                <th>Vehicle</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Reference</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($payments as $payment): ?>

                                <?php
                                $status = $payment['status'];
                                $badgeColor = $statusColors[$status] ?? 'secondary';
                                ?>

                                <tr>

                                    <td>
                                        #<?= (int)$payment['id'] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $payment['first_name'] . ' ' .
                                            $payment['last_name']
                                        ) ?>

                                        <div class="small text-muted">
                                            <?= htmlspecialchars($payment['email']) ?>
                                        </div>
                                    </td>

                                    <td>
                                        #<?= (int)$payment['booking_id'] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($payment['vehicle_name']) ?>
                                    </td>

                                    <td>
                                        <strong>
                                            $<?= number_format(
                                                (float)$payment['amount'],
                                                2
                                            ) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            ucwords(str_replace(
                                                '_',
                                                ' ',
                                                $payment['payment_method']
                                            ))
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $payment['transaction_reference']
                                                ?: 'N/A'
                                        ) ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-<?= $badgeColor ?>">
                                            <?= htmlspecialchars(ucfirst($status)) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $payment['payment_date'] ?? ''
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

    <div class="mt-4">

        <a href="/?page=admin-bookings"
           class="btn btn-outline-primary">
            Return to Booking Management
        </a>

    </div>

</div>
