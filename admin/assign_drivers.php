<?php
session_start();
include('../db_config.php');

// Security Check: Only allow Admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../passenger/login.php");
    exit();
}

$admin_name = $_SESSION['user_name'];

// --- HANDLE ASSIGNMENT LOGIC ---
if (isset($_POST['assign_now'])) {
    $booking_id = $_POST['booking_id'];
    $driver_id = $_POST['driver_id'];

    // Update the booking and change status to 'accepted'
    $update_sql = "UPDATE bookings SET driver_id = ?, status = 'accepted' WHERE booking_id = ?";
    $stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($stmt, "ii", $driver_id, $booking_id);
    
    if (mysqli_stmt_execute($stmt)) {
        // Also update driver status to 'booked' automatically when assigned
        $stmt2 = $conn->prepare("UPDATE drivers SET availability_status = 'booked' WHERE driver_id = ?");
        $stmt2->bind_param("i", $driver_id);
        $stmt2->execute();
        
        $success_msg = "Driver assigned successfully!";
    } else {
        $error_msg = "Error updating assignment: " . mysqli_error($conn);
    }
}

// --- FETCH PENDING BOOKINGS ---
$pending_sql = "SELECT b.*, p.name as customer_name 
                FROM bookings b 
                JOIN passengers p ON b.passenger_id = p.passenger_id 
                WHERE b.status = 'pending' 
                ORDER BY b.created_at DESC";
$pending_result = mysqli_query($conn, $pending_sql);

// --- FETCH ASSIGNED BOOKINGS ---
$assigned_sql = "SELECT b.*, 
                 p.name as customer_name, 
                 d.name as driver_name 
                 FROM bookings b 
                 JOIN passengers p ON b.passenger_id = p.passenger_id 
                 JOIN passengers d ON b.driver_id = d.passenger_id
                 WHERE b.status = 'accepted' 
                 ORDER BY b.created_at DESC";
$assigned_result = mysqli_query($conn, $assigned_sql);

// --- FETCH ALL DRIVERS WITH THEIR LIVE STATUS ---
$drivers_sql = "SELECT p.passenger_id, p.name, d.availability_status 
                FROM passengers p 
                LEFT JOIN drivers d ON p.passenger_id = d.driver_id 
                WHERE p.role = 'driver'"; 
$drivers_result = mysqli_query($conn, $drivers_sql);
$drivers_list = [];

