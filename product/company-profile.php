<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../db.php";

/*
 * Company Profile backed by the existing `company_detail` table.
 * Expected columns:
 * id, company_name, company_logo, company_email, company_order_email,
 * company_mobile, company_order_mobile, company_address, company_website,
 * customer_order_email, customer_order_mobile, email_notification,
 * whatsapp_notification, created_at, updated_at
 */
 
if (empty($_SESSION['company_detail_csrf'])) {
    $_SESSION['company_detail_csrf'] = bin2hex(random_bytes(32));
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$fields = [
    'company_name' => '',
    'company_logo' => 'https://bajajholographics.com/image/logo/lOGO_2.png',
    'company_email' => '',
    'company_order_email' => '',
    'company_mobile' => '',
    'company_order_mobile' => '',
    'company_address' => '',
    'company_website' => '',
    'customer_order_email' => '',
    'customer_order_mobile' => '',
    'email_notification' => 1,
    'whatsapp_notification' => 1,
];

$notice = '';
$noticeType = 'success';
$companyId = 0;

/* Load the existing company record (the first row in this single-company settings table). */
$stmt = mysqli_prepare($conn, "SELECT id, company_name, company_logo, company_email, company_order_email,
    company_mobile, company_order_mobile, company_address, company_website,
    customer_order_email, customer_order_mobile, email_notification, whatsapp_notification
    FROM company_detail ORDER BY id ASC LIMIT 1");

if ($stmt && mysqli_stmt_execute($stmt)) {
    $result = mysqli_stmt_get_result($stmt);
    if ($result && ($row = mysqli_fetch_assoc($result))) {
        $companyId = (int)$row['id'];
        foreach ($fields as $key => $default) {
            if (array_key_exists($key, $row) && $row[$key] !== null) {
                $fields[$key] = $row[$key];
            }
        }
    }
    mysqli_stmt_close($stmt);
    $stmt = null;
} else {
    if ($stmt) mysqli_stmt_close($stmt);
    $stmt = null;
    error_log("Company profile load error: " . mysqli_error($conn));
    $notice = "Company details could not be loaded. Please check the company_detail table.";
    $noticeType = 'error';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_company_profile'])) {
    $token = (string)($_POST['csrf_token'] ?? '');
    if (!hash_equals($_SESSION['company_detail_csrf'], $token)) {
        $notice = "Your session expired. Refresh the page and try again.";
        $noticeType = 'error';
    } else {
        foreach ([
            'company_name', 'company_logo', 'company_email', 'company_order_email',
            'company_mobile', 'company_order_mobile', 'company_address', 'company_website',
            'customer_order_email', 'customer_order_mobile'
        ] as $key) {
            $fields[$key] = trim((string)($_POST[$key] ?? ''));
        }

        $fields['email_notification'] = isset($_POST['email_notification']) ? 1 : 0;
        $fields['whatsapp_notification'] = isset($_POST['whatsapp_notification']) ? 1 : 0;

        $emailFields = ['company_email', 'company_order_email', 'customer_order_email'];
        foreach ($emailFields as $emailField) {
            if ($fields[$emailField] !== '' && !filter_var($fields[$emailField], FILTER_VALIDATE_EMAIL)) {
                $notice = "Please enter a valid email address in " . str_replace('_', ' ', $emailField) . ".";
                $noticeType = 'error';
                break;
            }
        }

        if ($noticeType !== 'error' && $fields['company_website'] !== '' &&
            !filter_var($fields['company_website'], FILTER_VALIDATE_URL)) {
            $notice = "Please enter a valid website URL, including https://.";
            $noticeType = 'error';
        }

        if ($noticeType !== 'error' && $fields['company_name'] === '') {
            $notice = "Company name is required.";
            $noticeType = 'error';
        }

        if ($noticeType !== 'error') {
            $stmt = null;
            if ($companyId > 0) {
                $sql = "UPDATE company_detail SET
                    company_name = ?, company_logo = ?, company_email = ?, company_order_email = ?,
                    company_mobile = ?, company_order_mobile = ?, company_address = ?, company_website = ?,
                    customer_order_email = ?, customer_order_mobile = ?, email_notification = ?,
                    whatsapp_notification = ? WHERE id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                if ($stmt) {
                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssssssssssiii",
                        $fields['company_name'],
                        $fields['company_logo'],
                        $fields['company_email'],
                        $fields['company_order_email'],
                        $fields['company_mobile'],
                        $fields['company_order_mobile'],
                        $fields['company_address'],
                        $fields['company_website'],
                        $fields['customer_order_email'],
                        $fields['customer_order_mobile'],
                        $fields['email_notification'],
                        $fields['whatsapp_notification'],
                        $companyId
                    );
                }
            } else {
                $sql = "INSERT INTO company_detail
                    (company_name, company_logo, company_email, company_order_email, company_mobile,
                    company_order_mobile, company_address, company_website, customer_order_email,
                    customer_order_mobile, email_notification, whatsapp_notification)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);
                if ($stmt) {
                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssssssssssii",
                        $fields['company_name'],
                        $fields['company_logo'],
                        $fields['company_email'],
                        $fields['company_order_email'],
                        $fields['company_mobile'],
                        $fields['company_order_mobile'],
                        $fields['company_address'],
                        $fields['company_website'],
                        $fields['customer_order_email'],
                        $fields['customer_order_mobile'],
                        $fields['email_notification'],
                        $fields['whatsapp_notification']
                    );
                }
            }

            if (empty($stmt)) {
                $notice = "Could not prepare the database update. Please verify your table columns.";
                $noticeType = 'error';
                error_log("Company profile prepare error: " . mysqli_error($conn));
            } else {
                if (mysqli_stmt_execute($stmt)) {
                    if ($companyId === 0) $companyId = (int)mysqli_insert_id($conn);
                    $notice = "Company profile saved successfully.";
                    $noticeType = 'success';
                    $_SESSION['company_detail_csrf'] = bin2hex(random_bytes(32));
                    mysqli_stmt_close($stmt);
                    header("Location: " . strtok($_SERVER['REQUEST_URI'], '?') . "?saved=1");
                    exit;
                } else {
                    $notice = "Could not save company details. Please try again.";
                    $noticeType = 'error';
                    error_log("Company profile save error: " . mysqli_stmt_error($stmt));
                    mysqli_stmt_close($stmt);
                }
            }
        }
    }
}

