<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/config.php';
require_once 'db.php';
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$notice = '';
$noticeType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $type    = trim($_POST['type'] ?? '');
    $message = trim($_POST['message'] ?? '');


    if ($name === '' || $email === '' || $phone === '' || $message === '') {

        $notice = 'Please fill all required fields.';
        $noticeType = 'error';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $notice = 'Please enter a valid email address.';
        $noticeType = 'error';

    } else {

        $stmt = mysqli_prepare($conn,"INSERT INTO contact_enquiries
            (name, email, phone, company, enquiry_type, message)
            VALUES (?, ?, ?, ?, ?, ?)");


        if (!$stmt) {
            $notice = 'Database error. Please try again.';
            $noticeType = 'error';

        } else {

        mysqli_stmt_bind_param($stmt,"ssssss",$name,$email,$phone,$company,
                $type,$message);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);

                $mail = new PHPMailer(true);

                try {

                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'bajajholographics9810@gmail.com';
                    $mail->Password = 'bgzj jofu ivax fzel';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->setFrom('bajajholographics9810@gmail.com','Bajaj Holographics Website');
                    $mail->addAddress('bajajholographics9810@gmail.com');
                    $mail->addReplyTo($email,$name);
                    $mail->isHTML(true);
                    $mail->Subject ='New Contact Enquiry - ' . $name;


                    $mail->Body = '<div style="
                        font-family:Arial,Helvetica,sans-serif;
                        max-width:700px;
                        margin:0 auto;
                        background:#ffffff;
                        border:1px solid #e5e5e5;">

                        <div style="
                            background:#dc2626;
                            color:#ffffff;
                            padding:20px;">

                            <h2 style="
                                margin:0;
                                font-size:22px;">
                                New Contact Enquiry
                            </h2>

                            <p style="
                                margin:6px 0 0;
                                font-size:13px;">
                                Bajaj Holographics Website
                            </p>

                        </div>


                        <div style="padding:20px;">

                            <table
                                width="100%"
                                cellpadding="12"
                                cellspacing="0"
                                style="
                                    border-collapse:collapse;
                                    font-size:14px;">

                                <tr>
                                    <td style="
                                        border:1px solid #dddddd;
                                        font-weight:bold;
                                        width:35%;">
                                        Full Name
                                    </td>

                                    <td style="
                                        border:1px solid #dddddd;">
                                        ' . htmlspecialchars($name) . '
                                    </td>
                                </tr>


                                <tr>
                                    <td style="
                                        border:1px solid #dddddd;
                                        font-weight:bold;">
                                        Email Address
                                    </td>

                                    <td style="
                                        border:1px solid #dddddd;">
                                        ' . htmlspecialchars($email) . '
                                    </td>
                                </tr>


                                <tr>
                                    <td style="
                                        border:1px solid #dddddd;
                                        font-weight:bold;">
                                        Phone Number
                                    </td>

                                    <td style="
                                        border:1px solid #dddddd;">
                                        ' . htmlspecialchars($phone) . '
                                    </td>
                                </tr>


                                <tr>
                                    <td style="
                                        border:1px solid #dddddd;
                                        font-weight:bold;">
                                        Company Name
                                    </td>

                                    <td style="
                                        border:1px solid #dddddd;">
                                        ' .
                                        htmlspecialchars($company !== '' ? $company : 'Not provided') . '
                                    </td>
                                </tr>


                                <tr>
                                    <td style="
                                        border:1px solid #dddddd;
                                        font-weight:bold;">
                                        Enquiry Type
                                    </td>

                                    <td style="
                                        border:1px solid #dddddd;">
                                        ' .
                                        htmlspecialchars($type !== '' ? $type
                                            : 'Not selected')
                                        . '
                                    </td>
                                </tr>


                                <tr>
                                    <td style="
                                        border:1px solid #dddddd;
                                        font-weight:bold;
                                        vertical-align:top;">
                                        Requirement
                                    </td>

                                    <td style="
                                        border:1px solid #dddddd;
                                        line-height:1.6;">
                                        ' .
                                        nl2br(htmlspecialchars($message))
                                        . '
                                    </td>
                                </tr>

                            </table>


                            <p style="
                                margin-top:20px;
                                color:#777777;
                                font-size:12px;">
                                This enquiry was submitted from the
                                Bajaj Holographics website.
                            </p>

                        </div>

                    </div>';


                    $mail->AltBody =
                        "New Contact Enquiry\n\n" .
                        "Full Name: " . $name . "\n" .
                        "Email Address: " . $email . "\n" .
                        "Phone Number: " . $phone . "\n" .
                        "Company Name: " . $company . "\n" .
                        "Enquiry Type: " . $type . "\n\n" .
                        "Requirement:\n" .
                        $message;

                    $mail->send();

                    $notice = 'Contact successfully!';
                    $noticeType = 'success';

                    $name = '';
                    $email = '';
                    $phone = '';
                    $company = '';
                    $type = '';
                    $message = '';


                } catch (Exception $e) {

                    $notice ='Contact saved, but email could not be sent.';
                    $noticeType = 'error';

                }


            } else {

                mysqli_stmt_close($stmt);
                $notice =
                    'Unable to save your enquiry.';

                $noticeType = 'error';
            }
        }
    }
}


