<?php
date_default_timezone_set('Asia/Kolkata');

$host="localhost";
$user="ospacinc_bajajholographic";
$password="Bajaj@#786";
$database="ospacinc_bajajcom";

$conn=mysqli_connect($host,$user,$password,$database);
if(!$conn)
{
    die("Database is Not Connected: " . mysqli_connect_error());
}

// Set MySQL session timezone to Indian Standard Time
if (!mysqli_query($conn, "SET time_zone = '+05:30'")) {
    error_log("Unable to set MySQL timezone: " . mysqli_error($conn));
}

?>