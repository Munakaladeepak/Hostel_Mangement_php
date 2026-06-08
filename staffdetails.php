<?php
include 'connection.php';

// Handle Delete Request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    $delete_stmt = $conn->prepare("DELETE FROM `staffdataentry` WHERE `id_auto` = ?");
    if ($delete_stmt) {
        $delete_stmt->bind_param("i", $delete_id);
        $delete_stmt->execute();
        $delete_stmt->close();
    }
    header("Location: staffdetails.php");
    exit;
}

// Fetch Search Term
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = "SELECT * FROM `staffdataentry`";
if (!empty($search)) {
    $sql .= " WHERE `Name` LIKE ? OR `subject` LIKE ? OR `branch` LIKE ? OR `cource` LIKE ?";
}
$sql .= " ORDER BY `id_auto` DESC";

$stmt = $conn->prepare($sql);
if ($stmt) {
    if (!empty($search)) {
        $like_search = "%$search%";
        $stmt->bind_param("ssss", $like_search, $like_search, $like_search, $like_search);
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
    <title>Staff Details Portal</title>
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

        /* Navigation Buttons */
        .btn-back-link {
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

        .btn-back-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(-3px);
        }

        .btn-action-add {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: white;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-action-add:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
        }
    </style>
</head>
<body>

<div class="container-fluid max-w-7xl mx-auto">

    <!-- Header Actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex gap-2">
            <a href="admin.html" class="btn-back-link">
                <i class="fa fa-arrow-left"></i> Admin Panel
            </a>
            <a href="staff_data_management.html" class="btn-back-link text-info">
                <i class="fa fa-users-cog"></i> Staff Management
            </a>
        </div>
        <h1 class="m-0 fs-2"><i class="fa fa-user-tie text-primary me-2"></i>Staff Directory</h1>
    </div>

    <!-- Admin Content Box -->
    <div class="admin-container">
        
        <!-- Search and filters -->
        <div class="row align-items-center mb-4 g-3">
            <div class="col-md-9">
                <form method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control search-input" 
                               placeholder="Search by Staff Name, Subject, Branch, or Course..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                        <button class="btn search-btn" type="submit">
                            <i class="fa fa-search"></i> Search
                        </button>
                        <?php if (!empty($search)): ?>
                            <a href="staffdetails.php" class="btn btn-secondary d-flex align-items-center justify-content-center" style="border-radius: 0 12px 12px 0; margin-left: 2px;">
                                <i class="fa fa-times"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            <div class="col-md-3 text-md-end">
                <a href="staffentry.html" class="btn-action-add">
                    <i class="fa fa-plus"></i> Add New Staff
                </a>
            </div>
        </div>

        <!-- Data Table -->
        <div class="table-responsive">
            <table class="table custom-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Auto ID</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Branch</th>
                        <th>Course</th>
                        <th>Subject</th>
                        <th style="width: 100px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['id_auto']; ?></td>
                                <td class="fw-semibold text-info"><?php echo htmlspecialchars($row['Name']); ?></td>
                                <td><span class="font-monospace"><?php echo htmlspecialchars($row['Phone']); ?></span></td>
                                <td><?php echo htmlspecialchars($row['branch']); ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['cource']); ?></span></td>
                                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                <td class="text-center">
                                    <a href="staffdetails.php?delete_id=<?php echo $row['id_auto']; ?>" 
                                       class="btn-action-delete" 
                                       onclick="return confirm('Are you sure you want to delete this staff member record? This action cannot be undone.')">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa fa-info-circle fs-3 mb-2 d-block"></i>
                                No staff records found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>
