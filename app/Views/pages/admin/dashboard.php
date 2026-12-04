
<?php
$pageTitle = "Admin Dashboard";

$pageStyles = [
    '/assets/css/admin-dash.css?v=1'
];
ob_start();

?>

<div class="admin-dashboard">
   
    <!-- Main Dashboard -->
    <main class="admin-main">

        <div class="mb-5">
            <h2 class="admin-heading">Dashboard Overview</h2>

            <p class="admin-subtitle">
                Manage your car rental business from one place.
            </p>
        </div>

    

        <div class="row g-4">

            <!-- Vehicles -->
            <div class="col-md-6 col-xl-4">
                <div class="admin-module">

                    <div class="admin-module-icon"
                         style="background:#eaf1ff; color:#2563eb;">
                        🚘
                    </div>

                    <h5>Vehicle Management</h5>

                    <p>
                        Add vehicles, update vehicle information,
                        manage availability and vehicle listings.
                    </p>

                    <a href="/?page=vehicles">
                        Manage Vehicles →
                    </a>

                </div>
            </div>

            <!-- Bookings -->
            <div class="col-md-6 col-xl-4">
                <div class="admin-module">

                    <div class="admin-module-icon"
                         style="background:#fff6e8; color:#d97706;">
                        ▣
                    </div>

                    <h5>Booking Management</h5>

                    <p>
                        Review customer reservations, approve requests,
                        reject bookings and complete rentals.
                    </p>

                    <a href="/?page=admin-bookings">
                        Manage Bookings →
                    </a>

                </div>
            </div>

            <!-- Payments -->
            <div class="col-md-6 col-xl-4">
                <div class="admin-module">

                    <div class="admin-module-icon"
                         style="background:#e8f8ef; color:#159957;">
                        $
                    </div>

                    <h5>Payment Management</h5>

                    <p>
                        View customer payments, track transactions
                        and manage payment records.
                    </p>

                    <a href="/?page=admin-payments">
                        Manage Payments →
                    </a>

                </div>
            </div>

        </div>

        <!-- Quick Access -->
        <div class="admin-bottom-panel">

            <h5 class="fw-bold mb-1">Quick Access</h5>

            <a href="/" class="admin-shortcut">
                <span>Go to Website</span>
                <span>→</span>
            </a>

            <a href="/?page=browse-vehicles" class="admin-shortcut">
                <span>View Listing</span>
                <span>→</span>
            </a>

            <a href="/?page=about" class="admin-shortcut">
                <span>About Us</span>
                <span>→</span>
            </a>

        </div>

        <div class="text-center text-muted small mt-4">
            AREA Car Rentals Administration
        </div>

    </main>

</div>
