<?php

require_once __DIR__ . '/../app/Services/EmailService.php';

if (empty($argv[1])) {
    exit("Usage: php tests/test-email.php recipient@example.com\n");
}

$emailService = new EmailService();

$sent = $emailService->send(
    $argv[1],
    'AREA Test Recipient',
    'AREA Car Rentals - SMTP Test',
    '<h2>Gmail SMTP is working!</h2>
     <p>This is a test email from AREA Car Rentals.</p>',
    'Gmail SMTP is working! This is a test email from AREA Car Rentals.'
);

if ($sent) {
    echo "Email sent successfully.\n";
} else {
    echo "Email could not be sent. Check the PHP error log.\n";
}