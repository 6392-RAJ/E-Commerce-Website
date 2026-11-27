<?php
include '../header.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../db.php";

if (!isset($_SESSION['user_id']) ||
    (int)$_SESSION['user_id'] <= 0) {
    header("Location: " . BASE_WEBSITE_URL . "login.php");
    exit;
}


$userId = (int)$_SESSION['user_id'];
$orderId = isset($_GET['order_id'])
    ? (int)$_GET['order_id']
    : 0;


if ($orderId <= 0) {
    header("Location: orders.php");
    exit;
}


$sql = "SELECT
        id,
        order_number,
        total_amount,
        payment_status,
        order_status,
        created_at
    FROM orders
    WHERE id = ?
    AND user_id = ?
    LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt,"ii",$orderId,$userId);
mysqli_stmt_execute($stmt);
$result =mysqli_stmt_get_result($stmt);
$order =mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


if (!$order) {
    header("Location: orders.php");
    exit;
}


$sql = "SELECT
        product_id,
        product_name,
        product_image,
        quantity,
        price
    FROM order_items
    WHERE order_id = ?
    ORDER BY id ASC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt,"i",$orderId);
mysqli_stmt_execute($stmt);
$result =mysqli_stmt_get_result($stmt);

$items = [];

while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

mysqli_stmt_close($stmt);

?>
<style>
.order-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.bill-btn,
.cancel-btn {
    padding: 11px 20px;
    border-radius: 7px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
}

.bill-btn {
    background: #111827;
    color: #fff;
}

.bill-btn:hover {
    background: #000;
    color: #fff;
}

.cancel-btn {
    background: #fff;
    color: #dc2626;
    border: 1px solid #dc2626;
}

