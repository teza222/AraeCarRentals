<?php if (isset($_GET['payment_success'])): ?>

    <div class="alert alert-success">
        Your card payment was successful.
        A payment confirmation email has been sent.
    </div>

<?php endif; ?>
<div class="container py-4">

    <div class="mb-4">
        <h2>My Payments</h2>
        <p class="text-muted">
            View your rental payment history.
        </p>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">
            <h5 class="mb-0">Payment History</h5>
        </div>

        <div class="card-body">

            <?php if (empty($payments)): ?>

                <div class="text-center py-5">

                    <h5>No payment history</h5>

                    <p class="text-muted">
                        Your payment records will appear here once payments are recorded.
                    </p>

                    <a href="/?page=my-bookings"
                       class="btn btn-primary">
                        View My Bookings
                    </a>

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>Payment</th>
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

                                $paymentColors = [
                                    'paid' => 'success',
                                    'pending' => 'warning',
                                    'failed' => 'danger',
                                    'refunded' => 'secondary'
                                ];

                                $color = $paymentColors[$payment['status']]
                                    ?? 'secondary';

                                ?>

                                <tr>

                                    <td>
                                        #<?= (int)$payment['id'] ?>
                                    </td>

                                    <td>
                                        #<?= (int)$payment['booking_id'] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($payment['vehicle_name']) ?>
                                    </td>

                                    <td>
                                        $<?= number_format(
                                            (float)$payment['amount'],
                                            2
                                        ) ?>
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

                                        <span class="badge bg-<?= $color ?>">
                                            <?= htmlspecialchars(
                                                ucfirst($payment['status'])
                                            ) ?>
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

</div>
