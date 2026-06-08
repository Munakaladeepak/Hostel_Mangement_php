<?php
include 'connection.php';

// Handle Delete Request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // First retrieve screenshot path to delete the file
    $stmt = $conn->prepare("SELECT `screenshot_path` FROM `online_fee` WHERE `id_auto` = ?");
    if ($stmt) {
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $row = $res->fetch_assoc()) {
            if (!empty($row['screenshot_path']) && file_exists($row['screenshot_path'])) {
                @unlink($row['screenshot_path']);
            }
        }
        $stmt->close();
    }
    
    $delete_stmt = $conn->prepare("DELETE FROM `online_fee` WHERE `id_auto` = ?");
    if ($delete_stmt) {
        $delete_stmt->bind_param("i", $delete_id);
        $delete_stmt->execute();
        $delete_stmt->close();
    }
    header("Location: admin_fee.php");
    exit;
}

// Fetch Search Term
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = "SELECT * FROM `online_fee`";
if (!empty($search)) {
    $sql .= " WHERE `Name` LIKE ? OR `Id` LIKE ?";
}
$sql .= " ORDER BY `id_auto` DESC";

$stmt = $conn->prepare($sql);
if ($stmt) {
    if (!empty($search)) {
        $like_search = "%$search%";
        $stmt->bind_param("ss", $like_search, $like_search);
    }
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql); // fallback
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fee Payments Admin Panel</title>
    <!-- Google Fonts & Bootstrap Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            min-height: 100vh;
            color: #f8fafc;
            padding: 40px 20px;
        }

        /* Glassmorphic Container */
        .admin-container {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            padding: 40px;
            margin-bottom: 30px;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            font-weight: 700;
            letter-spacing: 0.5px;
            background: linear-gradient(to right, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Search Bar styling */
        .search-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #f8fafc;
            border-radius: 12px 0 0 12px;
            padding: 12px 20px;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #818cf8;
            box-shadow: 0 0 15px rgba(129, 140, 248, 0.2);
            color: #f8fafc;
            outline: none;
        }

        .search-btn {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            border: none;
            color: white;
            border-radius: 0 12px 12px 0;
            padding: 0 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* Table Styling */
        .custom-table {
            background: transparent;
            color: #f8fafc;
            border-collapse: separate;
            border-spacing: 0 10px;
            margin-top: 15px;
        }

        .custom-table thead th {
            background: rgba(255, 255, 255, 0.05);
            border: none;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
            padding: 16px;
        }

        .custom-table thead th:first-child {
            border-radius: 12px 0 0 12px;
        }

        .custom-table thead th:last-child {
            border-radius: 0 12px 12px 0;
        }

        .custom-table tbody tr {
            background: rgba(255, 255, 255, 0.02);
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .custom-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.06);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .custom-table tbody td {
            border: none;
            padding: 18px 16px;
            vertical-align: middle;
            font-size: 14px;
        }

        .custom-table tbody tr td:first-child {
            border-radius: 12px 0 0 12px;
            font-weight: 600;
        }

        .custom-table tbody tr td:last-child {
            border-radius: 0 12px 12px 0;
        }

        /* Screenshot Button */
        .btn-view-screenshot {
            background: rgba(56, 189, 248, 0.1);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-view-screenshot:hover {
            background: #38bdf8;
            color: #0f172a;
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.4);
        }

        /* Action Buttons */
        .btn-action-delete {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .btn-action-delete:hover {
            background: #ef4444;
            color: white;
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.4);
        }

        /* Back to Admin Panel Link */
        .btn-back-admin {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-back-admin:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(-3px);
        }

        /* Custom Modal styling */
        .screenshot-modal {
            display: none;
            position: fixed;
            z-index: 1050;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(9, 13, 22, 0.85);
            backdrop-filter: blur(10px);
            align-items: center;
            justify-content: center;
            animation: fadeInModal 0.3s ease-out;
            padding: 20px;
        }

        @keyframes fadeInModal {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .screenshot-content-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            max-width: 650px;
            width: 100%;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            position: relative;
        }

        .screenshot-header {
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .screenshot-close {
            color: #94a3b8;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.2s;
            background: none;
            border: none;
        }

        .screenshot-close:hover {
            color: #f8fafc;
        }

        .screenshot-body {
            padding: 20px;
            text-align: center;
            max-height: 70vh;
            overflow-y: auto;
        }

        .screenshot-body img {
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

<div class="container-fluid max-w-7xl mx-auto">

    <!-- Header Actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <a href="admin.html" class="btn-back-admin">
            <i class="fa fa-arrow-left"></i> Back to Admin Panel
        </a>
        <h1 class="m-0 fs-2"><i class="fa fa-receipt text-primary me-2"></i>Fee Payments List</h1>
    </div>

    <!-- Admin Content Box -->
    <div class="admin-container">
        
        <!-- Search and filters -->
        <form method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control search-input" 
                       placeholder="Search by Student ID or Name..." 
                       value="<?php echo htmlspecialchars($search); ?>">
                <button class="btn search-btn" type="submit">
                    <i class="fa fa-search"></i> Search
                </button>
                <?php if (!empty($search)): ?>
                    <a href="admin_fee.php" class="btn btn-secondary d-flex align-items-center justify-content-center" style="border-radius: 0 12px 12px 0; margin-left: 2px;">
                        <i class="fa fa-times"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Data Table -->
        <div class="table-responsive">
            <table class="table custom-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Auto ID</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Branch</th>
                        <th>Amount Paid</th>
                        <th>Screenshot</th>
                        <th style="width: 100px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['id_auto']; ?></td>
                                <td><span class="text-info font-monospace"><?php echo htmlspecialchars($row['Id']); ?></span></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($row['Name']); ?></td>
                                <td><?php echo htmlspecialchars($row['Branch']); ?></td>
                                <td class="text-success fw-bold">₹<?php echo htmlspecialchars($row['amount']); ?></td>
                                <td>
                                    <?php if (!empty($row['screenshot_path'])): ?>
                                        <button class="btn-view-screenshot" onclick="openScreenshotModal('<?php echo htmlspecialchars($row['screenshot_path']); ?>', '<?php echo htmlspecialchars(addslashes($row['Name'])); ?>')">
                                            <i class="fa fa-image me-1"></i> View Image
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted"><i class="fa fa-ban me-1"></i> No image</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="admin_fee.php?delete_id=<?php echo $row['id_auto']; ?>" 
                                       class="btn-action-delete" 
                                       onclick="return confirm('Are you sure you want to delete this payment record? This action cannot be undone.')">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa fa-info-circle fs-3 mb-2 d-block"></i>
                                No fee payment records found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

<!-- Screenshot Modal -->
<div id="screenshotModal" class="screenshot-modal" onclick="closeScreenshotModal(event)">
    <div class="screenshot-content-card" onclick="event.stopPropagation()">
        <div class="screenshot-header">
            <h5 class="m-0" id="modalTitle">Payment Screenshot</h5>
            <button class="screenshot-close" onclick="closeScreenshotModal(event)">&times;</button>
        </div>
        <div class="screenshot-body">
            <img id="modalImage" src="" alt="Screenshot">
        </div>
    </div>
</div>

<script>
    function openScreenshotModal(path, studentName) {
        document.getElementById('modalImage').src = path;
        document.getElementById('modalTitle').innerText = "Payment Screenshot - " + studentName;
        document.getElementById('screenshotModal').style.display = 'flex';
    }

    function closeScreenshotModal(event) {
        document.getElementById('screenshotModal').style.display = 'none';
        document.getElementById('modalImage').src = '';
    }

    // Escape key closes modal
    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") {
            closeScreenshotModal();
        }
    });
</script>

</body>
</html>