include 'header.php';

?>
 <style>
        body {
            font-family: Inter, sans-serif;
            background: #fff;
            color: #111
        }

        h1,
        h2,
        h3 {
            font-family: Montserrat, sans-serif
        }

        .red {
            color: #dc2626
        }

        .map {
            height: 610px
        }

        .form-card {
            background: #fff;
            border: 1px solid #d9d9d9;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 18px 55px rgba(0, 0, 0, .08)
        }

        .contact-form label {
            display: block
        }

        .contact-label {
            display: block !important;
            margin-bottom: 8px !important;
            font-size: 12px !important;
            line-height: 16px !important;
            font-weight: 800 !important;
            color: #222 !important
        }

        .contact-field {
            display: block !important;
            width: 100% !important;
            min-height: 48px !important;
            padding: 13px 14px !important;
            border: 1px solid #cfcfcf !important;
            border-radius: 9px !important;
            background: #fff !important;
            color: #111 !important;
            font-size: 14px !important;
            line-height: 20px !important;
            opacity: 1 !important;
            box-shadow: none !important;
            outline: 0 !important
        }

        .contact-field::placeholder {
            color: #999 !important;
            opacity: 1 !important
        }

        .contact-field:focus {
            border-color: #dc2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, .10) !important;
            background: #fff !important
        }

        .contact-textarea {
            min-height: 150px !important;
            resize: vertical !important
        }

        .form-title {
            border-left: 4px solid #dc2626;
            padding-left: 14px
        }

        .form-submit {
            width: 100%;
            min-height: 52px;
            border: 0;
            border-radius: 10px;
            background: #dc2626;
            color: #fff;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s
        }

        .form-submit:hover {
            background: #b91c1c
        }

        .form-divider {
            height: 1px;
            background: #ededed;
            margin: 22px 0
        }

        .leaflet-popup-content {
            font-family: Inter, sans-serif
        }

        @media(max-width:767px) {
            .form-card {
                padding: 22px
            }
        }
    </style>
