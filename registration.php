<?php
include 'connection.php';
include 'response_template.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Email']) && isset($_POST['phone']) && isset($_POST['password'])) {
    $Email = $_POST['Email'];
    $phone = $_POST['phone'];
    $pass = $_POST['password'];
    
    $stmt = $conn->prepare("INSERT INTO `login` (`Email`, `password`, `Phone`) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sss", $Email, $pass, $phone);
        if ($stmt->execute()) {
            render_response(
                true, 
                "Account Created", 
                "Your student account has been created successfully. You can now log in using your credentials.", 
                "index.html"
            );
        } else {
            render_response(
                false, 
                "Registration Failed", 
                "Could not create account. The email might already be registered.", 
                "Registration.html", 
                $stmt->error
            );
        }
        $stmt->close();
    } else {
        render_response(
            false, 
            "Database Error", 
            "Failed to prepare SQL query statement.", 
            "Registration.html", 
            $conn->error
        );
    }
} else {
    render_response(
        false, 
        "Invalid Request", 
        "No registration details were received.", 
        "Registration.html"
    );
}

$conn->close();
?>