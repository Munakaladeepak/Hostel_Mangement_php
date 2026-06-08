<?php
include 'connection.php';
include 'response_template.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['StudentID']) && isset($_POST['Name']) && isset($_POST['Branch']) && isset($_POST['Phonenumber']) && isset($_POST['Reason'])) {
    $studentID = $_POST['StudentID'];
    $name = $_POST['Name'];
    $Branch = $_POST['Branch'];
    $phonenumber = $_POST['Phonenumber'];
    $Reason = $_POST['Reason'];

    $stmt = $conn->prepare("INSERT INTO `outingpermission` (`Id`, `Name`, `Branch`, `Phonenumber`, `Reason`) VALUES (?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sssss", $studentID, $name, $Branch, $phonenumber, $Reason);
        if ($stmt->execute()) {
            render_response(
                true, 
                "Outing Requested", 
                "Your outing request has been successfully sent to the management, Mr/Ms. $name. You will receive a response within 1 or 2 hours.", 
                "Dashboard.html"
            );
        } else {
            render_response(
                false, 
                "Request Failed", 
                "Unable to submit outing request due to a server issue. Please try again.", 
                "Outing_permission.html", 
                $stmt->error
            );
        }
        $stmt->close();
    } else {
        render_response(
            false, 
            "Database Error", 
            "Failed to prepare SQL query statement.", 
            "Outing_permission.html", 
            $conn->error
        );
    }
} else {
    render_response(
        false, 
        "Invalid Request", 
        "No outing request details were received.", 
        "Outing_permission.html"
    );
}

$conn->close();
?>