<?php
include 'connection.php';
include 'response_template.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['studentid']) && isset($_POST['name']) && isset($_POST['branch']) && isset($_POST['amount'])) {
    $id = $_POST['studentid'];
    $name = $_POST['name'];
    $branch = $_POST['branch'];
    $amount = $_POST['amount'];
    $screenshot_path = "";

    // Handle File Upload
    if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] == UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['screenshot']['tmp_name'];
        $fileName = $_FILES['screenshot']['name'];
        $fileSize = $_FILES['screenshot']['size'];
        $fileType = $_FILES['screenshot']['type'];
        
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        
        // Allowed extension list
        $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg', 'webp');
        if (in_array($fileExtension, $allowedfileExtensions)) {
            // Directory where uploaded screenshots will be saved
            $uploadFileDir = './uploads/';
            
            // Create directory if it doesn't exist
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }
            
            // Create a unique name
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $dest_path = $uploadFileDir . $newFileName;
            
            if(move_uploaded_file($fileTmpPath, $dest_path)) {
                $screenshot_path = $dest_path;
            } else {
                render_response(
                    false, 
                    "Upload Failed", 
                    "There was an error moving the uploaded screenshot to the server directory.", 
                    "Online_fee.html"
                );
                $conn->close();
                exit();
            }
        } else {
            render_response(
                false, 
                "Invalid File Type", 
                "Upload failed. Only JPG, JPEG, PNG, WEBP, and GIF images are allowed.", 
                "Online_fee.html"
            );
            $conn->close();
            exit();
        }
    } else {
        render_response(
            false, 
            "File Required", 
            "Please upload a payment verification screenshot.", 
            "Online_fee.html"
        );
        $conn->close();
        exit();
    }
    
    $stmt = $conn->prepare("INSERT INTO `online_fee` (`Id`, `Name`, `Branch`, `amount`, `screenshot_path`) VALUES (?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sssss", $id, $name, $branch, $amount, $screenshot_path);
        if ($stmt->execute()) {
            render_response(
                true, 
                "Payment Submitted", 
                "Thanks for your payment, Mr/Ms. $name. Your verification screenshot has been uploaded and payment is pending approval.", 
                "Dashboard.html"
            );
        } else {
            render_response(
                false, 
                "Payment Failed", 
                "Unable to record payment details. Please check your information and try again.", 
                "Online_fee.html", 
                $stmt->error
            );
        }
        $stmt->close();
    } else {
        render_response(
            false, 
            "Database Error", 
            "Failed to prepare SQL query statement.", 
            "Online_fee.html", 
            $conn->error
        );
    }
} else {
    render_response(
        false, 
        "Invalid Request", 
        "No payment details were received.", 
        "Online_fee.html"
    );
}

$conn->close();
?>
