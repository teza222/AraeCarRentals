<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <a href="/?page=my-bookings"
               class="text-decoration-none d-inline-block mb-3">
                &larr; Back to My Bookings
            </a>

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white p-4">

                    <h2 class="h4 mb-1">
                        Card Checkout
                    </h2>

                    <p class="text-muted mb-0">
                        Complete payment for approved rental booking.
                    </p>

                </div>

                <div class="card-body p-4">


                    <div class="bg-light rounded p-3 mb-4">

                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Booking</span>
                            <strong>#<?= (int)$booking['id'] ?></strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <span class="text-muted">Vehicle</span>
                            <strong>
                                <?= htmlspecialchars($booking['vehicle_name']) ?>
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <span class="text-muted">Rental period</span>

                            <strong>
                                <?= htmlspecialchars($booking['pickup_date']) ?>
                                &ndash;
                                <?= htmlspecialchars($booking['return_date']) ?>
                            </strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">

                            <span>Amount due</span>

                            <strong class="fs-4 text-primary">
                                $<?= number_format((float)$balance, 2) ?>
                            </strong>

                        </div>

                    </div>

                    <h5 class="mb-3">
                        Test Card Details
                    </h5>

                    <form method="POST" action="/?page=process-mock-payment">
                        <input type="hidden"
                               name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                        <input type="hidden"
                               name="booking_id"
                               value="<?= (int)$booking['id'] ?>">

                        <div class="mb-3">

                            <label class="form-label">
                                Cardholder Name
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="Test Customer"
                                   readonly>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Card Number
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="4242 4242 4242 4242"
                                   readonly>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Expiry Date
                                </label>

                                <input type="text"
                                       class="form-control"
                                       value="12/28"
                                       readonly>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    CVV
                                </label>

                                <input type="text"
                                       class="form-control"
                                       value="123"
                                       readonly>

                            </div>

                        </div>

                       

                        <button type="submit"
                                class="btn btn-success btn-lg w-100"
                                onclick="return confirm('Confirm the payment of $<?= number_format((float)$balance, 2, '.', '') ?>?');">

                            Confirm Mock Payment —
                            $<?= number_format((float)$balance, 2) ?>

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
