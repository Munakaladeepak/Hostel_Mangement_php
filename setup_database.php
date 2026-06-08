<?php
// Prevent running database setup on the live server to protect data
$is_local = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1']) || (substr($_SERVER['HTTP_HOST'], 0, 8) === '192.168.');
if (!$is_local) {
    die("Error: The setup_database.php script is only allowed to run on a local development server (localhost) to prevent accidental data loss on the live website.");
}

header('Content-Type: text/html; charset=utf-8');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hostel_management";

echo "<html><head><title>Database Setup</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "</head><body class='bg-light'><div class='container my-5'><div class='card shadow'><div class='card-header bg-primary text-white'><h2>Hostel Management Database Setup</h2></div><div class='card-body'>";

// 1. Establish connection to MySQL server without database
$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {
    echo "<div class='alert alert-danger'>Connection failed: " . htmlspecialchars($conn->connect_error) . "</div>";
    echo "</div></div></div></body></html>";
    exit();
}
echo "<div class='alert alert-success'>Successfully connected to local MySQL server.</div>";

// 2. Create database
$sql = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8 COLLATE utf8_general_ci";
if ($conn->query($sql) === TRUE) {
    echo "<div class='alert alert-success'>Database <strong>$dbname</strong> created or already exists.</div>";
} else {
    echo "<div class='alert alert-danger'>Error creating database: " . htmlspecialchars($conn->error) . "</div>";
    $conn->close();
    echo "</div></div></div></body></html>";
    exit();
}

// 3. Select database
$conn->select_db($dbname);

// 4. Create Tables (with DROP TABLE IF EXISTS to allow schema modifications)
$conn->query("DROP TABLE IF EXISTS `staffdataentry`");
$conn->query("DROP TABLE IF EXISTS `outingpermission`");
$conn->query("DROP TABLE IF EXISTS `online_fee`");
$conn->query("DROP TABLE IF EXISTS `onlinecomplaint`");
$conn->query("DROP TABLE IF EXISTS `login`");

$tables = [
    "login" => "CREATE TABLE `login` (
        `Email` VARCHAR(255) NOT NULL,
        `password` VARCHAR(255) NOT NULL,
        `Phone` VARCHAR(20) DEFAULT NULL,
        PRIMARY KEY (`Email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;",
    
    "onlinecomplaint" => "CREATE TABLE `onlinecomplaint` (
        `id_auto` INT AUTO_INCREMENT PRIMARY KEY,
        `Name` VARCHAR(255) NOT NULL,
        `ID` VARCHAR(50) NOT NULL,
        `Branch` VARCHAR(100) DEFAULT NULL,
        `group` VARCHAR(100) DEFAULT NULL,
        `Complaint` TEXT DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;",
    
    "online_fee" => "CREATE TABLE `online_fee` (
        `id_auto` INT AUTO_INCREMENT PRIMARY KEY,
        `Id` VARCHAR(50) NOT NULL,
        `Name` VARCHAR(255) NOT NULL,
        `Branch` VARCHAR(100) DEFAULT NULL,
        `amount` VARCHAR(50) NOT NULL,
        `screenshot_path` VARCHAR(255) DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;",
    
    "outingpermission" => "CREATE TABLE `outingpermission` (
        `id_auto` INT AUTO_INCREMENT PRIMARY KEY,
        `Id` VARCHAR(50) NOT NULL,
        `Name` VARCHAR(255) NOT NULL,
        `Branch` VARCHAR(100) DEFAULT NULL,
        `Phonenumber` VARCHAR(20) DEFAULT NULL,
        `Reason` TEXT DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;",
    
    "staffdataentry" => "CREATE TABLE `staffdataentry` (
        `id_auto` INT AUTO_INCREMENT PRIMARY KEY,
        `Name` VARCHAR(255) NOT NULL,
        `Phone` VARCHAR(20) NOT NULL,
        `branch` VARCHAR(100) DEFAULT NULL,
        `cource` VARCHAR(100) DEFAULT NULL,
        `subject` VARCHAR(100) DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;"
];

foreach ($tables as $name => $query) {
    if ($conn->query($query) === TRUE) {
        echo "<div class='text-success'>✓ Table <strong>$name</strong> initialized successfully.</div>";
    } else {
        echo "<div class='text-danger'>✗ Error creating table <strong>$name</strong>: " . htmlspecialchars($conn->error) . "</div>";
    }
}

// 5. Seed default test user
$test_email = "admin@gmail.com";
$test_password = "admin123";
$test_phone = "1234567890";

// Check if user already exists
$check_sql = "SELECT * FROM `login` WHERE `Email` = '$test_email'";
$res = $conn->query($check_sql);
if ($res && $res->num_rows == 0) {
    $insert_sql = "INSERT INTO `login` (`Email`, `password`, `Phone`) VALUES ('$test_email', '$test_password', '$test_phone')";
    if ($conn->query($insert_sql) === TRUE) {
        echo "<div class='alert alert-info mt-3'>Seeded default user credentials:<br><strong>Email:</strong> $test_email<br><strong>Password:</strong> $test_password</div>";
    } else {
        echo "<div class='alert alert-warning mt-3'>Could not seed default user: " . htmlspecialchars($conn->error) . "</div>";
    }
} else {
    echo "<div class='alert alert-info mt-3'>Default test user already exists.</div>";
}

$conn->close();
echo "<hr><div class='d-grid gap-2'><a href='index.html' class='btn btn-success'>Go to Login Page</a></div>";
echo "</div></div></div></body></html>";
?>
