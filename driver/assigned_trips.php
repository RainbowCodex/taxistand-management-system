<?php
session_start();
include('../db_config.php'); 

// Security Check: Only allow Drivers
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'driver') {
    header("Location: ../passenger/login.php");
    exit();
}

$driver_id = $_SESSION['user_id'];
$driver_name = $_SESSION['user_name'];

/** * BUG FIX & REAL-TIME FETCH:
 * 1. We JOIN with the 'passengers' table to get the real name of the customer.
 * 2. We change the status check to 'accepted' to match the Admin's assignment action.
 */
$query = "SELECT b.*, p.name as customer_name, p.phone as customer_phone 
          FROM bookings b 
          JOIN passengers p ON b.passenger_id = p.passenger_id 
          WHERE b.driver_id = ? AND b.status = 'accepted'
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
    <title>Assigned Trips | TaxiStand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: #f8fafc; display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 260px; background: #1e293b; border-right: 1px solid #334155; display: flex; flex-direction: column; position: fixed; height: 100vh; }
        .sidebar-header { padding: 30px; font-size: 22px; font-weight: 800; color: #f1c40f; text-align: center; }
        .nav-links { flex: 1; padding: 20px 0; }
        .nav-item { padding: 15px 30px; display: block; color: #94a3b8; text-decoration: none; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: #0f172a; color: #f1c40f; border-left: 4px solid #f1c40f; }
        .logout { padding: 20px 30px; color: #f87171; text-decoration: none; font-weight: 600; border-top: 1px solid #334155; }

        /* Main Content */
        .main-content { flex: 1; padding: 40px; margin-left: 260px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        
        h1 { font-size: 32px; font-weight: 700; color: #fff; }
        .trip-container { background: #1e293b; border-radius: 20px; padding: 30px; border: 1px solid #334155; }
        .trip-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #94a3b8; padding: 15px; border-bottom: 1px solid #334155; font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #334155; color: #f8fafc; font-size: 14px; }
        
        .btn-details { background: #f1c40f; color: #0f172a; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; font-weight: 700; text-decoration: none; font-size: 13px; }

        /* Modal */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(5px); }
        .modal-content { background: #1e293b; margin: 10% auto; padding: 35px; border-radius: 20px; width: 450px; border: 1px solid #475569; position: relative; }
        .info-group { margin-bottom: 20px; }
        .info-label { color: #94a3b8; font-size: 12px; text-transform: uppercase; margin-bottom: 5px; }
        .info-value { font-size: 18px; font-weight: 600; color: #f8fafc; }
        .close-modal { position: absolute; top: 20px; right: 20px; color: #94a3b8; cursor: pointer; font-size: 24px; }
        .btn-call { display: block; width: 100%; background: #16a34a; color: white; padding: 12px; text-align: center; border-radius: 10px; text-decoration: none; font-weight: 700; margin-top: 10px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header"><i class="fas fa-steering-wheel"></i> DRIVER HUB</div>
        <div class="nav-links">
            <a href="driver_dashboard.php" class="nav-item">Dashboard</a>
            <a href="assigned_trips.php" class="nav-item active">Assigned Trips</a>
            <a href="update_trip_status.php" class="nav-item"><i class="fas fa-tasks"></i>&nbsp;&nbsp; Update Trip Status</a>
            <a href="driver_earnings.php" class="nav-item active"><i class="fas fa-wallet"></i> Earnings</a>
            <a href="trip_history.php" class="nav-item active">View Trip History</a>
        </div>
        <a href="../passenger/logout.php" class="logout">Go Offline / Logout</a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>My Assignments</h1>
            <div style="color: #f1c40f;">Captain <?php echo htmlspecialchars($driver_name); ?></div>
        </div>

        <div class="trip-container">
            <div class="trip-header">
                <h2>Real-time Bookings</h2>
                <i class="fas fa-sync-alt" style="color: #f1c40f; cursor: pointer;" onclick="location.reload()"></i>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Passenger Name</th>
                        <th>Pickup</th>
                        <th>Destination</th>
                        <th>Fare</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['customer_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['pickup_location']); ?></td>
                            <td><?php echo htmlspecialchars($row['drop_location']); ?></td>
                            <td style="color: #f1c40f;">Rs. <?php echo number_format($row['fare'] ?? 0); ?></td>
                            <td>
                                <button class="btn-details" 
                                    onclick="showDetails('<?php echo addslashes($row['customer_name']); ?>', '<?php echo $row['customer_phone']; ?>', '<?php echo $row['fare']; ?>')">
                                    View Details
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align: center; padding: 50px; color: #64748b;">No accepted assignments found. Please wait for Admin to assign.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="detailsModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <div class="info-group">
                <p class="info-label">Passenger Name</p>
                <p class="info-value" id="p_name"></p>
            </div>
            <div class="info-group">
                <p class="info-label">Contact Number</p>
                <p class="info-value" id="p_phone"></p>
            </div>
            <div class="info-group">
                <p class="info-label">Total Fare</p>
                <p class="info-value" id="p_fare" style="color: #f1c40f;"></p>
            </div>
            <a href="#" id="callBtn" class="btn-call"><i class="fas fa-phone"></i> Contact Passenger</a>
        </div>
    </div>

    <script>
        function showDetails(name, phone, fare) {
            document.getElementById('p_name').innerText = name;
            document.getElementById('p_phone').innerText = phone || 'Not Available';
            document.getElementById('p_fare').innerText = "Rs. " + (fare || 0);
            document.getElementById('callBtn').href = "tel:" + phone;
            document.getElementById('detailsModal').style.display = 'block';
        }
        function closeModal() { document.getElementById('detailsModal').style.display = 'none'; }
        window.onclick = function(e) { if(e.target == document.getElementById('detailsModal')) closeModal(); }
    </script>
</body>
</html>