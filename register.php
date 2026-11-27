<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Bajaj Holographics</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-slate-50 flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-red-900" style="font-family: Montserrat;">BAJAJ HOLOGRAPHICS</h1>
            <p class="text-gray-500 mt-2">Create your account</p>
        </div>

        <!-- Register Card -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <!--<h2 class="text-2xl font-semibold text-gray-800 mb-6">-->
            <!--    Register-->
            <!--</h2>-->
            <form action="register_process.php" method="POST">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2"> Full Name</label>
                    <input type="text" name="name" required placeholder="Enter your name"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" required placeholder="Enter your email"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2"> Password </label>
                    <input type="password" name="password" required placeholder="Create a password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">  Confirm Password</label>
                    <input type="password"  name="confirm_password" required placeholder="Confirm your password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit"  class="w-full bg-red-600 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg transition">
                    Create Account
                </button>
            </form>

            <!-- Back to Login -->
            <div class="text-center mt-6">
                <p class="text-gray-500"> Already have an account?
                <a href="login.php" class="inline-block mt-2 text-red-700 font-semibold hover:underline">Login</a>
                </p>
            </div>

        </div>

    </div>

</body>
</html>