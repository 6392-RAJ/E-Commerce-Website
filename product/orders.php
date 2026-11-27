<?php

include '../header.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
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


$statusFilter = isset($_GET['status'])
    ? trim($_GET['status'])
    : '';

$timeFilter = isset($_GET['time'])
    ? trim($_GET['time'])
    : '';

$search = isset($_GET['search'])
    ? trim($_GET['search'])
    : '';


$where = "WHERE o.user_id = ?";

$params = [$userId];
$types = "i";


if ($statusFilter !== '') {
    $allowedStatuses = [
        'on_the_way',
        'delivered',
        'cancelled',
        'returned',
        'pending'
    ];

    if (in_array($statusFilter, $allowedStatuses, true)) {

        $where .= " AND o.order_status = ?";

        $params[] = $statusFilter;

        $types .= "s";
    }
}

if ($timeFilter === '30days') {

    $where .= " AND o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";

} elseif ($timeFilter === '2026') {

    $where .= " AND YEAR(o.created_at) = 2026";

} elseif ($timeFilter === '2025') {

    $where .= " AND YEAR(o.created_at) = 2025";

} elseif ($timeFilter === 'older') {

    $where .= " AND YEAR(o.created_at) < 2025";
}


if ($search !== '') {

    $where .= " AND (
        o.order_number LIKE ?
        OR EXISTS (
            SELECT 1
            FROM order_items oi_search
            WHERE oi_search.order_id = o.id
            AND oi_search.product_name LIKE ?
        )
    )";

    $searchValue = '%' . $search . '%';

    $params[] = $searchValue;
    $params[] = $searchValue;

    $types .= "ss";
}


$sql = "SELECT
        o.id,
        o.order_number,
        o.total_amount,
        o.payment_status,
        o.order_status,
        o.created_at
    FROM orders o
    $where
    ORDER BY o.id DESC";


$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Order query failed: " . mysqli_error($conn));
}

$bindParams = [];
$bindParams[] = $types;

foreach ($params as $key => $value) {
    $bindParams[] = &$params[$key];
}

call_user_func_array(
    [$stmt, 'bind_param'],
    $bindParams
);

if (!mysqli_stmt_execute($stmt)) {
    die("Order execute failed: " . mysqli_stmt_error($stmt));
}

$result = mysqli_stmt_get_result($stmt);

$orders = [];

while ($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
}

mysqli_stmt_close($stmt);

$countSql = "SELECT COUNT(*) AS total_orders
    FROM orders o
    WHERE o.user_id = ?";

$countStmt = mysqli_prepare($conn, $countSql);

mysqli_stmt_bind_param($countStmt,"i",$userId);

mysqli_stmt_execute($countStmt);

$countResult =
    mysqli_stmt_get_result($countStmt);

$countRow =
    mysqli_fetch_assoc($countResult);

$totalOrders =
    (int)$countRow['total_orders'];

mysqli_stmt_close($countStmt);


function getOrderStatusText($status)
{
    switch ($status) {

        case 'delivered':
            return 'Delivered';

        case 'on_the_way':
            return 'On the way';

        case 'cancelled':
            return 'Cancelled';

        case 'returned':
            return 'Returned';

        case 'pending':
            return 'Order Placed';

        default:return ucfirst(
                str_replace('_', ' ', $status));
    }
}

function getOrderStatusColor($status)
{
    switch ($status) {

        case 'delivered':
            return 'green';

        case 'on_the_way':
            return 'orange';

        case 'cancelled':
            return 'red';

        case 'returned':
            return 'purple';

        default:
            return 'gray';
    }
}

?>