<br>
    <!-- FORM + HOLOGRAM BANNER -->
    <section class="bg-[#f7f7f7] border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-5 py-14 md:py-18">

            <div class="grid lg:grid-cols-[.95fr_1.05fr] gap-8 items-stretch">

                <!-- HOLOGRAM BANNER -->
                <div class="relative min-h-[560px] rounded-2xl overflow-hidden bg-black">
                    <img
                        src="<?php echo BASE_URL; ?>contact-image/contact-image.webp"
                        alt="Holographic security film"
                        class="absolute inset-0 w-full h-full object-cover"
                        loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-black/10"></div>

                    <div class="relative h-full flex flex-col justify-end p-7 md:p-9 text-white">
                        <span class="inline-flex w-fit px-3 py-1 rounded-full border border-white/30 bg-black/30 text-[10px] uppercase tracking-[.2em] font-bold">
                            Holographic Security
                        </span>

                        <h2 class="text-3xl md:text-4xl font-extrabold mt-4 leading-tight">
                            Make your brand
                            <span class="text-red-500">impossible to ignore.</span>
                        </h2>

                        <p class="mt-4 text-sm md:text-base text-white/80 max-w-lg leading-6">
                            From security holograms and films to authentication and
                            brand-protection applications, connect with our team.
                        </p>

                        <div class="mt-6 flex flex-wrap gap-2">
                            <span class="px-3 py-2 rounded-lg bg-white/10 border border-white/15 text-xs">Security Holograms</span>
                            <span class="px-3 py-2 rounded-lg bg-white/10 border border-white/15 text-xs">Authentication</span>
                            <span class="px-3 py-2 rounded-lg bg-white/10 border border-white/15 text-xs">Brand Protection</span>
                        </div>
                    </div>
                </div>

                <!-- FORM -->
                <div class="form-card">
                    <div class="flex items-start justify-between gap-5">
                        <div>
                            <p class="text-[10px] font-bold tracking-[.22em] uppercase red">Contact Form</p>
                            <h2 class="text-3xl md:text-4xl font-extrabold mt-2">Start a conversation</h2>
                            <p class="text-sm text-gray-500 mt-2">Tell us what you need and our team will get back to you.</p>
                        </div>
                        <div class="hidden sm:flex w-12 h-12 rounded-xl bg-red-600 text-white items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">edit</span>
                        </div>
                    </div>

                    <div class="form-divider"></div>

                    <?php if ($notice): ?>

                        <div id="contactNotice"
                            class="mb-5 rounded-lg px-4 py-3 text-sm
                            <?= $noticeType === 'success'
                                ? 'border border-green-200 bg-green-50 text-green-700'
                                : 'border border-red-200 bg-red-50 text-red-700'
                            ?>">
                            <?= htmlspecialchars($notice) ?>
                        </div>
                    
                    <?php endif; ?>

                    <form method="post" class="contact-form space-y-5">
                        <div class="grid md:grid-cols-2 gap-5">

                            <label>
                                <span class="contact-label">FULL NAME <b class="red">*</b></span>
                                <input name="name" required class="contact-field" placeholder="Enter your full name">
                            </label>

                            <label>
                                <span class="contact-label">EMAIL ADDRESS <b class="red">*</b></span>
                                <input name="email" type="email" required class="contact-field" placeholder="name@company.com">
                            </label>

                            <label>
                                <span class="contact-label">PHONE NUMBER <b class="red">*</b></span>
                                <input name="phone" required class="contact-field" placeholder="+91 XXXXX XXXXX">
                            </label>

                            <label>
                                <span class="contact-label">COMPANY NAME</span>
                                <input name="company" class="contact-field" placeholder="Your company name">
                            </label>

                        </div>

                        <label>
                            <span class="contact-label">ENQUIRY TYPE</span>
                            <select name="type" class="contact-field">
                                <option value="">Select an enquiry type</option>
                                <option>Product Enquiry</option>
                                <option>Brand Protection</option>
                                <option>Authentication Solution</option>
                                <option>Custom Holographic Solution</option>
                                <option>Packaging & Labelling</option>
                                <option>Partnership</option>
                            </select>
                        </label>

                        <label>
                            <span class="contact-label">YOUR REQUIREMENT <b class="red">*</b></span>
                            <textarea name="message" required class="contact-field contact-textarea" placeholder="Tell us about your product, quantity, application or project..."></textarea>
                        </label>

                        <div class="pt-1">
                            <button type="submit" class="form-submit">
                                SEND ENQUIRY &nbsp; →
                            </button>
                        </div>

                        <p class="text-[11px] text-gray-400 text-center">
                            Your details will only be used to respond to your enquiry.
                        </p>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- ONE MAP -->
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-5 py-16 md:py-20">
            <div class="text-center">
                <p class="text-[10px] font-bold tracking-[.22em] uppercase red">Our Locations</p>
                <h2 class="text-3xl md:text-4xl font-extrabold mt-2">Find Us</h2>
                <p class="text-gray-600 mt-3">Both locations are shown on one map.</p>
            </div>


            <div class="mapouter"><div class="gmap_canvas"><iframe class="gmap_iframe" width="1200" height="450" src="https://www.google.com/maps?q=Spaze+I-Tech+Park&amp;z=14&amp;t=m&amp;hl=en&amp;output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe><a href="https://www.tiempodehoy.com/">www.tiempodehoy.com</a></div><style>.mapouter{position:relative;text-align:right;width:1200;height:450}.gmap_canvas{overflow:hidden;background:none!important;width:1200;height:450px}.gmap_iframe{width:1200!important;height:450!important}</style></div>
        </div>
    </section>

    <!-- CTA -->
    <section class="max-w-7xl mx-auto px-5 pb-16">
        <div class="bg-black text-white rounded-2xl px-7 py-8 md:px-10 md:py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <p class="text-[10px] uppercase tracking-[.22em] text-red-500 font-bold">Bajaj Holographics</p>
                <h2 class="text-2xl md:text-3xl font-extrabold mt-2">Secure your brand. Build what's next.</h2>
            </div>
            <a href="#contact-form" class="bg-red-600 hover:bg-red-700 px-6 py-3 rounded-lg font-bold whitespace-nowrap">Get In Touch</a>
        </div>
    </section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const notice = document.getElementById('contactNotice');

    if (notice) {

        setTimeout(function () {

            notice.style.transition = 'opacity 0.5s ease';
            notice.style.opacity = '0';

            setTimeout(function () {
                notice.remove();
            }, 500);

        }, 3000);

    }

});
</script>    

   
    <?php include 'footer.php'; ?>