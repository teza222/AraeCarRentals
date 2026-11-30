
<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">
                    <h4 class="mb-0">Record Customer Payment</h4>
                </div>

                <div class="card-body">

                    <div class="mb-4">

                        <h5>Booking #<?= (int)$booking['id'] ?></h5>

                        <p class="text-muted mb-1">
                            <?= htmlspecialchars(
                                $booking['first_name'] . ' ' .
                                $booking['last_name']
                            ) ?>
                        </p>

                        <p class="mb-1">
                            <?= htmlspecialchars($booking['vehicle_name']) ?>
                        </p>

                        <p>
                            <?= htmlspecialchars($booking['pickup_date']) ?>
                            to
                            <?= htmlspecialchars($booking['return_date']) ?>
                        </p>

                    </div>

                    <div class="row g-3 mb-4">

                        <div class="col-md-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small>Total Booking</small>
                                    <h5>
                                        $<?= number_format(
                                            (float)$booking['total_amount'],
                                            2
                                        ) ?>
                                    </h5>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <small>Already Paid</small>
                                    <h5>
                                        $<?= number_format($totalPaid, 2) ?>
                                    </h5>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-warning-subtle border-0">
                                <div class="card-body">
                                    <small>Outstanding Balance</small>
                                    <h5>
                                        $<?= number_format($balance, 2) ?>
                                    </h5>
                                </div>
                            </div>
                        </div>

                    </div>

                    <form method="POST" action="/?page=payment-record">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                        <input type="hidden"
                               name="booking_id"
                               value="<?= (int)$booking['id'] ?>">

                        <div class="mb-3">

                            <label class="form-label">
                                Payment Amount
                            </label>

                            <input type="number"
                                   name="amount"
                                   class="form-control"
                                   min="0.01"
                                   max="<?= htmlspecialchars((string)$balance) ?>"
                                   step="0.01"
                                   value="<?= htmlspecialchars((string)$balance) ?>"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Payment Method
                            </label>

                            <select name="payment_method"
                                    class="form-select"
                                    required>

                                <option value="">Select Payment Method</option>
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="card">Card</option>
                                <option value="other">Other</option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Transaction Reference
                            </label>

                            <input type="text"
                                   name="transaction_reference"
                                   class="form-control"
                                   maxlength="100"
                                   placeholder="Receipt number or transfer reference">

                        </div>

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-success">
                                Record Payment
                            </button>

                            <a href="/?page=admin-payments"
                               class="btn btn-outline-secondary">
                                Cancel
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
