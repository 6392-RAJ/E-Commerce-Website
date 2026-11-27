<?php

session_start();

$orderNumber = $_GET['order_number'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Order Confirmed</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f6f8fb;
        }

        .success-box {
            max-width: 600px;
            margin: 100px auto;
            background: #fff;
            padding: 40px;
            text-align: center;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,.08);
        }

        .success-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #dcfce7;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        h1 {
            color: #111827;
        }

        p {
            color: #64748b;
        }

        .order-number {
            margin: 20px 0;
            padding: 15px;
            background: #f8fafc;
            border-radius: 8px;
            font-weight: bold;
        }

        .home-btn {
            display: inline-block;
            padding: 12px 24px;
            background: #dc2626;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="success-box">

    <div class="success-icon">
        ✓
    </div>

    <h1>
        Order Placed Successfully
    </h1>

    <p>
        Your Cash on Delivery order has been received.
    </p>

    <?php if ($orderNumber): ?>

        <div class="order-number">

            Order Number:
            <?= htmlspecialchars($orderNumber); ?>

        </div>

    <?php endif; ?>

    <p>
        Please pay when your order is delivered.
    </p>

    <a href="/test_holographic/"
       class="home-btn">

        Continue Shopping

    </a>

</div>

</body>

</html>