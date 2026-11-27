<?php
session_start();

/* ---------- Settings ---------- */
$adminEmail = '';                       // e.g. 'you@example.com' – leave empty to skip the email
$csvFile    = __DIR__ . '/enquiries.csv'; // move this outside your public web folder in production

/* ---------- Helpers ---------- */
function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
// Stops spreadsheet formula injection when the CSV is opened in Excel
function csvSafe(string $v): string {
    return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$errors  = [];
$success = false;
$old     = ['name' => '', 'email' => '', 'requirement' => ''];

/* ---------- Handle submission ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $errors['form'] = 'Your session expired. Please reload the page and try again.';
    }

    $old['name']        = trim($_POST['name'] ?? '');
    $old['email']       = trim($_POST['email'] ?? '');
    $old['requirement'] = trim($_POST['requirement'] ?? '');

    // Honeypot: real users never fill this hidden field
    if (!empty($_POST['website'])) {
        exit;
    }

    if ($old['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (mb_strlen($old['name']) > 100) {
        $errors['name'] = 'Name must be 100 characters or fewer.';
    }

    if ($old['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'That email address doesn\'t look right.';
    }

    if ($old['requirement'] === '') {
        $errors['requirement'] = 'Please describe what you need.';
    } elseif (mb_strlen($old['requirement']) < 10) {
        $errors['requirement'] = 'Add a little more detail (at least 10 characters).';
    } elseif (mb_strlen($old['requirement']) > 2000) {
        $errors['requirement'] = 'Please keep it under 2000 characters.';
    }

    if (!$errors) {
        // 1) Save to CSV
        $isNew = !file_exists($csvFile);
        $fh = fopen($csvFile, 'a');
        if ($fh && flock($fh, LOCK_EX)) {
            if ($isNew) {
                fputcsv($fh, ['Date', 'Name', 'Email', 'Requirement']);
            }
            fputcsv($fh, [
                date('Y-m-d H:i:s'),
                csvSafe($old['name']),
                csvSafe($old['email']),
                csvSafe($old['requirement']),
            ]);
            flock($fh, LOCK_UN);
            fclose($fh);
        }

        // 2) Optional email notification
        if ($adminEmail !== '') {
            $subject = 'New enquiry from ' . str_replace(["\r", "\n"], '', $old['name']);
            $body    = "Name: {$old['name']}\nEmail: {$old['email']}\n\nRequirement:\n{$old['requirement']}\n";
            $headers = 'Reply-To: ' . str_replace(["\r", "\n"], '', $old['email']);
            @mail($adminEmail, $subject, $body, $headers);
        }

        $success = true;
        $old = ['name' => '', 'email' => '', 'requirement' => ''];
        $_SESSION['csrf'] = bin2hex(random_bytes(32)); // fresh token after success
    }
}

$inputBase = 'mt-1.5 block w-full rounded-lg border bg-white px-3.5 py-2.5 text-slate-900 placeholder-slate-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600';
$ok  = 'border-slate-300';
$bad = 'border-red-500';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enquiry form</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

<main class="mx-auto flex min-h-screen max-w-xl items-center px-4 py-10">
    <div class="w-full rounded-2xl bg-white p-6 shadow-lg ring-1 ring-slate-200 sm:p-9">

        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Send us an enquiry</h1>
        <p class="mt-2 text-sm text-slate-600">Tell us what you need and we'll reply by email.</p>

        <?php if ($success): ?>
            <div role="status" class="mt-6 rounded-lg border border-teal-200 bg-teal-50 p-4 text-sm text-teal-900">
                Thanks, your enquiry has been sent. We'll get back to you soon.
            </div>
        <?php endif; ?>

        <?php if (isset($errors['form'])): ?>
            <div role="alert" class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <?= e($errors['form']) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="" novalidate class="mt-6 space-y-5">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">

            <!-- Honeypot (hidden from people) -->
            <div class="hidden" aria-hidden="true">
                <label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                <input type="text" id="name" name="name" maxlength="100" autocomplete="name"
                       placeholder="Your full name" value="<?= e($old['name']) ?>"
                       class="<?= $inputBase . ' ' . (isset($errors['name']) ? $bad : $ok) ?>"
                       <?= isset($errors['name']) ? 'aria-invalid="true"' : '' ?>>
                <?php if (isset($errors['name'])): ?>
                    <p class="mt-1.5 text-sm text-red-600"><?= e($errors['name']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email address</label>
                <input type="email" id="email" name="email" maxlength="150" autocomplete="email"
                       placeholder="you@example.com" value="<?= e($old['email']) ?>"
                       class="<?= $inputBase . ' ' . (isset($errors['email']) ? $bad : $ok) ?>"
                       <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>>
                <?php if (isset($errors['email'])): ?>
                    <p class="mt-1.5 text-sm text-red-600"><?= e($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="requirement" class="block text-sm font-medium text-slate-700">Your requirement</label>
                <textarea id="requirement" name="requirement" rows="5" maxlength="2000"
                          placeholder="Describe what you're looking for…"
                          class="<?= $inputBase . ' ' . (isset($errors['requirement']) ? $bad : $ok) ?>"
                          <?= isset($errors['requirement']) ? 'aria-invalid="true"' : '' ?>><?= e($old['requirement']) ?></textarea>
                <?php if (isset($errors['requirement'])): ?>
                    <p class="mt-1.5 text-sm text-red-600"><?= e($errors['requirement']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-teal-700 px-4 py-3 font-medium text-white shadow-sm transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2">
                Send enquiry
            </button>
        </form>
    </div>
</main>

</body>
</html>