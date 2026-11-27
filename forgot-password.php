<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    unset(
        $_SESSION['reset_email'],
        $_SESSION['otp_sent'],
        $_SESSION['reset_verified'],
        $_SESSION['reset_verified_at']
    );
}


include 'header.php';
require_once "db.php";
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
mysqli_set_charset($conn, "utf8mb4");

$message = '';
$messageType = 'error';

function showMessage($text, $type = 'error') {
    global $message, $messageType;
    $message = $text;
    $messageType = $type;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';
    
    // STEP 1: SEND OTP
        if ($action === 'send_otp') {
    
        $email = strtolower(trim($_POST['email'] ?? ''));
    
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    
            showMessage("Please enter a valid email address.");
    
        } else {
    
            // Check email in users table
            $stmt = mysqli_prepare($conn,
                "SELECT id FROM users WHERE LOWER(TRIM(email)) = ? LIMIT 1");
    
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $userId);
    
            $found = mysqli_stmt_fetch($stmt);
    
            mysqli_stmt_close($stmt);
    
            // EMAIL NOT FOUND
            if (!$found) {
    
                unset(
                    $_SESSION['reset_email'],
                    $_SESSION['otp_sent'],
                    $_SESSION['reset_verified'],
                    $_SESSION['reset_verified_at']
                );
    
                showMessage(
                    "Email not found! Please enter a registered email.",
                    'error'
                );
    
            } else {
    
                // Generate OTP
                $otp = (string) random_int(100000, 999999);
    
                $otpHash = password_hash($otp, PASSWORD_DEFAULT);
    
                $expires = date('Y-m-d H:i:s', time() + 600);
    
                // Save OTP
                $stmt = mysqli_prepare($conn,
                    "UPDATE users
                     SET reset_otp_hash = ?,
                         reset_otp_expires = ?,
                         reset_otp_attempts = 0
                     WHERE id = ?");
    
                mysqli_stmt_bind_param(
                    $stmt, "ssi", $otpHash, $expires, $userId
                );
    
                $saved = mysqli_stmt_execute($stmt);
    
                mysqli_stmt_close($stmt);
    
                if ($saved) {
    
                    $subject = "Your Password Reset OTP";
    
                    $body = "Your Bajaj Holographics password reset OTP is: "
                        . $otp
                        . "\n\nThis OTP expires in 10 minutes."
                        . "\nDo not share this code with anyone.";
    
                    $headers =
                        "From: Bajaj Holographics <no-reply@bajajholographics.com>\r\n"
                        . "Content-Type: text/plain; charset=UTF-8\r\n";
    
                    if (mail($email, $subject, $body, $headers)) {
    
                        $_SESSION['reset_email'] = $email;
    
                        unset(
                            $_SESSION['reset_verified'],
                            $_SESSION['reset_verified_at']
                        );
    
                        showMessage(
                            "OTP sent successfully! Please check your email.",
                            'success'
                        );
    
                    } else {
    
                        showMessage(
                            "Email sending failed. Please check email settings."
                        );
    
                    }
    
                } else {
    
                    showMessage("Unable to generate OTP.");
    
                }
            }
        }
    }

    // STEP 2: VERIFY OTP
    elseif ($action === 'verify_otp') {

        $email = $_SESSION['reset_email'] ?? '';
        $otp = trim($_POST['otp'] ?? '');

        if ($email === '' || !preg_match('/^\d{6}$/', $otp)) {
            showMessage("Enter the valid 6-digit OTP.");
        } else {

            $stmt = mysqli_prepare(
                $conn,
                "SELECT id, reset_otp_hash, reset_otp_expires,
                        reset_otp_attempts
                 FROM users WHERE email = ? LIMIT 1"
            );

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result(
                $stmt, $userId, $otpHash, $expires, $attempts
            );
            $found = mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            if (!$found || !$otpHash || !$expires ||
                strtotime($expires) < time() || $attempts >= 5) {

                showMessage("OTP expired or maximum attempts reached. Request a new OTP.");

            } else {

                $stmt = mysqli_prepare(
                    $conn,
                    "UPDATE users
                     SET reset_otp_attempts = reset_otp_attempts + 1
                     WHERE id = ?"
                );
                mysqli_stmt_bind_param($stmt, "i", $userId);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                if (password_verify($otp, $otpHash)) {
                    $_SESSION['reset_verified'] = true;
                    $_SESSION['reset_verified_at'] = time();

                    showMessage(
                        "OTP verified. You can now set your new password.",
                        'success'
                    );
                } else {
                    showMessage("Incorrect OTP. Please try again.");
                }
            }
        }
    }

    // STEP 3: RESET PASSWORD
    elseif ($action === 'reset_password') {

        $email = $_SESSION['reset_email'] ?? '';
        $verified = !empty($_SESSION['reset_verified']);
        $verifiedAt = $_SESSION['reset_verified_at'] ?? 0;

        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (
            $email === '' || !$verified ||
            !$verifiedAt || time() - $verifiedAt > 600
        ) {
            unset($_SESSION['reset_verified'], $_SESSION['reset_verified_at']);
            showMessage("Please verify your OTP again.");
        } elseif (strlen($password) < 8) {
            showMessage("Password must be at least 8 characters.");
        } elseif ($password !== $confirmPassword) {
            showMessage("Passwords do not match.");
        } else {

            $newHash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE users
                 SET password = ?,
                     reset_otp_hash = NULL,
                     reset_otp_expires = NULL,
                     reset_otp_attempts = 0
                 WHERE email = ?"
            );

            mysqli_stmt_bind_param($stmt, "ss", $newHash, $email);
            $saved = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($saved) {
                unset($_SESSION['reset_email'],
                    $_SESSION['reset_verified'],
                    $_SESSION['reset_verified_at']);

                session_regenerate_id(true);

                header("Location: https://bajajholographics.com/login.php?reset=success");
                exit;
            } else {
                showMessage("Unable to reset password. Please try again.");
            }
        }
    }
}

