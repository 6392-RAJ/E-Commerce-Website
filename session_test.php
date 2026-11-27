<?php

session_start();

echo "<h2>Session Test</h2>";

echo "<pre>";

echo "SESSION ID:\n";
echo session_id();

echo "\n\nSESSION DATA:\n";
print_r($_SESSION);

echo "\n\nCOOKIE:\n";
print_r($_COOKIE);

echo "\n\nSESSION COOKIE NAME:\n";
echo session_name();

echo "\n\nSESSION SAVE PATH:\n";
echo session_save_path();

echo "</pre>";