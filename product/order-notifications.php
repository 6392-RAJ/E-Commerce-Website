<?php

// Load company notification settings.
function getCompanyOrderSettings(mysqli $conn): ?array
{
    $sql = "SELECT company_name, company_logo, company_email,
                   company_order_email, company_mobile,
                   company_order_mobile, company_address,
                   company_website, email_notification,
                   whatsapp_notification
            FROM company_detail
            ORDER BY id ASC
            LIMIT 1";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        error_log("Company settings error: " . mysqli_error($conn));
        return null;
    }

    return mysqli_fetch_assoc($result) ?: null;
}


// Send order email.
function sendOrderEmail(
    string $to,
    string $subject,
    string $message): bool {
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: Bajaj Holographics <orders@bajajholographics.com>\r\n";

    return mail($to, $subject, $message, $headers);
}


// Send WhatsApp template message using Meta Cloud API.
function sendOrderWhatsApp(
    string $phone,
    string $templateName,
    array $parameters
): bool {
    // Set these in your private configuration.
    if (
        !defined('WHATSAPP_PHONE_NUMBER_ID') ||
        !defined('WHATSAPP_ACCESS_TOKEN')
    ) {
        error_log("WhatsApp API configuration is missing.");
        return false;
    }

    $phone = preg_replace('/\D+/', '', $phone);

    if (strlen($phone) === 10) {
        $phone = '91' . $phone;
    }

    if (strlen($phone) < 11) {
        return false;
    }

    $components = [];

    if (!empty($parameters)) {
        $bodyParameters = [];

        foreach ($parameters as $value) {
            $bodyParameters[] = [
                'type' => 'text',
                'text' => (string)$value
            ];
        }

        $components[] = [
            'type' => 'body',
            'parameters' => $bodyParameters
        ];
    }

    $payload = [
        'messaging_product' => 'whatsapp',
        'to' => $phone,
        'type' => 'template',
        'template' => [
            'name' => $templateName,
            'language' => ['code' => 'en_US'],
            'components' => $components
        ]
    ];

    $url = 'https://graph.facebook.com/' .
       WHATSAPP_API_VERSION . '/' .
       WHATSAPP_PHONE_NUMBER_ID . '/messages';

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . WHATSAPP_ACCESS_TOKEN,
            'Content-Type: application/json'
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 20
    ]);

    $response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($response === false) {
    error_log('WhatsApp cURL error: ' . curl_error($ch));
}

error_log('WhatsApp HTTP status: ' . $httpCode);
error_log('WhatsApp API response: ' . (string)$response);

curl_close($ch);

if ($httpCode < 200 || $httpCode >= 300) {
    return false;
}

return true;
}


// Notify company and customer after order is saved.
function notifySuccessfulOrder(
    mysqli $conn,
    int $orderId,
    string $orderNumber,
    int $userId,
    float $totalAmount,
    string $paymentMethod,
    array $address
): void {
    $settings = getCompanyOrderSettings($conn);

    if (!$settings) {
        error_log("Order notification skipped: company settings not found.");
        return;
    }

    // Fetch customer email from users table.
    $customerEmail = '';

    $stmt = mysqli_prepare(
        $conn,
        "SELECT email FROM users WHERE id = ? LIMIT 1"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        $customerEmail = trim((string)($user['email'] ?? ''));

        mysqli_stmt_close($stmt);
    }

    $customerName = trim((string)($address['name'] ?? 'Customer'));
    $customerPhone = trim((string)($address['phone'] ?? ''));

    $companyName = htmlspecialchars(
        (string)$settings['company_name'],
        ENT_QUOTES,
        'UTF-8'
    );

    $safeOrderNumber = htmlspecialchars(
        $orderNumber,
        ENT_QUOTES,
        'UTF-8'
    );

    $safeCustomerName = htmlspecialchars(
        $customerName,
        ENT_QUOTES,
        'UTF-8'
    );

    $safePaymentMethod = htmlspecialchars(
        $paymentMethod,
        ENT_QUOTES,
        'UTF-8'
    );

    $amount = number_format($totalAmount, 2);

    $emailBody = "
        <h2>Order Confirmation</h2>
        <p>Hello {$safeCustomerName},</p>
        <p>Your order has been confirmed.</p>
        <p><strong>Order Number:</strong> {$safeOrderNumber}</p>
        <p><strong>Amount:</strong> ₹{$amount}</p>
        <p><strong>Payment Method:</strong> {$safePaymentMethod}</p>
        <p>Thank you for ordering from {$companyName}.</p>
    ";

    if ((int)$settings['email_notification'] === 1) {
        $companyEmail = trim(
            (string)(
                $settings['company_order_email']
                ?: $settings['company_email']
            )
        );

        if ($companyEmail !== '') {
            sendOrderEmail(
                $companyEmail,
                "New Order: {$orderNumber}",
                "<h2>New Order Received</h2>" . $emailBody
            );
        }

        if ($customerEmail !== '') {
            sendOrderEmail(
                $customerEmail,
                "Order Confirmation: {$orderNumber}",
                $emailBody
            );
        }
    }

    if ((int)$settings['whatsapp_notification'] === 1) {
        /*
         * Create and approve a WhatsApp template named
         * order_confirmation with 4 body variables:
         * customer name, order number, amount, payment method.
         */
        $templateName = 'order_confirmation';

        $parameters = [
            $customerName,
            $orderNumber,
            'INR ' . $amount,
            $paymentMethod
        ];

        $companyPhone = trim(
            (string)(
                $settings['company_order_mobile']
                ?: $settings['company_mobile']
            )
        );

        if ($companyPhone !== '') {
            sendOrderWhatsApp(
                $companyPhone,
                $templateName,
                $parameters
            );
        }

        if ($customerPhone !== '') {
            sendOrderWhatsApp(
                $customerPhone,
                $templateName,
                $parameters
            );
        }
    }
}