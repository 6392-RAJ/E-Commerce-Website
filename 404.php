<?php
http_response_code(404);
$noindex   = true;
$pageTitle = 'Page Not Found | Bajaj Holographics';
$pageDesc  = 'The page you are looking for does not exist.';
include __DIR__ . '/header.php'; // apne header ka sahi path dijiye
?>
<body>
  <div style="text-align:center; padding:80px 20px;">
    <h1>Page not found</h1>
    <p>Aap jis page ko dhoond rahe hain wo exist nahi karta.</p>
    <p>Aap 5 second mein homepage par bhej diye jayenge.</p>
    <a href="/" class="btn btn-primary">Go to Homepage</a>
  </div>
  <script>setTimeout(function () { window.location.href = '/'; }, 1000);</script>
</body>
</html>