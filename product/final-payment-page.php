<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../db.php";

$session_id = session_id();

$checkoutSummary = $_SESSION['checkout_summary'] ?? null;

if (!$checkoutSummary) {
    header("Location: address-checkout.php");
    exit;
}

$cartTotal    = (float) $checkoutSummary['subtotal'];
$cartGstTotal = (float) $checkoutSummary['gst'];
$deliveryFee  = (float) $checkoutSummary['delivery_fee'];
$grandTotal   = (float) $checkoutSummary['grand_total'];



$cartProducts = [];
$cartTotal    = 0;

$sql = "SELECT c.id AS cart_id, c.product_id, c.quantity AS cart_quantity, p.name, p.price FROM cart c
    INNER JOIN products p ON p.id = c.product_id
    WHERE c.session_id = ? AND p.status = 1
    ORDER BY c.id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $session_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result)) {
    $price    = (float) $row['price'];
    $quantity = max(1, (int) $row['cart_quantity']);
    $subtotal = $price * $quantity;

    $row['cart_quantity'] = $quantity;
    $row['subtotal']      = $subtotal;

    $cartProducts[] = $row;
    $cartTotal     += $subtotal;
}
mysqli_stmt_close($stmt);

if (empty($cartProducts)) {
    header("Location: cart.php");
    exit;
}
        
$deliveryFee = $cartTotal >= 999 ? 0 : 0;
$grandTotal  = $cartTotal + $deliveryFee + $cartGstTotal;


include '../header.php';

?>

<style>
/* CORPORATE PAYMENT UI */
.pay-page{
    background:#f6f8fb;
    min-height:100vh;
    color:#111827;
}

.pay-heading{
    font-size:clamp(26px,3vw,34px);
    line-height:1.15;
    font-weight:800;
    letter-spacing:-.025em;
    color:#111827;
}

.pay-heading span{ color:#dc2626; }

.pay-shell{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:18px;
    align-items:stretch;
    grid-auto-rows:1fr;
}

.pay-panel{
    width:100%;
    height:100%;
    min-height:500px;
    background:#fff;
    border:1px solid #e2e8f0;
    border-radius:16px;
    box-shadow:0 4px 18px rgba(15,23,42,.055);
    overflow:hidden;
}

/* left: payment methods */
.method-list{ padding:0; }

.method-list-title{
    padding:20px 20px 13px;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.12em;
    color:#64748b;
    border-bottom:1px solid #eef2f7;
}

.method-item{
    display:flex;
    align-items:center;
    gap:12px;
    min-height:70px;
    padding:14px 18px;
    cursor:pointer;
    border-left:3px solid transparent;
    border-bottom:1px solid #eef2f7;
    transition:background .18s ease,border-color .18s ease;
}

.method-item:hover{ background:#f8fafc; }
.method-item:last-child{ border-bottom:0; }

.method-item.active{
    background:#fff7f7;
    border-left-color:#dc2626;
}

.method-icon{
    width:34px;
    height:34px;
    border-radius:9px;
    background:#fef2f2;
    color:#dc2626;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.method-name{
    font-size:13px;
    line-height:1.25;
    font-weight:750;
    color:#111827;
}

.method-desc{
    font-size:11px;
    line-height:1.35;
    color:#64748b;
    margin-top:3px;
}

.method-caret{
    margin-left:auto;
    color:#94a3b8;
    transition:transform .2s ease,color .2s ease;
}

.method-item.active .method-caret{
    transform:rotate(180deg);
    color:#dc2626;
}

/* middle: QR panel  */
.mid-panel{
    min-height:500px;
    padding:32px 28px 28px;
    display:flex;
    align-items:center;
    justify-content:center;
}

#upiPanel{
    width:100%;
    text-align:center;
}

.mid-title{
    font-size:18px;
    line-height:1.3;
    font-weight:800;
    color:#0f172a;
}

.qr-amount-label{
    margin-top:14px;
    text-align:center;
    font-size:10px;
    font-weight:800;
    letter-spacing:.16em;
    color:#94a3b8;
}

.qr-amount{
    margin-top:4px;
    text-align:center;
    font-size:25px;
    line-height:1.2;
    font-weight:850;
    color:#0f172a;
    letter-spacing:-.02em;
}

.qr-box {
    position: relative;
    width: 330px;
    height: 330px;
    margin: 18px auto 0;

    border: 1px solid #e5e7eb;
    border-radius: 18px;

    background: #fff;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08);

    overflow: hidden;
}

/* Razorpay image */
#razorpayQrImage {
    position: absolute;

    /* image ko zoom karo */
    width: 298px !important;
    height: auto !important;

    max-width: none !important;

    /*
     * QR area ko center me lane ke liye
     */
    left: 50%;
    top: -200px;

    transform: translateX(-50%);

    display: block;
}