$emailForForm = $_SESSION['reset_email'] ?? '';
$verified = !empty($_SESSION['reset_verified'])
    && !empty($_SESSION['reset_verified_at'])
    && time() - $_SESSION['reset_verified_at'] <= 600;

if (!$verified && !empty($_SESSION['reset_verified'])) {
    unset($_SESSION['reset_verified'], $_SESSION['reset_verified_at']);
}

mysqli_close($conn);
?>
<style>
    .forgot-password-wrapper {
        min-height: calc(100vh - 100px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        box-sizing: border-box;
        width: 100%;
    }

    .forgot-password-card {
        width: 100%;
        max-width: 520px;
        background: #ffffff;
        padding: 36px;
        border-radius: 18px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.10);
        box-sizing: border-box;
    }

    @media (max-width: 576px) {
        .forgot-password-card {
            padding: 24px 20px;
        }
    }
</style>

<div class="forgot-password-wrapper mt-5">

    <div class="forgot-password-card">

    <h1 class="text-2xl font-bold text-center text-gray-800 mb-2">
        Forgot Password
    </h1>

    <p class="text-sm text-center text-gray-500 mb-6">
        Verify your email OTP to create a new password.
    </p>

    <?php if ($message !== ''): ?>
        <div id="alertMessage"
             class="mb-5 p-3 rounded-lg text-sm
             <?= $messageType === 'success'
                ? 'bg-green-100 text-green-700'
                : 'bg-red-100 text-red-700' ?>">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (!$verified && $emailForForm === ''): ?>

        <!-- Send OTP -->
        <form method="POST">
            <input type="hidden" name="action" value="send_otp">

            <label class="block text-sm font-medium text-gray-700 mb-2">
                Registered Email
            </label>

            <input type="email" name="email" required
                   autocomplete="email"
                   placeholder="Enter your email"
                   class="w-full border rounded-lg px-4 py-3 mb-5">

            <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-lg">
                Send OTP
            </button>
        </form>

    <?php elseif (!$verified): ?>

        <!-- Verify OTP -->
        <form method="POST">
            <input type="hidden" name="action" value="verify_otp">

            <label class="block text-sm font-medium text-gray-700 mb-2">
                Enter 6-digit OTP
            </label>

            <input type="text" name="otp" required
                   inputmode="numeric" pattern="[0-9]{6}"
                   maxlength="6" autocomplete="one-time-code"
                   placeholder="Enter OTP"
                   class="w-full border rounded-lg px-4 py-3 mb-5">

            <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-lg">
                Verify OTP
            </button>
        </form>

        <form method="POST" class="mt-4">
            <input type="hidden" name="action" value="send_otp">
            <input type="hidden" name="email"
                   value="<?= htmlspecialchars($emailForForm, ENT_QUOTES, 'UTF-8') ?>">

            <button type="submit"
                    class="w-full text-red-600 font-semibold hover:underline">
                Resend OTP
            </button>
        </form>

    <?php else: ?>

        <!-- Set new password -->
        <form method="POST">
            <input type="hidden" name="action" value="reset_password">

            <label class="block text-sm font-medium text-gray-700 mb-2">
                New Password
            </label>

            <input type="password" name="password" required minlength="8"
                   autocomplete="new-password"
                   placeholder="Minimum 8 characters"
                   class="w-full border rounded-lg px-4 py-3 mb-4">

            <label class="block text-sm font-medium text-gray-700 mb-2">
                Confirm Password
            </label>

            <input type="password" name="confirm_password" required minlength="8"
                   autocomplete="new-password"
                   placeholder="Confirm new password"
                   class="w-full border rounded-lg px-4 py-3 mb-5">

            <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-lg">
                Reset Password
            </button>
        </form>

    <?php endif; ?>

    <div class="mt-6 text-center">
        <a href="https://bajajholographics.com/login.php"
           class="text-sm font-semibold text-red-600 hover:underline">
            Back to Login
        </a>
    </div>

 </div>
</div>
<script>
setTimeout(function () {
    const alert = document.getElementById('alertMessage');
    if (alert) alert.remove();
}, 7000);
</script>

</body>
</html>