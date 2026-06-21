<?php
session_start();
include('../db_config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'driver') {
    header("Location: ../passenger/login.php");
    exit();
}

$driver_id = $_SESSION['user_id'];

// 1. Total Completed Earnings (Realized Cash)
$total_query = "SELECT SUM(fare) as total FROM bookings WHERE driver_id = ? AND status = 'completed'";
$stmt = mysqli_prepare($conn, $total_query);
mysqli_stmt_bind_param($stmt, "i", $driver_id);
mysqli_stmt_execute($stmt);
$total_result = mysqli_stmt_get_result($stmt);
$lifetime_earnings = mysqli_fetch_assoc($total_result)['total'] ?? 0;

// 2. Pending Earnings (Started/Accepted but not finished)
$pending_query = "SELECT SUM(fare) as total FROM bookings WHERE driver_id = ? AND status IN ('accepted', 'on_ride', 'started')";
$stmt_p = mysqli_prepare($conn, $pending_query);
mysqli_stmt_bind_param($stmt_p, "i", $driver_id);
mysqli_stmt_execute($stmt_p);
$pending_result = mysqli_stmt_get_result($stmt_p);
$pending_earnings = mysqli_fetch_assoc($pending_result)['total'] ?? 0;

// 3. Combined Trip History (Shows everything so you see your progress)
$history_query = "SELECT b.*, p.full_name as passenger_name 
                  FROM bookings b 
                  LEFT JOIN users p ON b.passenger_id = p.id 
                  WHERE b.driver_id = ? 
                  ORDER BY b.created_at DESC";
$stmt3 = mysqli_prepare($conn, $history_query);
mysqli_stmt_bind_param($stmt3, "i", $driver_id);
mysqli_stmt_execute($stmt3);
$history_result = mysqli_stmt_get_result($stmt3);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Earnings | TaxiStand Driver</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: #f8fafc; display: flex; min-height: 100vh; }

        .sidebar { width: 260px; background: #1e293b; border-right: 1px solid #334155; display: flex; flex-direction: column; position: fixed; height: 100vh; }
        .sidebar-header { padding: 30px; font-size: 22px; font-weight: 800; color: #f1c40f; text-align: center; }
        .nav-links { flex: 1; padding: 20px 0; }
        .nav-item { padding: 15px 30px; display: block; color: #94a3b8; text-decoration: none; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: #0f172a; color: #f1c40f; border-left: 4px solid #f1c40f; }
        .logout { padding: 20px 30px; color: #f87171; text-decoration: none; font-weight: 600; border-top: 1px solid #334155; }
        
        .main-content { flex: 1; padding: 40px; margin-left: 260px; }
        .header-title { margin-bottom: 30px; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: #1e293b; padding: 25px; border-radius: 16px; border: 1px solid #334155; display: flex; align-items: center; gap: 15px; }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .icon-total { background: rgba(74, 222, 128, 0.1); color: #4ade80; }
        .icon-pending { background: rgba(241, 196, 15, 0.1); color: #f1c40f; }
        
        .stat-info .label { color: #94a3b8; font-size: 12px; font-weight: 600; text-transform: uppercase; }
        .stat-info .value { font-size: 28px; font-weight: 800; color: #fff; }

        .content-card { background: #1e293b; border-radius: 16px; border: 1px solid #334155; padding: 20px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        th { text-align: left; padding: 15px; color: #94a3b8; font-size: 11px; text-transform: uppercase; border-bottom: 1px solid #334155; }
        td { padding: 15px; border-bottom: 1px solid #334155; font-size: 14px; }
        
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: capitalize; }
        .status-completed { background: rgba(74, 222, 128, 0.1); color: #4ade80; }
        .status-accepted { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        .status-pending { background: rgba(241, 196, 15, 0.1); color: #f1c40f; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header"><i class="fas fa-steering-wheel"></i> DRIVER HUB</div>
        <div class="nav-links">
            <a href="driver_dashboard.php" class="nav-item"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="assigned_trips.php" class="nav-item"><i class="fas fa-route"></i> Assigned Trips</a>
            <a href="update_trip_status.php" class="nav-item"><i class="fas fa-tasks"></i>&nbsp;&nbsp; Update Trip Status</a>
            <a href="driver_earnings.php" class="nav-item active"><i class="fas fa-wallet"></i> Earnings</a>
            <a href="trip_history.php" class="nav-item active">View Trip History</a>
            <!-- <a href="../logout.php" class="nav-item" style="margin-top: 50px; color: #f87171;"><i class="fas fa-sign-out-alt"></i> Logout</a> -->
        </div>
        <a href="../passenger/logout.php" class="logout"><i class="fas fa-power-off"></i> Go Offline / Logout</a>
    </div>

    <div class="main-content">
        <div class="header-title">
            <h1>Earnings Tracker</h1>
            <p style="color: #94a3b8;">Monitor your completed and upcoming revenue.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-total"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <div class="label">Completed Earnings</div>
                    <div class="value">Rs. <?php echo number_format($lifetime_earnings); ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-pending"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <div class="label">In Progress / Pending</div>
                    <div class="value">Rs. <?php echo number_format($pending_earnings); ?></div>
                </div>
            </div>
        </div>

        <div class="content-card">
            <h3 style="margin-bottom: 20px;">Recent Activity</h3>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Passenger</th>
                        <th>Route</th>
                        <th>Status</th>
                        <th>Fare</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($history_result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($history_result)): ?>
                        <tr>
                            <td style="color: #94a3b8;"><?php echo date('d M, H:i', strtotime($row['created_at'])); ?></td>
                            <td><?php echo htmlspecialchars($row['passenger_name'] ?? 'Customer'); ?></td>
                            <td>
                                <div style="font-size: 12px;"><?php echo htmlspecialchars($row['pickup_location']); ?> →</div>
                                <div style="font-size: 12px; color: #94a3b8;"><?php echo htmlspecialchars($row['drop_location']); ?></div>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $row['status']; ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td style="font-weight: 700; color: <?php echo ($row['status'] == 'completed') ? '#4ade80' : '#f1c40f'; ?>">
                                Rs. <?php echo number_format($row['fare'] ?? 0); ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding: 30px; color: #64748b;">No trips found for your account.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>