.cancel-btn:hover {
    background: #dc2626;
    color: #fff;
}
</style>
<section class="bg-gray-50 py-10 min-h-screen">

    <div class="max-w-5xl mx-auto px-4">


        <div class="mb-6">

            <a
                href="orders.php"
                class="text-red-600 hover:text-red-700"
            >
                ← Back to My Orders
            </a>

        </div>


        <div class="bg-white rounded-xl border overflow-hidden">


            <!-- HEADER -->

            <div class="p-6 border-b">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                    <div>

                        <h1 class="text-2xl font-bold">
                            Order Details
                        </h1>
                    
                        <p class="text-gray-500 mt-1">

                            Order #
                            <?= htmlspecialchars(
                                $order['order_number']
                            ); ?>

                        </p>
                         <?php
                            $orderStatus = strtolower($order['order_status'] ?? 'processing');
                            
                            $canCancel = in_array($orderStatus, [
                                'pending',
                                'processing',
                                'confirmed'
                            ]);
                         ?>

                        <div class="order-actions">
                        
                            <a href="order-invoice.php?order_id=<?= (int)$order['id']; ?>"
                               class="bill-btn">
                                🧾 View Bill
                            </a>
                        
                            <?php if ($canCancel): ?>
                        
                                <button
                                    type="button"
                                    class="cancel-btn"
                                    onclick="cancelOrder(<?= (int)$order['id']; ?>)">
                                    ✕ Cancel Order
                                </button>
                        
                            <?php endif; ?>
                        
                        </div>


                    </div>


                    <div class="text-right">

                        <p class="text-sm text-gray-500">
                            Order Date
                        </p>

                        <p class="font-semibold">
                           <?php
                           
                            
                            $date = new DateTime(
                                $order['created_at'],
                                new DateTimeZone('Asia/Kolkata')
                            );
                            
                            echo $date->format('M d, Y h:i:s A');
                            ?>
                        </p>

                    </div>

                </div>

            </div>



            <!-- PRODUCTS -->

            <?php foreach ($items as $item) { ?>

                <div class="p-6 border-b flex gap-5">


                    <div class="w-28 h-28 bg-gray-50 rounded-lg flex-shrink-0">

                        <?php if (!empty($item['product_image'])) { ?>

                            <img
                                src="<?= BASE_URL; ?>products/<?= htmlspecialchars($item['product_image']); ?>"
                                class="w-full h-full object-contain p-2"
                            >

                        <?php } ?>

                    </div>


                    <div class="flex-1">

                        <h2 class="font-semibold text-lg">

                            <?= htmlspecialchars(
                                $item['product_name']
                            ); ?>

                        </h2>


                        <p class="text-gray-500 mt-2">

                            Quantity:
                            <?= (int)$item['quantity']; ?>

                        </p>


                        <p class="font-bold mt-3">

                            ₹<?= number_format(
                                (float)$item['price'],
                                2
                            ); ?>

                        </p>

                    </div>

                </div>

            <?php } ?>



            <!-- TOTAL -->

            <div class="p-6">

                <div class="flex justify-between text-lg">

                    <span class="font-semibold">
                        Total Amount
                    </span>

                    <span class="font-bold text-red-600">

                        ₹<?= number_format(
                            (float)$order['total_amount'],
                            2
                        ); ?>

                    </span>

                </div>

            </div>
           
        <!-- DELIVERY STATUS -->
        <?php
        $status = strtolower(trim($order['order_status'] ?? 'confirmed'));
        
        $timeline = [
            [
                'label' => 'Order Confirmed',
                'key' => 'confirmed',
                'description' => 'Your order has been confirmed.'
            ],
            [
                'label' => 'On the Way',
                'key' => 'on_the_way',
                'description' => 'Your order is on the way.'
            ],
            [
                'label' => 'Delivered',
                'key' => 'delivered',
                'description' => 'Your order has been delivered successfully.'
            ]
        ];
        
        $progressIndex = [
            'confirmed'  => 0,
            'on_the_way' => 1,
            'delivered'  => 2
        ];
        
        $statusLabels = [
            'confirmed'  => 'Order Confirmed',
            'on_the_way' => 'On the Way',
            'delivered'  => 'Delivered',
            'cancelled'  => 'Order Cancelled',
            'returned'   => 'Order Returned'
        ];
        
        $statusDescriptions = [
            'confirmed'  => 'Your order has been confirmed successfully.',
            'on_the_way' => 'Your order is on the way to your address.',
            'delivered'  => 'Your order has been delivered successfully.',
            'cancelled'  => 'Your order has been cancelled.',
            'returned'   => 'Your order has been returned.'
        ];
        
        $currentProgress = $progressIndex[$status] ?? -1;
        
        $currentLabel = $statusLabels[$status]
            ?? ucwords(str_replace('_', ' ', $status));
        
        $currentDescription = $statusDescriptions[$status]
            ?? 'Current order status: ' . $currentLabel;
        
        $isCancelled = in_array(
            $status,
            ['cancelled', 'returned'],
            true
        );
        ?>
        
        <div class="p-6 border-t">
        
            <h2 class="text-xl font-bold mb-6">
                Delivery Status
            </h2>
        
            <!-- CURRENT STATUS -->
            <div class="mb-6 p-4 rounded-lg
                <?= $isCancelled
                    ? 'bg-red-50 border border-red-200'
                    : 'bg-gray-50 border border-gray-200'; ?>">
        
                <p class="font-semibold
                    <?= $isCancelled ? 'text-red-600' : 'text-gray-900'; ?>">
        
                    <?php if ($isCancelled): ?>
                        ✕
                    <?php else: ?>
                        ✓
                    <?php endif; ?>
        
                    <?= htmlspecialchars($currentLabel); ?>
                </p>
        
                <p class="text-sm text-gray-600 mt-2">
                    <?= htmlspecialchars($currentDescription); ?>
                </p>
        
            </div>
        
            <?php if (!$isCancelled): ?>
        
                <!-- DELIVERY TIMELINE -->
                <div class="space-y-0">
        
                    <?php foreach ($timeline as $index => $step): ?>
        
                        <?php
                        $completed = $index <= $currentProgress;
                        $isCurrent = $index === $currentProgress;
                        ?>
        
                        <div class="flex gap-4">
        
                            <!-- Timeline Icon and Line -->
                            <div class="flex flex-col items-center">
        
                                <div class="w-8 h-8 rounded-full flex items-center justify-center
                                    text-sm font-bold flex-shrink-0
                                    <?= $completed
                                        ? 'bg-red-600 text-white'
                                        : 'bg-white border-2 border-gray-300 text-gray-400'; ?>">
        
                                    <?= $completed ? '✓' : ''; ?>
        
                                </div>
        
                                <?php if ($index < count($timeline) - 1): ?>
        
                                    <div class="w-0.5 h-12
                                        <?= $index < $currentProgress
                                            ? 'bg-red-600'
                                            : 'bg-gray-300'; ?>">
                                    </div>
        
                                <?php endif; ?>
        
                            </div>
        
                            <!-- Timeline Details -->
                            <div class="pb-8">
        
                                <p class="font-semibold
                                    <?= $completed
                                        ? 'text-gray-900'
                                        : 'text-gray-400'; ?>">
        
                                    <?= htmlspecialchars($step['label']); ?>
        
                                </p>
        
                                <p class="text-sm mt-1
                                    <?= $completed
                                        ? 'text-gray-500'
                                        : 'text-gray-400'; ?>">
        
                                    <?= htmlspecialchars($step['description']); ?>
        
                                </p>
        
                                <?php if ($isCurrent): ?>
        
                                    <span class="inline-block mt-2 px-3 py-1
                                        text-xs font-semibold rounded-full
                                        bg-red-50 text-red-600">
        
                                        Current Status
        
                                    </span>
        
                                <?php endif; ?>
        
                            </div>
        
                        </div>
        
                    <?php endforeach; ?>
        
                </div>
        
            <?php endif; ?>
        
        </div>
        <!-- RETURN POLICY -->
        <div class="p-6 border-t">
        
            <h2 class="text-xl font-bold mb-4">
                Return Policy
            </h2>
        
            <?php if ($status === 'delivered'): ?>
        
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                    <p class="font-semibold text-green-700">
                        ✓ Order Delivered
                    </p>
                    <p class="text-sm text-gray-600 mt-1">
                        Please check the return eligibility of your product
                        before requesting a return.
                    </p>
                </div>
        
            <?php elseif ($status === 'returned'): ?>
        
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="font-semibold text-blue-700">
                        Return Already Initiated
                    </p>
                    <p class="text-sm text-gray-600 mt-1">
                        Your order has been marked as returned.
                    </p>
                </div>
        
            <?php elseif ($status === 'cancelled'): ?>
        
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <p class="font-semibold text-red-600">
                        Order Cancelled
                    </p>
                    <p class="text-sm text-gray-600 mt-1">
                        A return request is not applicable to a cancelled order.
                    </p>
                </div>
        
            <?php else: ?>
        
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <p class="font-semibold text-gray-800">
                        Return After Delivery
                    </p>
                    <p class="text-sm text-gray-600 mt-1">
                        Return eligibility will be available after delivery,
                        subject to the applicable product return policy.
                    </p>
                </div>
        
            <?php endif; ?>
        
            <div class="mt-5 space-y-4">
        
                <div class="flex gap-3">
                    <span class="text-xl">📦</span>
                    <div>
                        <p class="font-semibold text-gray-800">
                            Product Condition
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            Keep the product, packaging, accessories and invoice
                            available, as applicable to your product's policy.
                        </p>
                    </div>
                </div>
        
                <div class="flex gap-3"> 
                    <span class="text-xl">📅</span>
                    <div>
                        <p class="font-semibold text-gray-800">
                            Return Period
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            The eligible return period depends on the product's
                            return policy. Please check the product details.
                        </p>
                    </div>
                </div>
        
                <div class="flex gap-3">
                    <span class="text-xl">💰</span>
                    <div>
                        <p class="font-semibold text-gray-800">
                            Refund
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            Refund processing starts according to your return
                            and refund policy after the return is approved.
                        </p>
                    </div>
                </div>
        
            </div>
        
        </div>

        </div>

    </div>

</section>
<script>
function cancelOrder(orderId) {

    const confirmCancel = confirm(
        "Are you sure you want to cancel this order?"
    );

    if (!confirmCancel) {
        return;
    }

    fetch("cancel-order.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "order_id=" + encodeURIComponent(orderId)
    })
    .then(response => response.json())
    .then(data => {

        if (data.status) {

            alert(data.message);

            window.location.reload();

        } else {

            alert(data.message || "Unable to cancel order.");

        }

    })
    .catch(error => {

        console.error(error);

        alert("Something went wrong while cancelling the order.");

    });
}
</script>

<?php include '../footer.php'; ?>