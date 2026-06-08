<?php
include 'connection.php';
include 'response_template.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usename = isset($_POST['Username']) ? trim($_POST['Username']) : '';
    $pass = isset($_POST['Password']) ? trim($_POST['Password']) : '';

    if (empty($usename) || empty($pass)) {
        render_response(
            false,
            "Login Failed",
            "Please fill in both the username/email and password fields.",
            "index.html",
            "Empty credentials submitted."
        );
        exit;
    }

    // Use prepared statement to query safely
    $stmt = $conn->prepare("SELECT * FROM `login` WHERE `Email` = ? AND `password` = ?");
    if ($stmt) {
        $stmt->bind_param("ss", $usename, $pass);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            // Success: redirect to Dashboard
            header("Location: Dashboard.html");
            exit;
        } else {
            // Failure: Render styled error page using response_template
            render_response(
                false,
                "Login Failed",
                "Invalid username or password. Please try again.",
                "index.html",
                "No records matched the provided credentials."
            );
            exit;
        }
        $stmt->close();
    } else {
        // Query compilation error
        render_response(
            false,
            "System Error",
            "Failed to execute login verification. Please contact the administrator.",
            "index.html",
            "Database error: " . $conn->error
        );
        exit;
    }
} else {
    // Redirect to index if accessed directly
    header("Location: index.html");
    exit;
}
$conn->close();
?>