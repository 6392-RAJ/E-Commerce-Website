<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: /");
    exit;
}

require_once "db.php";
mysqli_set_charset($conn, "utf8mb4");

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $loginPassword = $_POST['password'] ?? '';
    $user_captcha = trim($_POST['captcha_input'] ?? '');

    if ($email === '' || $loginPassword === '' || $user_captcha === '') {

        $error = "Email, password and CAPTCHA are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Invalid email address.";

    } else {

        $checkLock = mysqli_prepare($conn,"SELECT failed_attempts, locked_until
             FROM login_attempts WHERE email = ? LIMIT 1");

        mysqli_stmt_bind_param($checkLock, "s", $email);
        mysqli_stmt_execute($checkLock);
        mysqli_stmt_bind_result($checkLock, $failedAttempts, $lockedUntil);

        $lockExists = mysqli_stmt_fetch($checkLock);
        mysqli_stmt_close($checkLock);

        if ($lockExists && !empty($lockedUntil) && strtotime($lockedUntil) > time()) {

            $remaining = strtotime($lockedUntil) - time();
            $hours = ceil($remaining / 3600);

            $error = "Your account is temporarily locked. Please try again after "
                   . $hours . " hours.";

        } else {

            if ($lockExists && !empty($lockedUntil) && strtotime($lockedUntil) <= time()) {

                $reset = mysqli_prepare($conn,"UPDATE login_attempts
                     SET failed_attempts = 0, locked_until = NULL
                     WHERE email = ?");

                mysqli_stmt_bind_param($reset, "s", $email);
                mysqli_stmt_execute($reset);
                mysqli_stmt_close($reset);

                $failedAttempts = 0;
            }

            if ($user_captcha === '' ||
                !isset($_SESSION['captcha_ans']) ||
                (int)$user_captcha !== (int)$_SESSION['captcha_ans']) {

                $error = "Incorrect CAPTCHA answer. Please try again.";

            } else {

                $sql = "SELECT id, name, email, password
                        FROM users WHERE email = ? LIMIT 1";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param($stmt, "s", $email);
                mysqli_stmt_execute($stmt);

                mysqli_stmt_bind_result($stmt,$userId,$userName,$userEmail,
                    $dbPassword);

                $userFound = mysqli_stmt_fetch($stmt);

                mysqli_stmt_close($stmt);

                if ($userFound && password_verify($loginPassword, $dbPassword)) {

                    $delete = mysqli_prepare($conn,"DELETE FROM login_attempts WHERE email = ?");

                    mysqli_stmt_bind_param($delete, "s", $email);
                    mysqli_stmt_execute($delete);
                    mysqli_stmt_close($delete);

                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $userId;
                    $_SESSION['user_name'] = $userName;
                    $_SESSION['user_email'] = $userEmail;

                    unset($_SESSION['captcha_ans']);

                    mysqli_close($conn);
                    session_write_close();

                    header("Location: /");
                    exit;

                } else {

                    $failedAttempts = ($failedAttempts ?? 0) + 1;
                    if ($failedAttempts >= 5) {

                        $lockedUntil = date('Y-m-d H:i:s',
                            time() + (24 * 60 * 60));

                    } else {

                        $lockedUntil = null;
                    }

                    if ($lockExists) {

                        $update = mysqli_prepare($conn,"UPDATE login_attempts
                             SET failed_attempts = ?, locked_until = ?
                             WHERE email = ?");

                        mysqli_stmt_bind_param($update,"iss",$failedAttempts,$lockedUntil,$email);

                        mysqli_stmt_execute($update);
                        mysqli_stmt_close($update);

                    } else {

                        $insert = mysqli_prepare($conn,"INSERT INTO login_attempts
                             (email, failed_attempts, locked_until)
                             VALUES (?, ?, ?)");

                        mysqli_stmt_bind_param($insert,"sis",$email,$failedAttempts,$lockedUntil);

                        mysqli_stmt_execute($insert);
                        mysqli_stmt_close($insert);
                    }

                    if ($failedAttempts >= 5) {

                        $error = "Too many incorrect login attempts. "
                               . "Your account has been locked for 24 hours.";

                    } else {

                        $remainingAttempts = 5 - $failedAttempts;

                        $error = "Invalid email or password. "
                               . $remainingAttempts
                               . " attempts remaining.";
                    }
                }
            }
        }
    }
}

$num1 = rand(1, 9);
$num2 = rand(1, 9);
$_SESSION['captcha_ans'] = $num1 + $num2;

if (isset($conn) && $conn) {
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
<div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">
        User Login
    </h1>
    <?php if (isset($_GET['reset']) && $_GET['reset'] === 'success') { ?>
        <div id="resetSuccess"
             class="mb-5 p-3 bg-green-100 border border-green-300
                    text-green-700 rounded-lg">
            Password reset successfully. Please login with your new password.
        </div>
    
        <script>
            setTimeout(function () {
                const alert = document.getElementById('resetSuccess');
                if (alert) alert.remove();
            }, 3000);
        </script>
    <?php } ?>

    <?php if ($error !== '') { ?>
        <div class="mb-5 p-3 bg-red-100 border border-red-300 text-red-700 rounded-lg">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form action="" method="POST">
        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Email
            </label>
            <input
                type="email"
                name="email"
                required
                autocomplete="email"
                placeholder="Enter your email"
                value="<?php echo htmlspecialchars($email); ?>"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Password
            </label>
            <input type="password" name="password" required
                autocomplete="current-password"
                placeholder="Enter your password"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
        </div>

        <!-- MATH CAPTCHA FIELD LAYER -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Security Check (CAPTCHA)
                </label>
                <div class="flex items-center space-x-4">
                    <!-- Math Equation Display Box (Width fixed ki gayi hai aur text ek line mein laaya gaya hai) -->
                    <div class="bg-gray-100 text-gray-800 font-bold px-4 py-3 rounded-lg text-base whitespace-nowrap shadow-sm border border-gray-300 min-w-[110px] text-center select-none">
                        <?php echo $num1 . " + " . $num2 . " = ?"; ?>
                    </div>
                    <!-- Answer Input Box (Arrows hatane ke liye special class lagayi hai) -->
                    <input 
                        type="number" 
                        name="captcha_input" 
                        required 
                        placeholder="Your answer"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                </div>
            </div>

        
        <!-- LOGIN BUTTON -->
        <button type="submit"
            class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-lg transition">
            Login
        </button>
    </form>
    
    <div class="mt-6 text-center space-y-3">

        <!-- Forgot Password -->
        <p class="text-sm text-gray-500">
            <a href="https://bajajholographics.com/forgot-password.php"
               class="font-semibold text-red-600 hover:text-red-700 hover:underline">
                Forgot Password?
            </a>
        </p>
    
        <!-- Create Account -->
        <p class="text-sm text-gray-500">
            Don't have an account?
            <a href="https://bajajholographics.com/register.php"
               class="font-semibold text-red-600 hover:text-red-700 hover:underline">
                Create Account
            </a>
        </p>
    
    </div>
</div>

</body>
</html>