if ($drivers_result) {
    while ($row = mysqli_fetch_assoc($drivers_result)) {
        $drivers_list[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Drivers | Admin Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; display: flex; min-height: 100vh; }

        /* Sidebar Styling */
        .sidebar { width: 280px; background: #0f172a; color: white; display: flex; flex-direction: column; position: fixed; height: 100vh; }
        .sidebar-header { padding: 30px; font-size: 20px; font-weight: 800; color: #f1c40f; border-bottom: 1px solid #1e293b; }
        .nav-links { flex: 1; padding: 20px 0; }
        .nav-item { padding: 15px 30px; display: block; color: #94a3b8; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; }
        .nav-item:hover, .nav-item.active { background: #1e293b; color: #fff; border-left: 4px solid #f1c40f; }
        .logout { padding: 20px 30px; color: #f87171; text-decoration: none; font-weight: 600; border-top: 1px solid #1e293b; }

        /* Main Content */
        .main-content { flex: 1; padding: 40px; margin-left: 280px; }
        .header-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 30px; }
        h2 { margin-bottom: 20px; color: #1e293b; font-size: 22px; display: flex; align-items: center; gap: 10px; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #f1f5f9; color: #64748b; font-size: 13px; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #334155; }

        .driver-select { padding: 8px 12px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; width: 220px; font-weight: 600; }
        .btn-assign { background: #f1c40f; color: #0f172a; border: none; padding: 8px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; transition: 0.2s; }
        .btn-assign:hover:not(:disabled) { background: #d4ac0d; }
        
        /* Disabled State for Button */
        .btn-assign:disabled {
            background: #e2e8f0;
            color: #94a3b8;
            cursor: not-allowed;
            border: 1px solid #cbd5e1;
        }

        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-assigned { background: #e0f2fe; color: #0369a1; }

        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header"><i class="fas fa-taxi"></i> ADMIN PORTAL</div>
        <div class="nav-links">
            <a href="admin_dashboard.php" class="nav-item"><i class="fas fa-gauge"></i>&nbsp;&nbsp; Dashboard</a>
            <a href="manage_passengers.php" class="nav-item"><i class="fas fa-users"></i>&nbsp;&nbsp; Manage Passengers</a>
            <a href="manage_drivers.php" class="nav-item"><i class="fas fa-id-card"></i>&nbsp;&nbsp; Manage Drivers</a>
            <a href="manage_taxis.php" class="nav-item"><i class="fas fa-car-side"></i>&nbsp;&nbsp; Manage Taxis</a>
            <a href="assign_drivers.php" class="nav-item active"><i class="fas fa-handshake"></i>&nbsp;&nbsp; Assign Drivers</a>
            <a href="all_bookings.php" class="nav-item"><i class="fas fa-clipboard-list"></i>&nbsp;&nbsp; All Bookings</a>
            <a href="reports.php" class="nav-item"><i class="fas fa-file-invoice-dollar"></i>&nbsp;&nbsp; Reports</a>
        </div>
        <a href="../passenger/logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header-bar">
            <h1>Driver Management</h1>
            <div style="color: #64748b;">Logged in: <strong><?php echo htmlspecialchars($admin_name); ?></strong></div>
        </div>

        <?php if (isset($success_msg)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success_msg; ?></div>
        <?php endif; ?>

        <!-- SECTION 1: PENDING REQUESTS -->
        <div class="card">
            <h2><i class="fas fa-clock" style="color: #f1c40f;"></i> Pending Ride Requests</h2>
            <table>
                <thead>
                    <tr>
                        <th>Passenger</th>
                        <th>Pickup</th>
                        <th>Drop-off</th>
                        <th>Taxi Type</th>
                        <th>Assign Driver (with Live Status)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($pending_result && mysqli_num_rows($pending_result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($pending_result)): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['customer_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['pickup_location']); ?></td>
                                <td><?php echo htmlspecialchars($row['drop_location']); ?></td>
                                <td><?php echo htmlspecialchars($row['taxi_type']); ?></td>
                                <td>
                                    <form method="POST" style="display: flex; gap: 10px;" class="assign-form">
                                        <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                                        <select name="driver_id" class="driver-select" required onchange="checkDriverStatus(this)">
                                            <option value="">Choose Driver...</option>
                                            <?php foreach ($drivers_list as $driver): ?>
                                                <?php 
                                                    $status = strtolower($driver['availability_status'] ?? 'available');
                                                    $display_status = strtoupper($status);
                                                    $is_disabled = ($status == 'busy' || $status == 'booked') ? 'data-unavailable="true"' : 'data-unavailable="false"';
                                                    
                                                    $icon = "⚪";
                                                    if($status == 'available') $icon = "🟢";
                                                    elseif($status == 'busy') $icon = "🔴";
                                                    elseif($status == 'booked') $icon = "🔵";
                                                ?>
                                                <option value="<?php echo $driver['passenger_id']; ?>" <?php echo $is_disabled; ?>>
                                                    <?php echo $icon . " " . htmlspecialchars($driver['name']) . " (" . $display_status . ")"; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" name="assign_now" class="btn-assign" disabled>Assign</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding: 30px; color: #94a3b8;">No pending requests found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- SECTION 2: RECENTLY ASSIGNED RIDES -->
        <div class="card">
            <h2><i class="fas fa-check-circle" style="color: #16a34a;"></i> Recently Assigned Rides</h2>
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Passenger</th>
                        <th>Assigned Driver</th>
                        <th>Route</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($assigned_result && mysqli_num_rows($assigned_result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($assigned_result)): ?>
                            <tr>
                                <td>#BK-<?php echo $row['booking_id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['customer_name']); ?></strong></td>
                                <td><i class="fas fa-user-tie"></i> <?php echo htmlspecialchars($row['driver_name']); ?></td>
                                <td>
                                    <small style="color: #64748b;">From:</small> <?php echo htmlspecialchars($row['pickup_location']); ?><br>
                                    <small style="color: #64748b;">To:</small> <?php echo htmlspecialchars($row['drop_location']); ?>
                                </td>
                                <td><span class="badge badge-assigned">Driver Assigned</span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding: 30px; color: #94a3b8;">No assigned rides found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    /**
     * Checks the selected driver's status and disables the assign button if busy/booked
     * @param {HTMLSelectElement} selectElement
     */
    function checkDriverStatus(selectElement) {
        // Find the specific button for this form row
        const form = selectElement.closest('.assign-form');
        const btn = form.querySelector('.btn-assign');
        
        // Get the selected option
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        
        // Check custom data attribute we added in PHP
        const isUnavailable = selectedOption.getAttribute('data-unavailable');

        if (selectElement.value === "" || isUnavailable === "true") {
            btn.disabled = true;
            // Optional: Provide feedback if unavailable
            if(isUnavailable === "true") {
                selectElement.style.borderColor = "#f87171"; // Red border for warning
            } else {
                selectElement.style.borderColor = "#cbd5e1";
            }
        } else {
            btn.disabled = false;
            selectElement.style.borderColor = "#16a34a"; // Green border for OK
        }
    }
    </script>

</body>
</html>