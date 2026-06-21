<?php
session_start();
include('../db_config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'driver') {
    header("Location: ../passenger/login.php");
    exit();
}

$driver_id = $_SESSION['user_id'];

// Get filter from URL
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Build the query
$query = "SELECT b.*, u.full_name as passenger_name 
          FROM bookings b 
          LEFT JOIN users u ON b.passenger_id = u.id 
          WHERE b.driver_id = ?";

if ($status_filter !== 'all') {
    $query .= " AND b.status = ?";
}

$query .= " ORDER BY b.created_at DESC";

$stmt = mysqli_prepare($conn, $query);

if ($status_filter !== 'all') {
    mysqli_stmt_bind_param($stmt, "is", $driver_id, $status_filter);
} else {
    mysqli_stmt_bind_param($stmt, "i", $driver_id);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Calculate Total Earnings for the current view
$total_earnings = 0;
$trips = [];
while ($row = mysqli_fetch_assoc($result)) {
    $trips[] = $row;
    if ($row['status'] == 'completed') {
        $total_earnings += $row['fare'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip History | TaxiStand</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #f1c40f; --dark: #0f172a; --card-bg: #1e293b; --text: #f8fafc; --border: #334155; }
        body { font-family: 'Inter', sans-serif; background: var(--dark); color: var(--text); margin: 0; display: flex; }
        
        .sidebar { width: 260px; background: #1e293b; border-right: 1px solid #334155; display: flex; flex-direction: column; position: fixed; height: 100vh; }
        .sidebar-header { padding: 30px; font-size: 22px; font-weight: 800; color: #f1c40f; text-align: center; }
        .nav-links { flex: 1; padding: 20px 0; }
        .nav-item { padding: 15px 30px; display: block; color: #94a3b8; text-decoration: none; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: #0f172a; color: #f1c40f; border-left: 4px solid #f1c40f; }
        .logout { padding: 20px 30px; color: #f87171; text-decoration: none; font-weight: 600; border-top: 1px solid #334155; }
        
        .main { margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        
        .filter-bar { display: flex; gap: 10px; margin-bottom: 30px; flex-wrap: wrap; }
        .filter-btn { padding: 8px 16px; border-radius: 20px; border: 1px solid var(--border); background: var(--card-bg); color: var(--text); text-decoration: none; font-size: 14px; transition: 0.2s; }
        .filter-btn.active { background: var(--primary); color: #000; border-color: var(--primary); }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: var(--card-bg); padding: 20px; border-radius: 12px; border: 1px solid var(--border); }
        .stat-val { font-size: 24px; font-weight: bold; color: var(--primary); }
        .stat-label { font-size: 12px; color: #94a3b8; text-transform: uppercase; margin-top: 5px; }

        .history-table { width: 100%; border-collapse: collapse; background: var(--card-bg); border-radius: 12px; overflow: hidden; border: 1px solid var(--border); }
        .history-table th { background: #334155; padding: 15px; text-align: left; font-size: 13px; color: #94a3b8; }
        .history-table td { padding: 15px; border-bottom: 1px solid var(--border); font-size: 14px; }
        
        .status-pill { padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .status-completed { background: rgba(34, 197, 94, 0.2); color: #4ade80; }
        .status-cancelled { background: rgba(239, 68, 68, 0.2); color: #f87171; }
        .status-other { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header"><i class="fas fa-steering-wheel"></i> DRIVER HUB</div>
    <div class="nav-links">
    <a href="driver_dashboard.php" class="nav-item">Dashboard</a>
    <a href="assigned_trips.php" class="nav-item">Assigned Trips</a>
    <a href="update_trip_status.php" class="nav-item">Update Trip Status</a>
    <a href="driver_earnings.php" class="nav-item active"><i class="fas fa-wallet"></i> Earnings</a>
    <a href="trip_history.php" class="nav-item active">View Trip History</a>
    <!-- <a href="../logout.php" class="nav-item" style="color:#f87171;">Logout</a> -->
    </div>
    <a href="../passenger/logout.php" class="logout"><i class="fas fa-power-off"></i> Go Offline / Logout</a>
</div>

<div class="main">
    <div style="margin-bottom: 30px;">
        <h1 style="margin: 0;">Trip History</h1>
        <p style="color: #94a3b8;">Review your past performance and earnings.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-val"><?php echo count($trips); ?></div>
            <div class="stat-label">Total Trips Shown</div>
        </div>
        <div class="stat-card">
            <div class="stat-val">Rs. <?php echo number_format($total_earnings); ?></div>
            <div class="stat-label">Earnings (Completed)</div>
        </div>
    </div>

    <div class="filter-bar">
        <a href="?status=all" class="filter-btn <?php echo $status_filter == 'all' ? 'active' : ''; ?>">All Trips</a>
        <a href="?status=completed" class="filter-btn <?php echo $status_filter == 'completed' ? 'active' : ''; ?>">Completed</a>
        <a href="?status=cancelled" class="filter-btn <?php echo $status_filter == 'cancelled' ? 'active' : ''; ?>">Cancelled</a>
        <a href="?status=accepted" class="filter-btn <?php echo $status_filter == 'accepted' ? 'active' : ''; ?>">Accepted</a>
    </div>

    <?php if (count($trips) > 0): ?>
        <table class="history-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Passenger</th>
                    <th>Route</th>
                    <th>Fare</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($trips as $trip): ?>
                    <tr>
                        <td>
                            <div style="font-weight: 600;"><?php echo date('M d, Y', strtotime($trip['created_at'])); ?></div>
                            <div style="font-size: 11px; color: #64748b;"><?php echo date('h:i A', strtotime($trip['created_at'])); ?></div>
                        </td>
                        <td><?php echo htmlspecialchars($trip['passenger_name'] ?? 'Guest'); ?></td>
                        <td>
                            <div style="font-size: 12px;"><i class="fas fa-circle" style="color:#ef4444; font-size:8px;"></i> <?php echo htmlspecialchars($trip['pickup_location']); ?></div>
                            <div style="font-size: 12px;"><i class="fas fa-circle" style="color:#22c55e; font-size:8px;"></i> <?php echo htmlspecialchars($trip['drop_location']); ?></div>
                        </td>
                        <td style="font-weight: bold; color: var(--primary);">Rs. <?php echo number_format($trip['fare'] ?? 0); ?></td>
                        <td>
                            <?php 
                                $s = $trip['status'];
                                $class = ($s == 'completed') ? 'status-completed' : (($s == 'cancelled') ? 'status-cancelled' : 'status-other');
                            ?>
                            <span class="status-pill <?php echo $class; ?>"><?php echo str_replace('_', ' ', $s); ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="text-align: center; padding: 50px; background: var(--card-bg); border-radius: 12px; border: 1px solid var(--border);">
            <p style="color: #64748b;">No trips found for this filter.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>