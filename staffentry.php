<?php
include 'connection.php';
include 'response_template.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name']) && isset($_POST['sub']) && isset($_POST['cource']) && isset($_POST['branch']) && isset($_POST['phone'])) {
    $name = $_POST['name'];
    $subject = $_POST['sub'];
    $branch = $_POST['branch'];
    $phone = $_POST['phone'];
    $cource = $_POST['cource'];
    
    $stmt = $conn->prepare("INSERT INTO `staffdataentry` (`Name`, `Phone`, `branch`, `cource`, `subject`) VALUES (?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sssss", $name, $phone, $branch, $cource, $subject);
        if ($stmt->execute()) {
            render_response(
                true, 
                "Staff Registered", 
                "Staff member $name has been registered successfully.", 
                "staff_data_management.html"
            );
        } else {
            render_response(
                false, 
                "Registration Failed", 
                "Unable to register staff member due to a server database error.", 
                "staffentry.html", 
                $stmt->error
            );
        }
        $stmt->close();
    } else {
        render_response(
            false, 
            "Database Error", 
            "Failed to prepare SQL query statement.", 
            "staffentry.html", 
            $conn->error
        );
    }
} else {
    render_response(
        false, 
        "Invalid Request", 
        "No staff registration details were received.", 
        "staffentry.html"
    );
}

$conn->close();
?>