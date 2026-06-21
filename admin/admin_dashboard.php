<?php
session_start();
include('../db_config.php'); 

// Security Check: Only allow Admins
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../passenger/login.php");
    exit();
}

// Backend Logic: Fetch counts for the dashboard
$passengerCount = $conn->query("SELECT COUNT(*) as total FROM passengers WHERE role = 'user'")->fetch_assoc()['total'];
$driverCount = $conn->query("SELECT COUNT(*) as total FROM passengers WHERE role = 'driver'")->fetch_assoc()['total'];

// Logic Update: Safety check for taxis table
$taxiCount = 0;
$checkTaxis = $conn->query("SHOW TABLES LIKE 'taxis'");
if ($checkTaxis->num_rows > 0) {
    $taxiCount = $conn->query("SELECT COUNT(*) as total FROM taxis")->fetch_assoc()['total'];
}

// Logic Update: Safety check for bookings table
$todayRides = 0;
$checkBookings = $conn->query("SHOW TABLES LIKE 'bookings'");
if ($checkBookings->num_rows > 0) {
    $todayRides = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['total'];
}

// Fetch last 5 registrations with their live status if they are drivers
$recentUsersSql = "SELECT p.name, p.role, p.created_at, d.availability_status 
                   FROM passengers p 
                   LEFT JOIN drivers d ON p.passenger_id = d.driver_id 
                   ORDER BY p.created_at DESC LIMIT 5";
$recentUsers = $conn->query($recentUsersSql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | TaxiStand Management</title>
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

        /* Main Content Styling */
        .main-content { flex: 1; padding: 40px; margin-left: 280px; }
        .header-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        
        /* Dashboard Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 25px; }
        .stat-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 20px; }
        .stat-icon { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .icon-blue { background: #e0f2fe; color: #0ea5e9; }
        .icon-yellow { background: #fef9c3; color: #ca8a04; }
        .icon-purple { background: #f3e8ff; color: #a855f7; }
        .icon-green { background: #dcfce7; color: #16a34a; }

        /* Tables & Lists */
        .table-container { margin-top: 40px; background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { text-align: left; padding: 12px; border-bottom: 2px solid #f1f5f9; color: #64748b; }
        td { padding: 12px; border-bottom: 1px solid #f1f5f9; }
        .badge { padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: bold; }
        .badge-user { background: #dcfce7; color: #16a34a; }
        .badge-driver { background: #fef9c3; color: #ca8a04; }
        
        .status-pill { font-size: 11px; padding: 3px 8px; border-radius: 10px; font-weight: 600; text-transform: uppercase; }
        .status-available { background: #dcfce7; color: #16a34a; }
        .status-busy { background: #fee2e2; color: #dc2626; }
        .status-booked { background: #e0f2fe; color: #0ea5e9; }
        .status-offline { background: #f1f5f9; color: #64748b; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header"><i class="fas fa-taxi"></i> ADMIN PORTAL</div>
        <div class="nav-links">
            <a href="admin_dashboard.php" class="nav-item active"><i class="fas fa-gauge"></i>&nbsp;&nbsp; Dashboard</a>
            <a href="manage_passengers.php" class="nav-item"><i class="fas fa-users"></i>&nbsp;&nbsp; Manage Passengers</a>
            <a href="manage_drivers.php" class="nav-item"><i class="fas fa-id-card"></i>&nbsp;&nbsp; Manage Drivers</a>
            <a href="manage_taxis.php" class="nav-item"><i class="fas fa-car-side"></i>&nbsp;&nbsp; Manage Taxis</a>
            <a href="assign_drivers.php" class="nav-item"><i class="fas fa-handshake"></i>&nbsp;&nbsp; Assign Drivers</a>
            <a href="all_bookings.php" class="nav-item"><i class="fas fa-clipboard-list"></i>&nbsp;&nbsp; All Bookings</a>
            <a href="reports.php" class="nav-item"><i class="fas fa-file-invoice-dollar"></i>&nbsp;&nbsp; Reports</a>
        </div>
        <a href="../passenger/logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header-bar">
            <h1>System Overview</h1>
            <div style="color: #64748b;">Logged in: <strong><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></strong></div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fas fa-user-group"></i></div>
                <div class="stat-info">
                    <h3><?php echo $passengerCount; ?></h3>
                    <p>Total Passengers</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-yellow"><i class="fas fa-id-card"></i></div>
                <div class="stat-info">
                    <h3><?php echo $driverCount; ?></h3>
                    <p>Total Drivers</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-purple"><i class="fas fa-taxi"></i></div>
                <div class="stat-info">
                    <h3><?php echo $taxiCount; ?></h3>
                    <p>Total Taxis</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-info">
                    <h3><?php echo $todayRides; ?></h3>
                    <p>Today's Rides</p>
                </div>
            </div>
        </div>

        <div class="table-container">
            <h2>Recent User Registrations</h2>
            <table>
                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>Role</th>
                        <th>Registration Date</th>
                        <th>Live Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($recentUsers->num_rows > 0): ?>
                        <?php while($row = $recentUsers->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td>
                                <span class="badge <?php echo ($row['role'] == 'driver') ? 'badge-driver' : 'badge-user'; ?>">
                                    <?php echo strtoupper($row['role']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <?php if($row['role'] == 'driver'): ?>
                                    <?php 
                                        $status = $row['availability_status'] ?? 'offline';
                                        $statusClass = 'status-available';
                                        if($status == 'busy') $statusClass = 'status-busy';
                                        elseif($status == 'booked') $statusClass = 'status-booked';
                                        elseif($status == 'offline') $statusClass = 'status-offline';
                                    ?>
                                    <span class="status-pill <?php echo $statusClass; ?>">
                                        <?php echo $status; ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: #16a34a; font-weight: 600;">Active</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center; padding: 20px;">No registrations yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>