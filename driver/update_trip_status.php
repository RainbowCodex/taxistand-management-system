<?php
session_start();
include('../db_config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'driver') {
    header("Location: ../passenger/login.php");
    exit();
}

$driver_id = $_SESSION['user_id'];
$message = "";

// Handle status update submission
if (isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $new_status = $_POST['status'];

    // Update query
    $update_query = "UPDATE bookings SET status = ? WHERE booking_id = ? AND driver_id = ?";
    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, "sii", $new_status, $booking_id, $driver_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = "<div class='alert success'><i class='fas fa-check-circle'></i> Status updated to " . ucfirst(str_replace('_', ' ', $new_status)) . "!</div>";
    } else {
        $message = "<div class='alert error'><i class='fas fa-exclamation-triangle'></i> Error: " . mysqli_error($conn) . "</div>";
    }
}

// Fetch active trips (Status: accepted, started, or on_ride)
// Note: We use LEFT JOIN to ensure the passenger name is retrieved properly
$query = "SELECT b.*, u.full_name as passenger_name 
          FROM bookings b 
          LEFT JOIN users u ON b.passenger_id = u.id 
          WHERE b.driver_id = ? AND b.status NOT IN ('completed', 'cancelled', 'pending')
          ORDER BY b.created_at DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $driver_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Trip Status | TaxiStand</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #f1c40f; --dark: #0f172a; --card-bg: #1e293b; --text: #f8fafc; --border: #334155; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--dark); color: var(--text); margin: 0; display: flex; }
        
        .sidebar { width: 260px; background: #1e293b; border-right: 1px solid #334155; display: flex; flex-direction: column; position: fixed; height: 100vh; }
        .sidebar-header { padding: 30px; font-size: 22px; font-weight: 800; color: #f1c40f; text-align: center; }
        .nav-links { flex: 1; padding: 20px 0; }
        .nav-item { padding: 15px 30px; display: block; color: #94a3b8; text-decoration: none; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: #0f172a; color: #f1c40f; border-left: 4px solid #f1c40f; }
        .logout { padding: 20px 30px; color: #f87171; text-decoration: none; font-weight: 600; border-top: 1px solid #334155; }
        
        .main { margin-left: 260px; padding: 40px; width: 100%; }
        .card { background: var(--card-bg); border-radius: 12px; padding: 25px; margin-bottom: 20px; border: 1px solid var(--border); }
        
        .trip-info { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; }
        .label { color: #94a3b8; font-size: 12px; text-transform: uppercase; }
        .value { font-size: 16px; font-weight: 500; margin-top: 5px; }

        .status-badge { background: #334155; color: var(--primary); padding: 4px 10px; border-radius: 4px; font-size: 12px; float: right; }
        
        select { width: 100%; padding: 12px; background: var(--dark); color: white; border: 1px solid var(--border); border-radius: 6px; margin: 15px 0; font-size: 15px; }
        .btn { width: 100%; padding: 12px; background: var(--primary); color: black; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; transition: 0.2s; }
        .btn:hover { background: #d4ac0d; }

        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .success { background: rgba(34, 197, 94, 0.2); color: #4ade80; border: 1px solid #22c55e; }
        .error { background: rgba(239, 68, 68, 0.2); color: #f87171; border: 1px solid #ef4444; }
        
        .empty-state { text-align: center; padding: 50px; color: #64748b; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header"><i class="fas fa-steering-wheel"></i> DRIVER HUB</div>
    <div class="nav-links">
            <a href="driver_dashboard.php" class="nav-item active"><i class="fas fa-gauge"></i>&nbsp;&nbsp; Dashboard</a>
            <a href="assigned_trips.php" class="nav-item"><i class="fas fa-route"></i>&nbsp;&nbsp; Assigned Trips</a>
            <a href="update_trip_status.php" class="nav-item"><i class="fas fa-tasks"></i>&nbsp;&nbsp; Update Trip Status</a>
            <a href="driver_earnings.php" class="nav-item"><i class="fas fa-wallet"></i>&nbsp;&nbsp; Earnings</a>
            <a href="trip_history.php" class="nav-item active">View Trip History</a>
            <!-- <a href="#" class="nav-item"><i class="fas fa-user-gear"></i>&nbsp;&nbsp; Settings</a> -->
        </div>
        <a href="../passenger/logout.php" class="logout"><i class="fas fa-power-off"></i> Go Offline / Logout</a>
    </div>

<div class="main">
    <h1>Update Active Trips</h1>
    <p style="color: #94a3b8;">Change the current status of your ongoing rides.</p>

    <?php echo $message; ?>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <span class="status-badge"><?php echo ucfirst($row['status']); ?></span>
                <h3 style="margin-top:0;">Booking #<?php echo $row['booking_id']; ?></h3>
                
                <div class="trip-info">
                    <div>
                        <div class="label">Passenger</div>
                        <div class="value"><?php echo htmlspecialchars($row['passenger_name'] ?? 'N/A'); ?></div>
                    </div>
                    <div>
                        <div class="label">Fare</div>
                        <div class="value">Rs. <?php echo number_format($row['fare'] ?? 0); ?></div>
                    </div>
                    <div style="grid-column: span 2;">
                        <div class="label">Route</div>
                        <div class="value">
                            <?php echo htmlspecialchars($row['pickup_location']); ?> 
                            <i class="fas fa-arrow-right" style="color:var(--primary); margin:0 10px;"></i> 
                            <?php echo htmlspecialchars($row['drop_location']); ?>
                        </div>
                    </div>
                </div>

                <form method="POST">
                    <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                    <label class="label">Update Status To:</label>
                    <select name="status">
                        <option value="accepted" <?php echo ($row['status'] == 'accepted') ? 'selected' : ''; ?>>Accepted</option>
                        <option value="on_ride" <?php echo ($row['status'] == 'on_ride') ? 'selected' : ''; ?>>Heading to Pickup</option>
                        <option value="started" <?php echo ($row['status'] == 'started') ? 'selected' : ''; ?>>Trip Started (Passenger Picked)</option>
                        <option value="completed">Completed (Arrived & Paid)</option>
                    </select>
                    <button type="submit" name="update_status" class="btn">Update Status</button>
                </form>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card empty-state">
            <i class="fas fa-calendar-times" style="font-size: 48px; margin-bottom: 20px;"></i>
            <h3>No Active Trips</h3>
            <p>You don't have any ongoing trips to update right now.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>