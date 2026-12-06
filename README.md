# AREA CAR RENTAL
**Slogan:** Don’t buy it, just rent it!

## Overview
AREA CAR RENTAL is a PHP/MySQL web application for browsing rental vehicles, submitting rental requests and managing bookings through customer and administrator accounts.

## Roles
- Visitor: views public pages and vehicle listings and can register.
- Customer: manages their own account and bookings, and uses eligible payment/cancellation functions.
- Administrator: manages vehicle listings and reviews booking requests.

## Technology
PHP 8.3, MySQL 8.4, HTML5, CSS, Bootstrap, JavaScript, PDO, Docker Compose, Git/GitHub and authenticated SMTP/PHPMailer where configured.

## Local setup
1. Install Docker Desktop and Git.
2. Clone the repository.
3. Copy to the `.env`. to the root directory
4. Run `docker compose up -d --build`.
5. Import `database/schema.sql` using the project's configured database method.
6. Open the local URL. The development setup previously used `http://localhost:8080`.
7. Check errors with `docker compose logs --tail=100`.


## Features
- Registration, login and logout.
- Customer and administrator roles.
- Vehicle catalogue and administrator vehicle management.
- Booking requests, booking history and administrator decisions.
- Payment recording / mock payment flow
- Cancellation
- Registration and application-event email notifications.
- Vehicle search/filtering.

## Security
Use `password_hash()` / `password_verify()`, PDO prepared statements, server-side role and ownership checks, `htmlspecialchars()` for untrusted HTML output, CSRF tokens, POST for state-changing actions, validated uploads and protected environment secrets. Disable detailed errors in production.

## Email
Configure authenticated SMTP using the exact environment variables expected by the application


## Known limitations
program is not secure as it is http 

## Team
Everton Richards; Adrian Williams; Romario Henry; Andre Mcmillan.

