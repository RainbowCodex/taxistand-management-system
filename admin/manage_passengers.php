<?php
include('../db_config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../passenger/login.php");
    exit();
}

// Handle Delete Logic
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM passengers WHERE passenger_id = $id AND role = 'user'");
    header("Location: manage_passengers.php?msg=deleted");
    exit();
}

// Fetch Passengers
$result = $conn->query("SELECT * FROM passengers WHERE role = 'user' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Passengers | TaxiStand Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #1e293b; padding: 40px; }
        
        .container { max-width: 1100px; margin: auto; }
        
        /* TaxiStand Branded Header */
        .branding-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; }
        .logo-area { display: flex; align-items: center; gap: 15px; }
        .logo-area i { font-size: 35px; color: #f1c40f; }
        .logo-area h2 { font-size: 24px; color: #0f172a; text-transform: uppercase; letter-spacing: 1px; }

        .btn-back { text-decoration: none; color: #64748b; font-weight: 600; transition: 0.3s; }
        .btn-back:hover { color: #f1c40f; }

        /* Table Card */
        .table-card { background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #e2e8f0; }
        .table-header { background: #0f172a; color: white; padding: 20px 25px; display: flex; align-items: center; gap: 10px; }
        .table-header i { color: #f1c40f; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px 25px; background: #1e293b; color: #94a3b8; font-size: 13px; text-transform: uppercase; }
        td { padding: 18px 25px; border-bottom: 1px solid #f1f5f9; font-size: 15px; }
        
        .user-name { font-weight: 700; color: #0f172a; }
        .user-email { color: #64748b; font-size: 14px; }
        
        /* Action Buttons */
        .btn-delete { 
            background: rgba(239, 68, 68, 0.1); color: #ef4444; text-decoration: none; 
            padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 13px;
            transition: 0.3s; border: 1px solid transparent;
        }
        .btn-delete:hover { background: #ef4444; color: white; }

        .status-badge { background: #dcfce7; color: #16a34a; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; }
    </style>
</head>
<body>

<div class="container">
    <div class="branding-header">
        <div class="logo-area">
            <i class="fas fa-taxi"></i>
            <h2>TaxiStand <span style="color:#64748b; font-weight:400;">| Admin</span></h2>
        </div>
        <a href="admin_dashboard.php" class="btn-back"><i class="fas fa-chevron-left"></i> Back to Dashboard</a>
    </div>

    <div class="table-card">
        <div class="table-header">
            <i class="fas fa-users-gear"></i>
            <h3>Passenger Management</h3>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Passenger</th>
                    <th>Contact Info</th>
                    <th>Joined Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="user-name"><?php echo htmlspecialchars($row['name']); ?></div>
                            <div style="font-size: 12px; color: #94a3b8;">ID: #<?php echo $row['passenger_id']; ?></div>
                        </td>
                        <td>
                            <div class="user-email"><?php echo htmlspecialchars($row['email']); ?></div>
                            <div style="font-size: 13px; color: #0f172a;"><?php echo $row['phone']; ?></div>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        <td><span class="status-badge">Verified</span></td>
                        <td>
                            <a href="manage_passengers.php?delete_id=<?php echo $row['passenger_id']; ?>" 
                               class="btn-delete" onclick="return confirm('Permanently delete this passenger?')">
                               <i class="fas fa-trash-can"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center; padding: 50px; color: #94a3b8;">No passengers registered yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>