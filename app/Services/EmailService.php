
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../vendor/autoload.php';

class EmailService
{
    private function createMailer(): PHPMailer
    {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = getenv('MAIL_HOST') ?: 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = getenv('MAIL_USERNAME');
        $mail->Password = getenv('MAIL_PASSWORD');

        $encryption = getenv('MAIL_ENCRYPTION') ?: 'tls';

        $mail->SMTPSecure = $encryption === 'ssl'
            ? PHPMailer::ENCRYPTION_SMTPS
            : PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = (int)(getenv('MAIL_PORT') ?: 587);

        $mail->CharSet = 'UTF-8';

        $mail->setFrom(
            getenv('MAIL_FROM_ADDRESS'),
            getenv('MAIL_FROM_NAME') ?: 'AREA Car Rentals'
        );

        $mail->isHTML(true);

        return $mail;
    }

    public function send(
        string $recipient,
        string $recipientName,
        string $subject,
        string $html,
        string $plainText = ''
    ): bool {
        try {
            $mail = $this->createMailer();

            $mail->addAddress($recipient, $recipientName);
            $mail->Subject = $subject;
            $mail->Body = $html;
            $mail->AltBody = $plainText ?: strip_tags($html);

            return $mail->send();

        } catch (Exception $e) {
            error_log('AREA email error: ' . $e->getMessage());
            return false;

        } catch (Throwable $e) {
            error_log('AREA email system error: ' . $e->getMessage());
            return false;
        }
    }

    
private function emailTemplate(string $title, string $message): string
{
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');

    return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="margin:0;background:#f4f7fb;
             font-family:Arial,sans-serif;padding:30px;">

    <div style="max-width:600px;margin:auto;background:#fff;
                border-radius:12px;overflow:hidden;">

        <div style="background:#0b1728;color:white;
                    padding:25px;text-align:center;">
            <h2 style="margin:0;">
                AREA <span style="color:#60a5fa;">CAR RENTALS</span>
            </h2>
            <p style="margin:8px 0 0;">
                Don't buy it, just rent it.
            </p>
        </div>

        <div style="padding:30px;color:#1f2937;">
            <h2>{$safeTitle}</h2>

            <div style="font-size:15px;line-height:1.7;">
                {$message}
            </div>

            <hr style="border:none;border-top:1px solid #eee;
                       margin:30px 0;">

            <p style="color:#777;font-size:13px;">
                This is an automated message from AREA Car Rentals.
                Please do not reply to this email.
            </p>
        </div>

    </div>

</body>
</html>
HTML;
}


    public function sendWelcome(string $email, string $name): bool
    {
        $safeName = htmlspecialchars($name);

        $message = "
            <p>Hello {$safeName},</p>
            <p>Your AREA Car Rentals account has been created successfully.</p>
            <p>You can now browse vehicles and submit rental requests.</p>
        ";

        return $this->send(
            $email,
            $name,
            'Welcome to AREA Car Rentals',
            $this->emailTemplate('Welcome to AREA!', $message)
        );
    }

    public function sendBookingSubmitted(
        string $email,
        string $name,
        int $bookingId,
        string $vehicleName,
        string $pickupDate,
        string $returnDate,
        float $total
    ): bool {
        $safeName = htmlspecialchars($name);
        $safeVehicle = htmlspecialchars($vehicleName);

        $message = "
            <p>Hello {$safeName},</p>
            <p>Your rental booking request has been submitted.</p>

            <p><strong>Booking number:</strong> #{$bookingId}</p>
            <p><strong>Vehicle:</strong> {$safeVehicle}</p>
            <p><strong>Pickup date:</strong> " .
                htmlspecialchars($pickupDate) . "</p>
            <p><strong>Return date:</strong> " .
                htmlspecialchars($returnDate) . "</p>
            <p><strong>Estimated total:</strong> JMD " .
                number_format($total, 2) . "</p>

            <p>Your booking is pending approval. We will notify you
            when its status changes.</p>
        ";

        return $this->send(
            $email,
            $name,
            'Booking Request Received - #' . $bookingId,
            $this->emailTemplate('Booking Request Received', $message)
        );
    }

    public function sendBookingStatus(
        string $email,
        string $name,
        int $bookingId,
        string $status
    ): bool {
        $safeName = htmlspecialchars($name);
        $safeStatus = htmlspecialchars(ucfirst($status));

        $message = "
            <p>Hello {$safeName},</p>
            <p>Your booking <strong>#{$bookingId}</strong> has been
            updated.</p>
            <p>New booking status:
            <strong>{$safeStatus}</strong></p>
            <p>Please sign in to your AREA Car Rentals account
            to view your booking details.</p>
        ";

        return $this->send(
            $email,
            $name,
            'Booking Update - #' . $bookingId,
            $this->emailTemplate('Your Booking Has Been Updated', $message)
        );
    }

    public function sendPaymentConfirmation(
        string $email,
        string $name,
        int $bookingId,
        float $amount,
        string $method,
        string $reference = ''
    ): bool {
        $safeName = htmlspecialchars($name);
        $safeMethod = htmlspecialchars(ucwords(str_replace('_', ' ', $method)));
        $safeReference = htmlspecialchars($reference);

        $message = "
            <p>Hello {$safeName},</p>
            <p>Your payment has been recorded successfully.</p>
            <p><strong>Booking number:</strong> #{$bookingId}</p>
            <p><strong>Amount paid:</strong> JMD " .
                number_format($amount, 2) . "</p>
            <p><strong>Payment method:</strong> {$safeMethod}</p>
            <p><strong>Reference:</strong> " .
                ($safeReference ?: 'Not provided') . "</p>
            <p>Thank you for using AREA Car Rentals.</p>
        ";

        return $this->send(
            $email,
            $name,
            'Payment Confirmation - Booking #' . $bookingId,
            $this->emailTemplate('Payment Confirmation', $message)
        );
    }
}