.qr-box svg{
    width:100%;
    height:100%;
    display:block;
}

.qr-note{
    max-width:420px;
    margin:10px auto 0;
    text-align:center;
    font-size:11px;
    line-height:1.45;
    color:#94a3b8;
}

.qr-timer{
    margin-top:13px;
    text-align:center;
    font-size:12px;
    font-weight:750;
    color:#dc2626;
}

.cod-review{
    width:100%;
    max-width:440px;
    text-align:left;
    display:none;
    flex-direction:column;
    justify-content:center;
    margin:auto;
}

.cod-review-title{
    font-size:18px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:6px;
}

.cod-review-sub{
    font-size:13px;
    line-height:1.5;
    color:#64748b;
    margin-bottom:20px;
}

.cod-place-btn{
    width:100%;
    min-height:48px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    border-radius:9px;
    font-size:13px;
    font-weight:800;
    border:none;
    color:#fff;
    background:#dc2626;
    cursor:pointer;
    text-decoration:none;
    box-shadow:0 4px 12px rgba(220,38,38,.18);
}

/* ---- right: price breakup ---- */
.price-panel{
    padding:24px;
    display:flex;
    flex-direction:column;
}

.price-title{
    font-size:14px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:13px;
}

.price-row{
    display:flex;
    justify-content:space-between;
    gap:12px;
    font-size:12px;
    color:#64748b;
    padding:7px 0;
}

.price-row strong{
    color:#1e293b;
    font-weight:700;
}

