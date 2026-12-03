<?php

$pageTitle = "Don't Buy It, Just Rent It!";

$pageStyles = [
    '/assets/css/styles.css?v=1'
];

require_once __DIR__ . '/../../../core/config.php';

ob_start();

?>



<!-- Main Image SECTION -->

<section class="area-hero">

    <div class="container">

        <div class="hero-content">

            <div class="hero-label">
                Your Journey. Your Vehicle. Your Freedom.
            </div>

            <h1 class="hero-title">
                Don't Buy It.<br>
                <span>Just Rent It.</span>
            </h1>

            <p class="hero-text mb-4">
                Whether you're travelling, planning a family outing,
                handling business, or transporting a group,
                AREA Car Rentals has a vehicle ready for your journey.
            </p>

            <div class="d-flex flex-wrap gap-3">

                <a href="/?page=browse-vehicles"
                   class="btn btn-area btn-lg">
                    Browse Vehicles
                </a>

                <a href="#why-area"
                   class="btn btn-outline-light btn-lg">
                    Why AREA?
                </a>

            </div>

        </div>

    </div>

</section>

<!-- SEARCH SECTION -->

<section class="container position-relative" style="margin-top:-35px;">

    <div class="hero-search">

        <form action="/" method="GET">

            <input type="hidden" name="page" value="browse-vehicles">

            <div class="row g-3 align-items-end">

                <div class="col-md-5">

                    <label class="form-label fw-semibold">
                        Search Vehicles
                    </label>

                    <input type="text"
                           name="search"
                           class="form-control form-control-lg"
                           placeholder="Search by name, brand or model">

                </div>

                <div class="col-md-3">

                    <label class="form-label fw-semibold">
                        Vehicle Type
                    </label>

                    <select name="type"
                            class="form-select form-select-lg">

                        <option value="">All Vehicles</option>
                        <option value="car">Cars</option>
                        <option value="bus">Buses</option>

                    </select>

                </div>

                <div class="col-md-4">

                    <button type="submit"
                            class="btn btn-area btn-lg w-100">

                        Search Vehicles

                    </button>

                </div>

            </div>

        </form>

    </div>

</section>

<!-- VEHICLE CATEGORIES -->

<section class="section-padding">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Find the Right Vehicle
            </h2>

            <p class="text-muted">
                Choose the vehicle that fits your journey.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-6">

                <div class="category-card"
                     style="background-image:url('https://werentauto.com/wp/wp-content/uploads/2026/10/plate-covered-1791301325.png')">

                    <div class="category-overlay"></div>

                    <div class="category-content">

                        <h3 class="fw-bold">
                            Car Rentals
                        </h3>

                        <p>
                            Comfortable and convenient vehicles
                            for everyday travel and adventures.
                        </p>

                        <a href="/?page=browse-vehicles&type=car"
                           class="btn btn-light">
                            Explore Cars
                        </a>

                    </div>

                </div>

            </div>

            <div class="col-md-6">

                <div class="category-card"
                     style="background-image:url('https://jamaicaquesttours.com/wp-content/uploads/2018/02/WhatsApp-Image-2019-09-26-at-10.14.44-AM-10.jpeg')">

                    <div class="category-overlay"></div>

                    <div class="category-content">

                        <h3 class="fw-bold">
                            Bus Rentals
                        </h3>

                        <p>
                            Ideal for groups, family outings,
                            events and transportation.
                        </p>

                        <a href="/?page=browse-vehicles&type=bus"
                           class="btn btn-light">
                            Explore Buses
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- WHY Choose AREA -->

<section class="section-padding bg-white" id="why-area">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Why Choose AREA?
            </h2>

            <p class="text-muted">
                Renting should be simple, convenient and reliable.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">

                <div class="feature-card">

                    <div class="feature-icon">
                        🚘
                    </div>

                    <h5 class="fw-bold">
                        Vehicle Options
                    </h5>

                    <p class="text-muted">
                        Find vehicles suited to your individual
                        travel or group transportation needs.
                    </p>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="feature-card">

                    <div class="feature-icon">
                        💰
                    </div>

                    <h5 class="fw-bold">
                        Affordable Rates
                    </h5>

                    <p class="text-muted">
                        Rent a vehicle when you need it
                        without committing to ownership.
                    </p>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="feature-card">

                    <div class="feature-icon">
                        📅
                    </div>

                    <h5 class="fw-bold">
                        Flexible Rentals
                    </h5>

                    <p class="text-muted">
                        Submit your rental request and manage
                        your bookings conveniently.
                    </p>

                </div>

            </div>

            <div class="col-md-6 col-lg-3">

                <div class="feature-card">

                    <div class="feature-icon">
                        🛡️
                    </div>

                    <h5 class="fw-bold">
                        Convenient Booking
                    </h5>

                    <p class="text-muted">
                        Browse vehicles and submit your rental
                        request through our online platform.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- HOW IT WORKS -->

<section class="section-padding">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Renting Made Simple
            </h2>

            <p class="text-muted">
                Get started in just a few simple steps.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="feature-card">

                    <div class="steps-number">
                        1
                    </div>

                    <h4 class="fw-bold">
                        Choose Your Vehicle
                    </h4>

                    <p class="text-muted">
                        Browse our available vehicles and
                        choose the one that fits your needs.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <div class="steps-number">
                        2
                    </div>

                    <h4 class="fw-bold">
                        Submit Your Booking
                    </h4>

                    <p class="text-muted">
                        Enter your rental dates, locations
                        and any additional services required.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <div class="steps-number">
                        3
                    </div>

                    <h4 class="fw-bold">
                        Get Ready to Go
                    </h4>

                    <p class="text-muted">
                        Track your booking request and
                        prepare for your upcoming journey.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<?php

$content = ob_get_clean();

require __DIR__ . '/../layouts/main.php';

?>