if (isset($_GET['saved']) && $_GET['saved'] === '1') {
    $notice = "Company profile saved successfully.";
    $noticeType = 'success';
    /* Reload the saved row so the form always shows the latest database values. */
    $stmt = mysqli_prepare($conn, "SELECT id, company_name, company_logo, company_email, company_order_email,
        company_mobile, company_order_mobile, company_address, company_website,
        customer_order_email, customer_order_mobile, email_notification, whatsapp_notification
        FROM company_detail ORDER BY id ASC LIMIT 1");
    if ($stmt && mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        if ($result && ($row = mysqli_fetch_assoc($result))) {
            $companyId = (int)$row['id'];
            foreach ($fields as $key => $default) {
                if (array_key_exists($key, $row) && $row[$key] !== null) $fields[$key] = $row[$key];
            }
        }
        mysqli_stmt_close($stmt);
    }
}

if (trim((string)$fields['company_logo']) === '') {
    $fields['company_logo'] = 'https://bajajholographics.com/image/logo/lOGO_2.png';
}

include '../header.php';
?>
<main class="mt-14 min-h-screen bg-slate-100 text-slate-900 md:mt-16">
  <div class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-6xl items-center gap-2 px-4 py-3 text-xs text-slate-500 sm:px-6">
      <a href="/" class="hover:text-red-600">Home</a><span>/</span><span class="font-semibold text-slate-800">Company Settings</span>
    </div>
  </div>

  <section class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:py-8">
    <div class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
      <div>
        <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.18em] text-red-700">
          <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span> Admin / Settings
        </div>
        <h1 class="text-2xl font-black tracking-tight text-slate-950 sm:text-3xl">Company <span class="text-red-600">Profile</span></h1>
        <p class="mt-1 text-sm text-slate-500">Company information, order contacts and notification preferences.</p>
      </div>
      <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2.5 shadow-sm">
        <img id="company_logo_preview" src="<?= h($fields['company_logo'] ?: 'https://bajajholographics.com/image/logo/lOGO_2.png') ?>" alt="Company logo" class="h-10 w-10 rounded-lg border border-slate-200 bg-white object-contain p-1" onerror="this.onerror=null;this.src='https://bajajholographics.com/image/logo/lOGO_2.png';">
        <div><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Current company</p><p id="company_name_preview" class="max-w-[220px] truncate text-sm font-extrabold text-slate-800"><?= h($fields['company_name'] ?: 'Bajaj Holographics') ?></p></div>
      </div>
    </div>

    <?php if ($notice !== ''): ?>
      <div role="status" class="mb-4 rounded-lg border px-4 py-3 text-sm font-semibold <?= $noticeType === 'error' ? 'border-red-300 bg-red-50 text-red-800' : 'border-emerald-300 bg-emerald-50 text-emerald-800' ?>"><?= h($notice) ?></div>
    <?php endif; ?>

    <form method="post" action="" class="overflow-hidden rounded-2xl border border-slate-300 bg-white shadow-lg shadow-slate-300/50">
      <input type="hidden" name="csrf_token" value="<?= h($_SESSION['company_detail_csrf']) ?>">
      <input type="hidden" name="save_company_profile" value="1">

      <div class="flex items-center justify-between gap-3 bg-slate-950 px-4 py-3.5 text-white sm:px-6">
        <div class="flex items-center gap-3">
          <span class="grid h-9 w-9 place-items-center rounded-lg bg-red-600">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true"><path d="M3 21V5a2 2 0 0 1 2-2h10l6 6v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Z"/><path d="M14 3v6h7M7 14h10M7 18h10"/></svg>
          </span>
          <div><h2 class="text-sm font-extrabold">Company information</h2><p class="mt-0.5 text-[11px] text-slate-300">Fields marked * are required</p></div>
        </div>
        <span class="hidden rounded-md border border-white/20 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-300 sm:inline-block">Profile settings</span>
      </div>

      <div class="p-4 sm:p-6">
        <div class="mb-3 flex items-center gap-2 border-b border-slate-200 pb-2">
          <span class="text-xs font-black text-red-600">01</span><h3 class="text-xs font-extrabold uppercase tracking-widest text-slate-700">Business details</h3>
        </div>
        <div class="grid grid-cols-1 gap-x-4 gap-y-3 sm:grid-cols-2 lg:grid-cols-3">
          <div><label for="company_name" class="mb-1 block text-xs font-bold text-slate-700">Company Name <span class="text-red-600">*</span></label><input id="company_name" name="company_name" required maxlength="255" value="<?= h($fields['company_name']) ?>" placeholder="Bajaj Holographics" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-red-500 focus:bg-white focus:ring-2 focus:ring-red-100"></div>
          <div class="sm:col-span-2"><label for="company_logo" class="mb-1 block text-xs font-bold text-slate-700">Company Logo URL / Path</label><input id="company_logo" name="company_logo" maxlength="500" value="<?= h($fields['company_logo']) ?>" placeholder="https://example.com/logo.png" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-red-500 focus:bg-white focus:ring-2 focus:ring-red-100"><p class="mt-1 text-[10px] text-slate-400">Preview updates when you change this URL.</p></div>
          <div><label for="company_website" class="mb-1 block text-xs font-bold text-slate-700">Company Website</label><input id="company_website" name="company_website" type="url" maxlength="255" value="<?= h($fields['company_website']) ?>" placeholder="https://www.example.com" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-red-500 focus:bg-white focus:ring-2 focus:ring-red-100"></div>
          <div class="sm:col-span-2"><label for="company_address" class="mb-1 block text-xs font-bold text-slate-700">Company Address</label><textarea id="company_address" name="company_address" rows="2" placeholder="Enter company address" class="w-full resize-y rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-red-500 focus:bg-white focus:ring-2 focus:ring-red-100"><?= h($fields['company_address']) ?></textarea></div>
        </div>

        <div class="mb-3 mt-5 flex items-center gap-2 border-b border-slate-200 pb-2">
          <span class="text-xs font-black text-red-600">02</span><h3 class="text-xs font-extrabold uppercase tracking-widest text-slate-700">Contact & order details</h3>
        </div>
        <div class="grid grid-cols-1 gap-x-4 gap-y-3 sm:grid-cols-2 lg:grid-cols-3">
          <div><label for="company_email" class="mb-1 block text-xs font-bold text-slate-700">Company Email</label><input id="company_email" name="company_email" type="email" maxlength="255" value="<?= h($fields['company_email']) ?>" placeholder="info@example.com" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-red-500 focus:bg-white focus:ring-2 focus:ring-red-100"></div>
          <div><label for="company_mobile" class="mb-1 block text-xs font-bold text-slate-700">Company Mobile</label><input id="company_mobile" name="company_mobile" type="tel" maxlength="20" value="<?= h($fields['company_mobile']) ?>" placeholder="+91 00000 00000" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-red-500 focus:bg-white focus:ring-2 focus:ring-red-100"></div>
          <div><label for="company_order_email" class="mb-1 block text-xs font-bold text-slate-700">Company Order Email</label><input id="company_order_email" name="company_order_email" type="email" maxlength="255" value="<?= h($fields['company_order_email']) ?>" placeholder="sales@example.com" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-red-500 focus:bg-white focus:ring-2 focus:ring-red-100"></div>
          <div><label for="company_order_mobile" class="mb-1 block text-xs font-bold text-slate-700">Company Order Mobile</label><input id="company_order_mobile" name="company_order_mobile" type="tel" maxlength="20" value="<?= h($fields['company_order_mobile']) ?>" placeholder="+91 00000 00000" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-red-500 focus:bg-white focus:ring-2 focus:ring-red-100"></div>
          <div><label for="customer_order_email" class="mb-1 block text-xs font-bold text-slate-700">Customer Order Email</label><input id="customer_order_email" name="customer_order_email" type="email" maxlength="255" value="<?= h($fields['customer_order_email']) ?>" placeholder="customer@example.com" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-red-500 focus:bg-white focus:ring-2 focus:ring-red-100"></div>
          <div><label for="customer_order_mobile" class="mb-1 block text-xs font-bold text-slate-700">Customer Order Mobile</label><input id="customer_order_mobile" name="customer_order_mobile" type="tel" maxlength="20" value="<?= h($fields['customer_order_mobile']) ?>" placeholder="+91 00000 00000" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-red-500 focus:bg-white focus:ring-2 focus:ring-red-100"></div>
        </div>

        <div class="mb-3 mt-5 flex items-center gap-2 border-b border-slate-200 pb-2">
          <span class="text-xs font-black text-red-600">03</span><h3 class="text-xs font-extrabold uppercase tracking-widest text-slate-700">Notifications</h3>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
          <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 transition hover:border-red-200 hover:bg-red-50">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-red-100 text-red-600"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
            <span class="flex-1"><span class="block text-sm font-bold text-slate-800">Email notifications</span><span class="block text-[11px] text-slate-500">Receive updates by email</span></span>
            <input type="checkbox" name="email_notification" value="1" <?= (int)$fields['email_notification'] === 1 ? 'checked' : '' ?> class="h-4 w-4 accent-red-600">
          </label>
          <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 transition hover:border-emerald-200 hover:bg-emerald-50">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-emerald-100 text-emerald-700"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.47 15.03L2.25 22l5.12-1.34A9.95 9.95 0 1 0 12.04 2Zm0 18.18a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.04.8.81-2.96-.2-.31a8.17 8.17 0 1 1 6.91 3.79Zm4.49-6.13c-.25-.12-1.48-.73-1.71-.81-.23-.09-.4-.12-.57.12-.17.25-.65.81-.8.98-.15.17-.3.19-.55.06-.25-.12-1.06-.39-2.02-1.24-.75-.67-1.25-1.5-1.4-1.75-.15-.25-.02-.38.11-.5.11-.11.25-.3.37-.44.12-.15.16-.25.25-.42.08-.17.04-.32-.02-.44-.06-.12-.57-1.37-.78-1.88-.2-.49-.41-.42-.57-.43h-.49c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1s.9 2.44 1.02 2.61c.12.17 1.77 2.7 4.28 3.79.6.26 1.06.41 1.43.52.6.19 1.14.16 1.57.1.48-.07 1.48-.61 1.69-1.2.21-.59.21-1.1.15-1.2-.06-.11-.23-.18-.48-.31Z"/></svg></span>
            <span class="flex-1"><span class="block text-sm font-bold text-slate-800">WhatsApp notifications</span><span class="block text-[11px] text-slate-500">Receive updates on WhatsApp</span></span>
            <input type="checkbox" name="whatsapp_notification" value="1" <?= (int)$fields['whatsapp_notification'] === 1 ? 'checked' : '' ?> class="h-4 w-4 accent-emerald-600">
          </label>
        </div>
      </div>

      <div class="flex flex-col-reverse gap-2 border-t border-slate-200 bg-slate-50 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <p class="text-[11px] text-slate-500">Changes apply after you select <strong>Save changes</strong>.</p>
        <div class="flex gap-2 sm:justify-end">
          <button type="reset" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-100">Reset form</button>
          <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg> Save changes
          </button>
        </div>
      </div>
    </form>
  </section>
</main>
<?php include '../footer.php'; ?>
<script>
(() => {
  const logoInput = document.getElementById('company_logo');
  const logoPreview = document.getElementById('company_logo_preview');
  const nameInput = document.getElementById('company_name');
  const namePreview = document.getElementById('company_name_preview');
  const defaultLogo = 'https://bajajholographics.com/image/logo/lOGO_2.png';
  if (logoInput && logoPreview) {
    logoInput.addEventListener('input', () => {
      logoPreview.src = logoInput.value.trim() || defaultLogo;
    });
  }
  if (nameInput && namePreview) {
    nameInput.addEventListener('input', () => {
      namePreview.textContent = nameInput.value.trim() || 'Bajaj Holographics';
    });
  }
})();
</script>
