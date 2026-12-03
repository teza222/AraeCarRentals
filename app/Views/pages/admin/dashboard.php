
<style>
    .admin-dashboard {
        background: #f6f8fb;
        min-height: 100vh;
        color: #202938;
    }

    .admin-navbar {
        background: #fff;
        border-bottom: 1px solid #e8edf3;
        padding: 18px 35px;
    }

    .admin-brand {
        font-size: 21px;
        font-weight: 750;
        letter-spacing: -0.7px;
        color: #172554;
    }

    .admin-brand span {
        color: #2563eb;
    }

    .admin-nav-links {
        display: flex;
        align-items: center;
        gap: 25px;
    }

    .admin-nav-links a {
        color: #64748b;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
    }

    .admin-nav-links a:hover,
    .admin-nav-links a.active {
        color: #2563eb;
    }

    .admin-avatar {
        width: 36px;
        height: 36px;
        background: #eaf1ff;
        color: #2563eb;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }

    .admin-main {
        max-width: 1450px;
        margin: auto;
        padding: 38px 35px;
    }

    .admin-heading {
        font-size: 27px;
        font-weight: 700;
        letter-spacing: -0.8px;
        margin-bottom: 6px;
    }

    .admin-subtitle {
        color: #8a94a6;
        font-size: 14px;
    }

    .admin-section-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .admin-module {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 11px;
        padding: 25px;
        height: 100%;
        transition: 0.2s;
    }

    .admin-module:hover {
        border-color: #b9cdfa;
        box-shadow: 0 8px 22px rgba(31, 54, 90, 0.06);
        transform: translateY(-2px);
    }

    .admin-module-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 20px;
    }

    .admin-module h5 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .admin-module p {
        color: #8792a5;
        font-size: 13px;
        line-height: 1.7;
        min-height: 44px;
    }

    .admin-module a {
        display: inline-block;
        margin-top: 12px;
        color: #2563eb;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .admin-module a:hover {
        text-decoration: underline;
    }

    .admin-bottom-panel {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 11px;
        padding: 24px;
        margin-top: 30px;
    }

    .admin-shortcut {
        display: flex;
        justify-content: space-between;
        padding: 15px 0;
        border-bottom: 1px solid #edf0f4;
        color: #374151;
        text-decoration: none;
        font-size: 14px;
    }

    .admin-shortcut:last-child {
        border-bottom: 0;
    }

    .admin-shortcut:hover {
        color: #2563eb;
    }

    @media (max-width: 768px) {
        .admin-navbar {
            padding: 15px 18px;
        }

        .admin-nav-links {
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .admin-main {
            padding: 25px 18px;
        }
    }
</style>

<div class="admin-dashboard">

    <!-- Top Navigation -->
    <nav class="admin-navbar">

        <div class="container-fluid d-flex flex-wrap
                    justify-content-between align-items-center">

            <a href="/?page=admin-dashboard"
               class="text-decoration-none">
                <div class="admin-brand">
                    AREA<span>.</span>
                    <div class="text-muted fw-normal"
                         style="font-size:10px; letter-spacing:1.5px;">
                        CAR RENTALS
                    </div>
                </div>
            </a>

            <div class="admin-nav-links">

                <a href="/?page=admin-dashboard" class="active">
                    Dashboard
                </a>

                <a href="/?page=vehicles">
                    Vehicles
                </a>

                <a href="/?page=admin-bookings">
                    Bookings
                </a>

                <a href="/?page=admin-payments">
                    Payments
                </a>

                <a href="/">
                    Website
                </a>

                <a href="/?page=logout" class="text-danger">
                    Logout
                </a>

            </div>

            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <div class="admin-avatar">A</div>
                <div>
                    <div class="fw-semibold small">Administrator</div>
                    <div class="text-muted" style="font-size:11px;">
                        System Admin
                    </div>
                </div>
            </div>

        </div>

    </nav>

    <!-- Main Dashboard -->
    <main class="admin-main">

        <div class="mb-5">
            <h2 class="admin-heading">Dashboard Overview</h2>

            <p class="admin-subtitle">
                Manage your car rental business from one place.
            </p>
        </div>

        <div class="mb-4">
            <h5 class="fw-bold mb-2">Welcome back!</h5>

            <p class="text-muted small">
                Select a management section below to get started.
            </p>
        </div>

        <!-- Management Sections -->
        <h5 class="admin-section-title">Management</h5>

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

            <p class="text-muted small mb-3">
                Frequently used management pages.
            </p>

            <a href="/?page=vehicles" class="admin-shortcut">
                <span>Manage vehicle listings</span>
                <span>→</span>
            </a>

            <a href="/?page=admin-bookings" class="admin-shortcut">
                <span>Review customer bookings</span>
                <span>→</span>
            </a>

            <a href="/?page=admin-payments" class="admin-shortcut">
                <span>View payment records</span>
                <span>→</span>
            </a>

        </div>

        <div class="text-center text-muted small mt-4">
            AREA Car Rentals Administration
        </div>

    </main>

</div>
