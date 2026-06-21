<?php
include('../db_config.php');

// Security Check: Only allow Admins
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../passenger/login.php");
    exit();
}

// Logic: Update Booking Status
if (isset($_POST['update_status'])) {
    $b_id = intval($_POST['booking_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $conn->query("UPDATE bookings SET status = '$new_status' WHERE booking_id = $b_id");
    header("Location: all_bookings.php?msg=updated");
    exit();
}

// Fetch all Bookings - UPDATED QUERY TO FIX WARNING
// We join with 'passengers' table to get the 'name' and alias it as 'passenger_name'
$bookings = $conn->query("
    SELECT 
        b.*, 
        p.name as passenger_name, 
        t.vehicle_number 
    FROM bookings b 
    LEFT JOIN passengers p ON b.passenger_id = p.passenger_id 
    LEFT JOIN taxis t ON b.taxi_id = t.taxi_id 
    ORDER BY b.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Bookings | TaxiStand Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; display: flex; min-height: 100vh; }

        /* Sidebar - Matching image_245fbe.png */
        .sidebar { width: 280px; background: #0f172a; color: white; display: flex; flex-direction: column; position: fixed; height: 100vh; }
        .sidebar-header { padding: 30px; font-size: 20px; font-weight: 800; color: #f1c40f; border-bottom: 1px solid #1e293b; }
        .nav-links { flex: 1; padding: 20px 0; }
        .nav-item { padding: 15px 30px; display: block; color: #94a3b8; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; }
        .nav-item:hover, .nav-item.active { background: #1e293b; color: #fff; border-left: 4px solid #f1c40f; }
        .logout { padding: 20px 30px; color: #f87171; text-decoration: none; font-weight: 600; border-top: 1px solid #1e293b; }

        /* Main Content */
        .main-content { flex: 1; padding: 40px; margin-left: 280px; }
        .header-bar { margin-bottom: 30px; }
        .table-container { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { text-align: left; padding: 12px; border-bottom: 2px solid #f1f5f9; color: #64748b; font-size: 13px; }
        td { padding: 15px 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }

        /* Status Badges */
        .badge { padding: 5px 10px; border-radius: 6px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .status-Pending { background: #fef9c3; color: #ca8a04; }
        .status-Accepted { background: #e0f2fe; color: #0ea5e9; }
        .status-Completed { background: #dcfce7; color: #16a34a; }
        .status-Cancelled { background: #fee2e2; color: #ef4444; }

        .update-form { display: flex; gap: 5px; }
        select { padding: 5px; border-radius: 4px; border: 1px solid #cbd5e1; font-size: 12px; }
        .btn-go { background: #0f172a; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header"><i class="fas fa-taxi"></i> ADMIN PORTAL</div>
        <div class="nav-links">
            <a href="admin_dashboard.php" class="nav-item"><i class="fas fa-chart-line"></i>&nbsp;&nbsp; Dashboard</a>
            <a href="manage_passengers.php" class="nav-item"><i class="fas fa-users"></i>&nbsp;&nbsp; Manage Passengers</a>
            <a href="manage_drivers.php" class="nav-item"><i class="fas fa-id-card"></i>&nbsp;&nbsp; Manage Drivers</a>
            <a href="manage_taxis.php" class="nav-item"><i class="fas fa-car-side"></i>&nbsp;&nbsp; Manage Taxis</a>
            <a href="assign_drivers.php" class="nav-item active"><i class="fas fa-handshake"></i>&nbsp;&nbsp; Assign Drivers</a>
            <a href="all_bookings.php" class="nav-item active"><i class="fas fa-clipboard-list"></i>&nbsp;&nbsp; All Bookings</a>
            <a href="reports.php" class="nav-item"><i class="fas fa-file-invoice-dollar"></i>&nbsp;&nbsp; Reports</a>
        </div>
        <a href="../passenger/logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header-bar">
            <h1>Ride Bookings</h1>
            <p style="color: #64748b;">Monitor and manage all passenger trip requests</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Passenger</th>
                        <th>Route (From -> To)</th>
                        <th>Taxi No.</th>
                        <th>Status</th>
                        <th>Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($bookings && $bookings->num_rows > 0): ?>
                        <?php while($row = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['passenger_name'] ?? 'Guest/Unknown'); ?></strong></td>
                            <td>
                                <small><?php echo htmlspecialchars($row['pickup_location']); ?></small> <br>
                                <i class="fas fa-arrow-down" style="font-size: 10px; color: #94a3b8;"></i> <br>
                                <small><?php echo htmlspecialchars($row['drop_location']); ?></small>
                            </td>
                            <td><?php echo $row['vehicle_number'] ?? 'Not Assigned'; ?></td>
                            <td>
                                <span class="badge status-<?php echo $row['status']; ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" class="update-form">
                                    <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                                    <select name="status">
                                        <option value="Pending" <?php if($row['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                        <option value="Accepted" <?php if($row['status'] == 'Accepted') echo 'selected'; ?>>Accepted</option>
                                        <option value="Completed" <?php if($row['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                                        <option value="Cancelled" <?php if($row['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn-go">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align: center; padding: 20px; color: #94a3b8;">No bookings found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>