<style>

    .orders-page {
        background: #f7f7f7;
        min-height: 70vh;
    }


    .orders-search-box {
        background: #ffffff;
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        overflow: hidden;
    }


    .orders-search-input {
        width: 100%;
        height: 54px;
        border: 0;
        outline: none;
        padding: 0 18px;
        font-size: 15px;
    }


    .orders-search-button {
        height: 54px;
        padding: 0 25px;
        background: #dc2626;
        color: #ffffff;
        border: 0;
        font-weight: 600;
        transition: 0.2s;
    }


    .orders-search-button:hover {
        background: #b91c1c;
    }




    .order-filter-box {
        background: #ffffff;
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        overflow: hidden;
    }


    .filter-title {
        font-size: 20px;
        font-weight: 700;
        padding: 18px;
        border-bottom: 1px solid #eeeeee;
    }


    .filter-section {
        padding: 18px;
        border-bottom: 1px solid #eeeeee;
    }


    .filter-heading {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 15px;
        color: #333333;
    }


    .filter-option {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        cursor: pointer;
        font-size: 14px;
        color: #444444;
    }


    .filter-option:last-child {
        margin-bottom: 0;
    }


    .filter-option input {
        width: 18px;
        height: 18px;
        accent-color: #dc2626;
        cursor: pointer;
    }


    .order-card {
        background: #ffffff;
        border: 1px solid #dedede;
        border-radius: 8px;
        margin-bottom: 12px;
        padding: 20px;
        transition: 0.2s;
    }


    .order-card:hover {
        border-color: #cccccc;
        box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    }

    .order-product-image {
        width: 110px;
        height: 110px;
        object-fit: contain;
        background: #fafafa;
        border-radius: 6px;
        padding: 8px;
    }

    .status-dot {
        width: 11px;
        height: 11px;
        display: inline-block;
        border-radius: 50%;
        margin-right: 10px;
    }


    .status-green {
        background: #16a34a;
    }


    .status-orange {
        background: #f59e0b;
    }


    .status-red {
        background: #ef4444;
    }


    .status-purple {
        background: #9333ea;
    }


    .status-gray {
        background: #6b7280;
    }


    .status-text {
        font-weight: 700;
        font-size: 16px;
    }

    .view-order-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 12px;
        color: #dc2626;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }


    .view-order-btn:hover {
        color: #991b1b;
    }
    .empty-orders {
        background: #ffffff;
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        padding: 70px 20px;
        text-align: center;
    }


    .empty-orders-icon {
        width: 75px;
        height: 75px;
        margin: 0 auto 20px;
        border-radius: 50%;
        background: #fee2e2;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    @media(max-width: 768px) {

        .order-card {
            padding: 14px;
        }

        .order-product-image {
            width: 85px;
            height: 85px;
        }

        .order-product-name {
            font-size: 14px !important;
        }

        .order-price {
            font-size: 16px !important;
        }

        .status-text {
            font-size: 14px;
        }

    }

</style>


