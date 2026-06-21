<?php
session_start();
include('../db_config.php'); 

// Security Check: Only allow Drivers
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'driver') {
    header("Location: ../passenger/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$driver_name = $_SESSION['user_name'];

// --- AJAX STATUS UPDATE LOGIC ---
if (isset($_POST['update_status'])) {
    $new_status = $_POST['update_status'];
    // Update or Insert status in the drivers table
    $stmt = $conn->prepare("INSERT INTO drivers (driver_id, availability_status) VALUES (?, ?) 
                           ON DUPLICATE KEY UPDATE availability_status = ?");
    $stmt->bind_param("iss", $user_id, $new_status, $new_status);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit();
}

// --- FETCH CURRENT STATUS ---
$status_query = "SELECT availability_status FROM drivers WHERE driver_id = ?";
$stmt_status = $conn->prepare($status_query);
$stmt_status->bind_param("i", $user_id);
$stmt_status->execute();
$status_result = $stmt_status->get_result();
$driver_status_data = $status_result->fetch_assoc();
$current_status = $driver_status_data['availability_status'] ?? 'available';

// --- FETCH LIVE STATS (Today's Rides & Earnings) ---
$today = date('Y-m-d');
$stats_query = "SELECT COUNT(*) as total_rides, SUM(fare) as total_earnings 
                FROM bookings 
                WHERE driver_id = ? AND status = 'completed' AND DATE(created_at) = ?";
$stmt_stats = $conn->prepare($stats_query);
$stmt_stats->bind_param("is", $user_id, $today);
$stmt_stats->execute();
$stats = $stmt_stats->get_result()->fetch_assoc();

$today_rides = $stats['total_rides'] ?? 0;
$today_earnings = $stats['total_earnings'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Dashboard | TaxiStand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: #f8fafc; display: flex; min-height: 100vh; }

        /* Sidebar - Dark Professional */
        .sidebar { width: 260px; background: #1e293b; border-right: 1px solid #334155; display: flex; flex-direction: column; position: fixed; height: 100vh; }
        .sidebar-header { padding: 30px; font-size: 22px; font-weight: 800; color: #f1c40f; text-align: center; }
        .nav-links { flex: 1; padding: 20px 0; }
        .nav-item { padding: 15px 30px; display: block; color: #94a3b8; text-decoration: none; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: #0f172a; color: #f1c40f; border-left: 4px solid #f1c40f; }
        .logout { padding: 20px 30px; color: #f87171; text-decoration: none; font-weight: 600; border-top: 1px solid #334155; }

        /* Main Content */
        .main-content { flex: 1; padding: 40px; margin-left: 260px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        
        /* Status Toggle Selector */
        .status-selector { 
            background: #1e293b; 
            border: 1px solid #334155; 
            color: white; 
            padding: 8px 15px; 
            border-radius: 12px; 
            outline: none; 
            cursor: pointer;
            font-weight: 600;
        }
        .status-selector option { background: #1e293b; }
        
        /* Driver Stats */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-box { background: #1e293b; padding: 25px; border-radius: 15px; border: 1px solid #334155; text-align: center; }
        .stat-box h3 { font-size: 32px; color: #f1c40f; }
        .stat-box p { color: #94a3b8; font-size: 14px; margin-top: 5px; }

        /* Incoming Requests Table */
        .request-container { background: #1e293b; border-radius: 20px; padding: 30px; border: 1px solid #334155; }
        .request-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #94a3b8; padding: 15px; border-bottom: 1px solid #334155; }
        td { padding: 15px; border-bottom: 1px solid #334155; }
        .btn-accept { background: #f1c40f; color: #0f172a; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; font-weight: 700; }
        
        /* Dynamic Status Color helper */
        .available { color: #22c55e; }
        .busy { color: #ef4444; }
        .booked { color: #3b82f6; }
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
            <a href="trip_history.php" class="nav-item">View Trip History</a>
        </div>
        <a href="../passenger/logout.php" class="logout"><i class="fas fa-power-off"></i> Go Offline / Logout</a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h1>Hello, Captain <?php echo htmlspecialchars($driver_name); ?>!</h1>
                <p id="status-text" style="color: #94a3b8;">
                    <?php 
                        if($current_status == 'available') echo "You are currently visible to passengers.";
                        else if($current_status == 'busy') echo "You are currently hidden from new requests.";
                        else echo "You are currently on a booked trip.";
                    ?>
                </p>
            </div>
            
            <div class="flex items-center gap-3">
                <label for="driver_status" style="font-size: 14px; color: #94a3b8; margin-right: 10px;">Your Status:</label>
                <select id="driver_status" class="status-selector" onchange="changeStatus(this.value)">
                    <option value="available" <?php echo $current_status == 'available' ? 'selected' : ''; ?>>🟢 Available</option>
                    <option value="busy" <?php echo $current_status == 'busy' ? 'selected' : ''; ?>>🔴 Busy</option>
                    <option value="booked" <?php echo $current_status == 'booked' ? 'selected' : ''; ?>>🔵 Booked</option>
                </select>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-box">
                <h3><?php echo $today_rides; ?></h3>
                <p>Today's Rides</p>
            </div>
            <div class="stat-box">
                <h3>Rs. <?php echo number_format($today_earnings); ?></h3>
                <p>Today's Earnings</p>
            </div>
            <div class="stat-box">
                <h3>4.9 <i class="fas fa-star" style="font-size: 14px;"></i></h3>
                <p>Rating</p>
            </div>
        </div>

        <div class="request-container">
            <div class="request-header">
                <h2>New Trip Requests</h2>
                <i class="fas fa-sync fa-spin" style="color: #f1c40f;"></i>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Passenger</th>
                        <th>Pickup</th>
                        <th>Drop-off</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="request-list">
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748b; padding: 40px;">
                            <i class="fas fa-map-marker-alt" style="font-size: 30px; margin-bottom: 10px; display: block;"></i>
                            Waiting for new requests in your area...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function changeStatus(status) {
        const formData = new FormData();
        formData.append('update_status', status);

        fetch('driver_dashboard.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                const statusText = document.getElementById('status-text');
                if(status === 'available') statusText.innerText = "You are currently visible to passengers.";
                else if(status === 'busy') statusText.innerText = "You are currently hidden from new requests.";
                else if(status === 'booked') statusText.innerText = "You are currently on a booked trip.";
            } else {
                alert("Failed to update status. Please try again.");
            }
        })
        .catch(error => console.error('Error:', error));
    }
    </script>

</body>
</html>