<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

session_start();

echo "BEFORE HEADER<br>";

include 'header.php';

echo "<br>AFTER HEADER";