<section class="orders-page py-8">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">


        <div class="mb-6 text-sm text-gray-500">

            <a
                href="<?= BASE_WEBSITE_URL; ?>"
                class="hover:text-red-600"
            >
                Home
            </a>

            <span class="mx-2">›</span>

            <span>
                My Account
            </span>

            <span class="mx-2">›</span>

            <span class="text-gray-700">
                My Orders
            </span>

        </div>

        <div class="flex items-center justify-between mb-6">

            <div>

                <h1 class="text-3xl font-bold text-gray-900">
                    My Orders
                    <span class="text-red-600">
                        (<?= $totalOrders; ?>)
                    </span>
                </h1>

                <p class="text-gray-500 mt-1">
                    View and track all your orders
                </p>

            </div>

        </div>


        <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-5">

            <aside>

                <div class="order-filter-box">

                    <div class="filter-title">
                        Filters
                    </div>


                    <!-- STATUS -->

                    <div class="filter-section">

                        <div class="filter-heading">
                            Order Status
                        </div>


                        <label class="filter-option">

                            <input
                                type="radio"
                                name="status"
                                value="on_the_way"
                                <?= $statusFilter === 'on_the_way' ? 'checked' : ''; ?>
                                onchange="applyFilters()"
                            >

                            <span>
                                On the way
                            </span>

                        </label>


                        <label class="filter-option">

                            <input
                                type="radio"
                                name="status"
                                value="delivered"
                                <?= $statusFilter === 'delivered' ? 'checked' : ''; ?>
                                onchange="applyFilters()"
                            >

                            <span>
                                Delivered
                            </span>

                        </label>


                        <label class="filter-option">

                            <input
                                type="radio"
                                name="status"
                                value="cancelled"
                                <?= $statusFilter === 'cancelled' ? 'checked' : ''; ?>
                                onchange="applyFilters()"
                            >

                            <span>
                                Cancelled
                            </span>

                        </label>


                        <label class="filter-option">

                            <input
                                type="radio"
                                name="status"
                                value="returned"
                                <?= $statusFilter === 'returned' ? 'checked' : ''; ?>
                                onchange="applyFilters()"
                            >

                            <span>
                                Returned
                            </span>

                        </label>


                        <label class="filter-option">

                            <input
                                type="radio"
                                name="status"
                                value=""
                                <?= $statusFilter === '' ? 'checked' : ''; ?>
                                onchange="applyFilters()"
                            >

                            <span>
                                All Orders
                            </span>

                        </label>

                    </div>



                    <!-- ORDER TIME -->

                    <div class="filter-section">

                        <div class="filter-heading">
                            Order Time
                        </div>


                        <label class="filter-option">

                            <input
                                type="radio"
                                name="time"
                                value="30days"
                                <?= $timeFilter === '30days' ? 'checked' : ''; ?>
                                onchange="applyFilters()"
                            >

                            <span>
                                Last 30 days
                            </span>

                        </label>


                        <label class="filter-option">

                            <input
                                type="radio"
                                name="time"
                                value="2026"
                                <?= $timeFilter === '2026' ? 'checked' : ''; ?>
                                onchange="applyFilters()"
                            >

                            <span>
                                2026
                            </span>

                        </label>


                        <label class="filter-option">

                            <input
                                type="radio"
                                name="time"
                                value="2025"
                                <?= $timeFilter === '2025' ? 'checked' : ''; ?>
                                onchange="applyFilters()"
                            >

                            <span>
                                2025
                            </span>

                        </label>


                        <label class="filter-option">

                            <input
                                type="radio"
                                name="time"
                                value="older"
                                <?= $timeFilter === 'older' ? 'checked' : ''; ?>
                                onchange="applyFilters()"
                            >

                            <span>
                                Older
                            </span>

                        </label>


                        <label class="filter-option">

                            <input
                                type="radio"
                                name="time"
                                value=""
                                <?= $timeFilter === '' ? 'checked' : ''; ?>
                                onchange="applyFilters()"
                            >

                            <span>
                                All Time
                            </span>

                        </label>

                    </div>

                </div>

            </aside>


            <div>


                <!-- SEARCH -->

                <form
                    method="GET"
                    class="orders-search-box flex mb-5"
                >

                    <input
                        type="text"
                        name="search"
                        value="<?= htmlspecialchars($search); ?>"
                        class="orders-search-input"
                        placeholder="Search your orders here"
                    >


                    <?php if ($statusFilter !== '') { ?>

                        <input
                            type="hidden"
                            name="status"
                            value="<?= htmlspecialchars($statusFilter); ?>"
                        >

                    <?php } ?>


                    <?php if ($timeFilter !== '') { ?>

                        <input
                            type="hidden"
                            name="time"
                            value="<?= htmlspecialchars($timeFilter); ?>"
                        >

                    <?php } ?>


                    <button type="submit"
                        class="orders-search-button flex items-center gap-2">

                        <span class="material-symbols-outlined">
                            search
                        </span>

                        Search

                    </button>

                </form>



                <!-- ORDER COUNT -->

                <div class="mb-4 text-sm text-gray-500">

                    Showing
                    <strong class="text-gray-900">
                        <?= count($orders); ?>
                    </strong>

                    of

                    <strong class="text-gray-900">
                        <?= $totalOrders; ?>
                    </strong>

                    orders

                </div>
                
                <?php if (empty($orders)) { ?>

                    <div class="empty-orders">
                
                        <div class="empty-orders-icon">
                            <span
                                class="material-symbols-outlined text-red-600 text-4xl"
                            >
                                <?= $search !== '' ? 'search_off' : 'shopping_bag'; ?>
                            </span>
                        </div>
                
                        <?php if ($search !== '') { ?>
                
                            <h2 class="text-xl font-semibold mb-2">
                                No Record Found
                            </h2>
                
                            <p class="text-gray-500 mb-6">
                                No order found for
                                <strong>
                                    "<?= htmlspecialchars($search); ?>"
                                </strong>
                            </p>
                
                        <?php } else { ?>
                
                            <h2 class="text-xl font-semibold mb-2">
                                No Orders Found
                            </h2>
                
                            <p class="text-gray-500 mb-6">
                                We couldn't find any orders matching your selection.
                            </p>
                
                        <?php } ?>
                
                        <a
                            href="<?= BASE_WEBSITE_URL; ?>"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700"
                        >
                            Continue Shopping
                
                            <span class="material-symbols-outlined">
                                arrow_forward
                            </span>
                        </a>
                
                    </div>


                <?php } else { ?>


                    <?php foreach ($orders as $order) { ?>


                        <?php

                        $orderId =(int)$order['id'];
                       

                        $itemSql = "SELECT
                                product_id,
                                product_name,
                                product_image,
                                quantity,
                                price
                            FROM order_items
                            WHERE order_id = ?
                            ORDER BY id ASC";
                     

                        $itemStmt =mysqli_prepare($conn,$itemSql);
                        mysqli_stmt_bind_param($itemStmt,"i",$orderId);
                        mysqli_stmt_execute($itemStmt);

                        $itemResult =mysqli_stmt_get_result($itemStmt);
                        $items = [];

                        while ($item =mysqli_fetch_assoc($itemResult)) {
                            $items[] = $item;

                        }


                        mysqli_stmt_close($itemStmt);


                        $firstItem =$items[0] ?? null;

                        $itemCount = 0;


                        foreach ($items as $item) {

                            $itemCount +=(int)$item['quantity'];

                        }


                        $status =$order['order_status'];
                        $statusText =getOrderStatusText($status);
                        $statusColor =getOrderStatusColor($status);


                        $orderDate = date('M d, Y H:i:s', strtotime($order['created_at']));


                        ?>

                        <div class="order-card">


                            <div class="flex flex-col md:flex-row gap-5">


                                <!-- PRODUCT IMAGE -->

                                <div class="flex-shrink-0">

                                    <?php if ($firstItem &&
                                        !empty($firstItem['product_image'])) { ?>

                                        <img
                                            src="<?= BASE_URL; ?>products/<?= htmlspecialchars($firstItem['product_image']); ?>"
                                            alt="<?= htmlspecialchars($firstItem['product_name']); ?>"
                                            class="order-product-image"
                                        >

                                    <?php } else { ?>

                                        <div
                                            class="order-product-image flex items-center justify-center"
                                        >

                                            <span class="material-symbols-outlined text-gray-400 text-4xl">
                                                image
                                            </span>

                                        </div>

                                    <?php } ?>


                                    <?php if ($itemCount > 1) { ?>

                                        <div class="text-xs text-center mt-2 text-gray-500">

                                            <?= $itemCount; ?>

                                            Items

                                        </div>

                                    <?php } ?>

                                </div>



                                <!-- PRODUCT DETAILS -->

                                <div class="flex-1 min-w-0">


                                    <?php if ($firstItem) { ?>

                                        <h2
                                            class="order-product-name text-lg font-semibold text-gray-900"
                                        >

                                            <?= htmlspecialchars(
                                                $firstItem['product_name']
                                            ); ?>

                                        </h2>


                                        <p class="text-sm text-gray-500 mt-2">

                                            <?= $itemCount; ?>

                                            <?= $itemCount == 1 ? 'Item' : 'Items'; ?>

                                        </p>


                                        <?php if ($itemCount > 1) { ?>

                                            <p class="text-xs text-gray-400 mt-1">

                                                +

                                                <?= $itemCount - 1; ?>

                                                more item<?= ($itemCount - 1) > 1 ? 's' : ''; ?>

                                            </p>

                                        <?php } ?>


                                    <?php } else { ?>

                                        <h2 class="text-lg font-semibold">
                                            Order #<?= htmlspecialchars($order['order_number']); ?>
                                        </h2>

                                    <?php } ?>


                                    <!-- ORDER NUMBER -->

                                    <p class="text-xs text-gray-400 mt-3">

                                        Order ID:
                                        <?= htmlspecialchars(
                                            $order['order_number']
                                        ); ?>

                                    </p>


                                    <!-- VIEW ORDER -->

                                    <a
                                        href="order-details.php?order_id=<?= $orderId; ?>"
                                        class="view-order-btn"
                                    >

                                        View Order

                                        <span class="material-symbols-outlined text-[18px]">
                                            arrow_forward
                                        </span>

                                    </a>

                                </div>



                                <!-- PRICE -->

                                <div class="md:w-32 flex-shrink-0">

                                    <div
                                        class="order-price text-lg font-bold text-gray-900"
                                    >

                                        ₹<?= number_format(
                                            (float)$order['total_amount'],
                                            2
                                        ); ?>

                                    </div>

                                </div>



                                <!-- STATUS -->

                                <div class="md:w-64 flex-shrink-0">


                                    <div class="flex items-center">

                                        <span
                                            class="status-dot status-<?= $statusColor; ?>"
                                        ></span>


                                        <span class="status-text">

                                            <?= htmlspecialchars(
                                                $statusText
                                            ); ?>

                                        </span>

                                    </div>


                                    <p class="text-sm text-gray-500 mt-1">

                                        <?= $orderDate; ?>

                                    </p>


                                    <p class="text-sm text-gray-600 mt-3">

                                        <?php

                                        if ($status === 'delivered') {

                                            echo "Your item has been delivered.";

                                        } elseif ($status === 'on_the_way') {

                                            echo "Your item is on the way.";

                                        } elseif ($status === 'cancelled') {

                                            echo "Your order has been cancelled.";

                                        } elseif ($status === 'returned') {

                                            echo "Your item has been returned.";

                                        } else {

                                            echo "Your order has been placed successfully.";

                                        }

                                        ?>

                                    </p>


                                </div>


                            </div>


                        </div>


                    <?php } ?>


                <?php } ?>


            </div>

        </div>

    </div>

</section>


<script>

function applyFilters() {

    const status = document.querySelector(
        'input[name="status"]:checked'
    );

    const time = document.querySelector(
        'input[name="time"]:checked'
    );

    const searchInput = document.querySelector(
        'input[name="search"]'
    );

    const params = new URLSearchParams();

    // Search
    if (
        searchInput &&
        searchInput.value.trim() !== ''
    ) {
        params.set(
            'search',
            searchInput.value.trim()
        );
    }

    // Status
    if (
        status &&
        status.value !== ''
    ) {
        params.set(
            'status',
            status.value
        );
    }

    // Time
    if (
        time &&
        time.value !== ''
    ) {
        params.set(
            'time',
            time.value
        );
    }

    window.location.href =
        'orders.php?' +
        params.toString();
}

</script>


<?php include '../footer.php'; ?>