.price-row.free strong{ color:#059669; }

.price-total{
    display:flex;
    justify-content:space-between;
    gap:12px;
    margin-top:9px;
    padding-top:13px;
    border-top:1px solid #e5e7eb;
    font-size:16px;
    font-weight:800;
    color:#0f172a;
}

.price-total span:last-child{ color:#dc2626; }

.price-items{
    margin-top:15px;
    padding-top:12px;
    border-top:1px dashed #dbe2ea;
}

.price-item-row{
    display:flex;
    justify-content:space-between;
    gap:12px;
    font-size:11px;
    line-height:1.45;
    color:#64748b;
    padding:4px 0;
}

.price-item-row span:first-child{
    min-width:0;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.secure-badge{
    display:flex;
    align-items:center;
    gap:5px;
    font-size:11px;
    font-weight:700;
    color:#64748b;
}

@media (max-width:991px){
    .pay-shell{
        grid-template-columns:1fr;
        grid-auto-rows:auto;
    }

    .pay-panel{
        min-height:0;
        height:auto;
    }

    .mid-panel{ min-height:400px; }
}

@media (max-width:640px){

    .pay-heading {
        font-size:27px;
    }

    .mid-panel {
        padding:24px 18px;
    }

    .qr-box {
        width:300px;
        height:300px;
        max-width:100%;
    }

    #razorpayQrImage {
        width:510px !important;
        top:-137px;
    }
}
</style>

<main class="pay-page mt-14 md:mt-16">

    <div class="w-full border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8 flex items-center justify-between">

            <div class="flex items-center gap-2 text-sm">

                <a href="/test_holographic/"
                    class="text-gray-500 hover:text-red-600">
                    Home
                </a>

                <span class="material-symbols-outlined text-[18px] text-gray-400">
                    chevron_right
                </span>

                <a href="cart.php" class="text-gray-500 hover:text-red-600">
                    Cart
                </a>

                <span class="material-symbols-outlined text-[18px] text-gray-400">
                    chevron_right
                </span>

                <span class="font-semibold text-gray-900">
                    Complete Payment
                </span>

            </div>

            <div class="secure-badge">
                <span class="material-symbols-outlined text-[16px]">lock</span>
                100% Secure
            </div>

        </div>
    </div>

    <section class="py-7 sm:py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- TITLE -->

            <div class="mb-5">

                <span class="text-xs font-bold uppercase tracking-[0.3em] text-red-600">
                    Almost There
                </span>

                <h1 class="pay-heading mt-2">
                    Complete Your <span>Payment</span>
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Choose a payment method to confirm your order.
                </p>

            </div>

            <div class="pay-shell">

                <!-- LEFT: METHODS -->
                <div class="pay-panel method-list">

                <div class="method-list-title">Payment Method</div>
            
                <!-- UPI QR -->
                <div class="method-item active"
                     onclick="selectMethod('upi', this)">
                    <div class="method-icon">
                        <span class="material-symbols-outlined text-[18px]">
                            qr_code_2
                        </span>
                    </div>
            
                    <div>
                        <div class="method-name">UPI QR</div>
                        <div class="method-desc">
                            Scan with PhonePe, GPay, Paytm
                        </div>
                    </div>
            
                    <span class="material-symbols-outlined method-caret">
                        expand_more
                    </span>
                </div>
            
            
                <!-- UPI ID -->
                <div class="method-item"
                     onclick="selectMethod('upi_id', this)">
                    <div class="method-icon">
                        <span class="material-symbols-outlined text-[18px]">
                            account_balance_wallet
                        </span>
                    </div>
            
                    <div>
                        <div class="method-name">UPI ID</div>
                        <div class="method-desc">
                            Enter your UPI ID and pay
                        </div>
                    </div>
            
                    <span class="material-symbols-outlined method-caret">
                        expand_more
                    </span>
                </div>
            
            
                <!-- COD -->
                <!--<div class="method-item"-->
                <!--     onclick="selectMethod('cod', this)">-->
                <!--    <div class="method-icon">-->
                <!--        <span class="material-symbols-outlined text-[18px]">-->
                <!--            payments-->
                <!--        </span>-->
                <!--    </div>-->
            
                <!--    <div>-->
                <!--        <div class="method-name">Cash on Delivery</div>-->
                <!--        <div class="method-desc">-->
                <!--            Pay when your order is delivered-->
                <!--        </div>-->
                <!--    </div>-->
            
                <!--    <span class="method-caret">›</span>-->
                <!--</div>-->
            
            </div>

                <!-- MIDDLE: DYNAMIC PANEL -->
                <div class="pay-panel mid-panel">

                    <!-- UPI QR VIEW -->
                   <div id="upiPanel">

                        <div class="mid-title">
                            Secure Online Payment
                        </div>
                    
                        <div class="qr-amount-label">
                            AMOUNT
                        </div>
                    
                        <div class="qr-amount">
                            ₹<?= number_format($grandTotal, 2); ?>
                        </div>
                        
                        <div class="qr-box" id="razorpayQrBox">
                        
                            <div id="qrLoading">
                                <span class="material-symbols-outlined animate-spin"
                                      style="font-size:32px;color:#dc2626;">
                                    progress_activity
                                </span>
                        
                                <div style="margin-top:8px;font-size:12px;color:#64748b;">
                                    Creating secure QR...
                                </div>
                            </div>
                        
                            <img
                                id="razorpayQrImage"
                                src=""
                                alt="Razorpay UPI QR Code">
                        
                        </div>
                        
                        <div class="qr-note">
                            Scan this QR code using PhonePe, Google Pay,
                            Paytm or any UPI app.
                        </div>
                        
                        <div class="qr-timer" id="qrTimer">
                            QR expires in 5:00
                        </div>
                        
                        <div
                            id="qrStatus"
                            style="
                                margin-top:12px;
                                font-size:18px;
                                font-weight:700;
                                color:#64748b;
                            "
                        >
                            Waiting for payment...
                        </div>
                    
                    </div>
                    <!-- UPI ID VIEW -->
                    <div id="upiIdPanel" class="cod-review">
                    
                        <div class="cod-review-title">
                            Pay using UPI ID
                        </div>
                    
                        <div class="cod-review-sub">
                            Enter your UPI ID such as
                            example@oksbi, example@ybl or example@upi.
                        </div>
                    
                        <input
                            type="text"
                            id="upiId"
                            name="upi_id"
                            placeholder="Enter UPI ID"
                            autocomplete="off"
                            style="
                                width:100%;
                                height:48px;
                                border:1px solid #d1d5db;
                                border-radius:9px;
                                padding:0 14px;
                                font-size:14px;
                                outline:none;
                            "
                        >
                    
                        <button
                            type="button"
                            class="cod-place-btn"
                            onclick="payUsingUpiId()"
                            style="margin-top:12px;"
                             id="upiPayButton"
                        >
                            <span class="material-symbols-outlined">
                                lock
                            </span>
                    
                            Pay ₹<?= number_format($grandTotal, 2); ?>
                        </button>
                    
                        <div
                            id="upiIdStatus"
                            style="
                                margin-top:12px;
                                font-size:12px;
                                color:#64748b;
                                text-align:center;
                            "
                        ></div>
                    
                    </div>

                    <!-- COD VIEW -->
                    <div id="codPanel" class="cod-review">
                        <div class="cod-review-title">Cash on Delivery</div>
                        <div class="cod-review-sub">
                            Pay ₹<?= number_format($grandTotal, 2); ?> in cash when your order is delivered.
                        </div>
                        <button
                            type="button"
                            class="cod-place-btn"
                            onclick="placeCodOrder()">
                        
                            <span class="material-symbols-outlined">
                                check_circle
                            </span>
                        
                            Place Order
                        </button>
                    </div>

                </div>

                <!-- RIGHT: PRICE BREAKUP -->
                <div class="pay-panel price-panel">

                    <div class="price-title">Price Details</div>

                        <div class="price-row">
                            <span>Item Subtotal</span>
                            <strong>
                                ₹<?= number_format($cartTotal, 2); ?>
                            </strong>
                        </div>
                        
                        <div class="price-row">
                            <span>GST</span>
                            <strong>
                                ₹<?= number_format($cartGstTotal, 2); ?>
                            </strong>
                        </div>
                        
                        <div class="price-row <?= $deliveryFee == 0 ? 'free' : '' ?>">
                            <span>Delivery Fee</span>
                            <strong>
                                <?= $deliveryFee == 0
                                    ? 'FREE'
                                    : '₹' . number_format($deliveryFee, 2); ?>
                            </strong>
                        </div>
                        
                        <div class="price-total">
                            <span>Total Amount</span>
                            <span>
                                ₹<?= number_format($grandTotal, 2); ?>
                            </span>
                        </div>

                </div>

            </div>

        </div>
    </section>

</main>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>

function selectMethod(method, el) {

    document.querySelectorAll('.method-item')
        .forEach(m => m.classList.remove('active'));

    el.classList.add('active');

    document.getElementById('upiPanel').style.display =
        method === 'upi' ? 'block' : 'none';

    document.getElementById('upiIdPanel').style.display =
        method === 'upi_id' ? 'flex' : 'none';

    document.getElementById('codPanel').style.display =
        method === 'cod' ? 'flex' : 'none';
}

</script>
<script>

document.addEventListener('DOMContentLoaded', function () {
    createRazorpayQR();
});

function createRazorpayQR() {

    const qrImage =
        document.getElementById('razorpayQrImage');

    const qrLoading =
        document.getElementById('qrLoading');

    const qrStatus =
        document.getElementById('qrStatus');


    fetch('../product/razorpay-create-qr.php', {

        method: 'POST',

        headers: {
            'Content-Type': 'application/json'
        }

    })

    .then(response => response.json())

    .then(data => {

        if (!data.status) {

            throw new Error(
                data.message ||
                'Unable to create QR code.'
            );

        }



        qrImage.src =
            data.image_url;

        qrImage.style.display =
            'block';

        qrLoading.style.display =
            'none';


        qrStatus.innerHTML =
            'Waiting for payment of ₹' +
            data.amount_display;


        startQrTimer(5 * 60);


        checkQrPayment();

    })

    .catch(error => {

        console.error(error);

        qrLoading.innerHTML = `
            <div style="
                color:#dc2626;
                font-size:13px;
                font-weight:700;
                text-align:center;
            ">
                Unable to create QR code.
            </div>

            <button
                type="button"
                onclick="createRazorpayQR()"
                style="
                    margin-top:10px;
                    padding:8px 14px;
                    background:#dc2626;
                    color:white;
                    border:none;
                    border-radius:7px;
                    cursor:pointer;
                    font-size:12px;
                    font-weight:700;
                "
            >
                Try Again
            </button>
        `;

    });

}


function startQrTimer(seconds) {

    const timer =
        document.getElementById('qrTimer');

    let remaining =
        seconds;


    const interval =
        setInterval(function () {

            const minutes =
                Math.floor(remaining / 60);

            const secs =
                remaining % 60;


            timer.innerHTML =
                'QR expires in ' +
                String(minutes).padStart(2, '0') +
                ':' +
                String(secs).padStart(2, '0');


            remaining--;


            if (remaining < 0) {

                clearInterval(interval);

                timer.innerHTML =
                    'QR expired';

                timer.style.color =
                    '#dc2626';

            }

        }, 1000);

}

function checkQrPayment() {

    fetch('../product/razorpay-check-qr-payment.php', {

        method: 'POST',

        headers: {
            'Content-Type': 'application/json'
        }

    })

    .then(response => response.json())

    .then(data => {

        console.log('QR payment status:', data);


        // if (data.status === true) {

        //     document.getElementById('qrStatus').innerHTML =
        //         'Payment received. Verifying...';


        //     window.location.href =
        //         'payment-success.php';

        //     return;
        // }
        if (data.status === true && data.paid === true) {

            document.getElementById('qrStatus').innerHTML =
                '✓ Payment verified. Order confirmed.';
        
            window.location.href =
                'payment-success.php?order_id=' +
                encodeURIComponent(data.order_id);
        
            return;
        }


        setTimeout(checkQrPayment,2000);

    })

    .catch(error => {

        console.error(
            'QR payment check error:',
            error
        );


        setTimeout(checkQrPayment,5000);

    });

}

function payUsingUpiId() {

    const upiInput =
        document.getElementById('upiId');

    const statusElement =
        document.getElementById('upiIdStatus');

    const button =
        document.getElementById('upiPayButton');


    if (!upiInput) {

        alert('UPI ID field not found.');

        return;
    }


    const upiId =
        upiInput.value.trim();


    if (!upiId) {

        alert('Please enter your UPI ID.');

        upiInput.focus();

        return;
    }


    const upiPattern =
        /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+$/;


    if (!upiPattern.test(upiId)) {

        alert('Please enter a valid UPI ID.');

        upiInput.focus();

        return;
    }


    if (button) {

        button.disabled = true;

        button.innerHTML = `
            <span class="material-symbols-outlined animate-spin">
                progress_activity
            </span>
            Processing...
        `;
    }


    if (statusElement) {

        statusElement.innerHTML =
            'Creating secure payment...';

        statusElement.style.color =
            '#64748b';
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE RAZORPAY ORDER
    |--------------------------------------------------------------------------
    */

    fetch('../product/razorpay-create-upi-payment.php', {

        method: 'POST',

        headers: {
            'Content-Type':
                'application/x-www-form-urlencoded'
        },

        body: new URLSearchParams({

            upi_id: upiId

        })

    })


    .then(response => response.json())


    .then(data => {

        console.log(
            'Razorpay Order:',
            data
        );


        if (!data.status) {

            throw new Error(
                data.message ||
                'Unable to create payment.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | RAZORPAY CHECKOUT
        |--------------------------------------------------------------------------
        */

        const options = {

            key: data.key_id,

            amount: data.amount,

            currency: data.currency,

            name: 'Bajaj Holographics',

            description:
                'Bajaj Holographics Order',

            order_id:
                data.order_id,


            notes: {

                upi_id: upiId

            },


            theme: {

                color: '#dc2626'

            },


            handler: function(response) {

                console.log(
                    'Payment Response:',
                    response
                );


                if (statusElement) {

                    statusElement.innerHTML =
                        'Payment successful. Verifying...';

                    statusElement.style.color =
                        '#059669';
                }


                verifyPayment(response);

            },


            modal: {

                ondismiss: function() {

                    if (button) {

                        button.disabled = false;

                        button.innerHTML = `
                            <span class="material-symbols-outlined">
                                lock
                            </span>
                            Pay ₹<?= number_format($grandTotal, 2); ?>
                        `;
                    }


                    if (statusElement) {

                        statusElement.innerHTML =
                            'Payment cancelled.';

                        statusElement.style.color =
                            '#dc2626';
                    }

                }

            }

        };


        const razorpay =
            new Razorpay(options);


        razorpay.on(
            'payment.failed',
            function(response) {

                console.error(
                    'Payment failed:',
                    response.error
                );


                if (statusElement) {

                    statusElement.innerHTML =
                        response.error.description ||
                        'Payment failed.';

                    statusElement.style.color =
                        '#dc2626';
                }


                if (button) {

                    button.disabled = false;

                    button.innerHTML = `
                        <span class="material-symbols-outlined">
                            lock
                        </span>
                        Pay ₹<?= number_format($grandTotal, 2); ?>
                    `;

                }

            }
        );


        razorpay.open();

    })


    .catch(error => {

        console.error(
            'Payment Error:',
            error
        );


        if (statusElement) {

            statusElement.innerHTML =
                error.message ||
                'Unable to process payment.';

            statusElement.style.color =
                '#dc2626';
        }


        alert(
            error.message ||
            'Unable to process payment.'
        );


        if (button) {

            button.disabled = false;

            button.innerHTML = `
                <span class="material-symbols-outlined">
                    lock
                </span>
                Pay ₹<?= number_format($grandTotal, 2); ?>
            `;

        }

    });

}

function escapeHtml(value) {

    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

}

</script>
<script>
function verifyPayment(response)
{

    fetch('razorpay-verify.php', {

        method: 'POST',

        headers: {

            'Content-Type':
                'application/json'

        },

        body: JSON.stringify({

            razorpay_payment_id:
                response.razorpay_payment_id,

            razorpay_order_id:
                response.razorpay_order_id,

            razorpay_signature:
                response.razorpay_signature

        })

    })

    .then(response => response.json())

    .then(data => {

        if (data.status) {

            window.location.href =
                'payment-success.php';

        } else {

            alert(
                data.message ||
                'Payment verification failed.'
            );

        }

    })

    .catch(error => {

        console.error(error);

        alert(
            'Unable to verify payment.'
        );

    });

}
function placeCodOrder() {

    const btn = document.querySelector('#codPanel .cod-place-btn');

    btn.disabled = true;
    btn.innerHTML = `
        <span class="material-symbols-outlined animate-spin">
            progress_activity
        </span>
        Placing Order...
    `;

    fetch('../product/place-cod-order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {

        if (data.status === true) {
            
                window.location.href =
                    'cod-success.php?order_number=' +
                    encodeURIComponent(data.order_number);
            
                return;
            } else {

            alert(
                data.message ||
                'Unable to place COD order.'
            );

            btn.disabled = false;

            btn.innerHTML = `
                <span class="material-symbols-outlined">
                    check_circle
                </span>
                Place Order
            `;
        }

    })
    .catch(error => {

        console.error(error);

        alert('Something went wrong.');

        btn.disabled = false;

        btn.innerHTML = `
            <span class="material-symbols-outlined">
                check_circle
            </span>
            Place Order
        `;
    });
}

</script>

<?php include '../footer.php'; ?> 