<?php
include 'connection.php';
include 'response_template.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["Name"]) && isset($_POST["ID"]) && isset($_POST["branch"]) && isset($_POST["Group"]) && isset($_POST["complaint"])) {
    $name = $_POST["Name"];
    $id = $_POST["ID"];
    $Branch = $_POST["branch"];
    $Group = $_POST["Group"];
    $Complaint = $_POST["complaint"];

    // Correct prepared statement using placeholders (?) and backticking reserved word 'group'
    $sql = "INSERT INTO `onlinecomplaint` (`Name`, `ID`, `Branch`, `Complaint`, `group`) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        // Fix binding types format string to "sssss" to match 5 parameters
        $stmt->bind_param("sssss", $name, $id, $Branch, $Complaint, $Group);
        if ($stmt->execute()) {
            render_response(
                true, 
                "Complaint Registered", 
                "Your complaint has been successfully registered, Mr/Ms. $name. The hostel management will review it shortly.", 
                "Dashboard.html"
            );
        } else {
            render_response(
                false, 
                "Submission Failed", 
                "Unable to submit complaint details due to a database error.", 
                "Online_complain.html", 
                $stmt->error
            );
        }
        $stmt->close();
    } else {
        render_response(
            false, 
            "Database Error", 
            "Failed to prepare SQL query statement.", 
            "Online_complain.html", 
            $conn->error
        );
    }
} else {
    render_response(
        false, 
        "Invalid Request", 
        "No complaint registration details were received.", 
        "Online_complain.html"
    );
}

$conn->close();
?>