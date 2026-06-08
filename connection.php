<?php
// Enable error reporting to diagnose HTTP 500 issues on the live server
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Determine if running on localhost/local IP or live server
$is_local = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1']) || (substr($_SERVER['HTTP_HOST'], 0, 8) === '192.168.');

if ($is_local) {
    // ----------------------------------------------------
    // LOCAL SERVER SETTINGS (XAMPP / WAMP)
    // ----------------------------------------------------
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "hostel_management";
} else {
    // ----------------------------------------------------
    // LIVE SERVER SETTINGS
    // ----------------------------------------------------
    $servername = "sql305.byetcluster.com";
    $username = "ezyro_42107687";
    $password = "cab94c3f";
    $dbname = "ezyro_42107687_Hotel_management";
}

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>