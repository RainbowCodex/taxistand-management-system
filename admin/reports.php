<?php
include('../db_config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../passenger/login.php");
    exit();
}

// Logic: Date Filtering (Defaults to current month)
$start_date = $_POST['start_date'] ?? date('Y-m-01');
$end_date = $_POST['end_date'] ?? date('Y-m-d');

// 1. Fetch Summary Stats for the Cards
$stats_query = "SELECT 
    COUNT(*) as total_rides, 
    IFNULL(SUM(fare), 0) as total_revenue,
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed_rides,
    SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) as cancelled_rides
    FROM bookings 
    WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'";
$stats = $conn->query($stats_query)->fetch_assoc();

// 2. Fetch Detailed List for the Table
$details_query = "SELECT b.*, p.name as passenger_name, t.vehicle_number 
    FROM bookings b 
    LEFT JOIN passengers p ON b.passenger_id = p.passenger_id 
    LEFT JOIN taxis t ON b.taxi_id = t.taxi_id 
    WHERE DATE(b.created_at) BETWEEN '$start_date' AND '$end_date'
    ORDER BY b.created_at DESC";
$report_results = $conn->query($details_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Financial Reports | TaxiStand Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; display: flex; min-height: 100vh; }
        
        /* Sidebar Fix: Use flexbox to push logout to the bottom */
        .sidebar { 
            width: 280px; 
            background: #0f172a; 
            color: white; 
            position: fixed; 
            height: 100vh; 
            display: flex; 
            flex-direction: column; 
            z-index: 1000;
        }
        
        .sidebar-header { padding: 30px; font-size: 20px; font-weight: 800; color: #f1c40f; border-bottom: 1px solid #1e293b; }
        
        /* Nav links grow to fill space */
        .nav-links { flex: 1; padding: 20px 0; }
        
        .nav-item { padding: 15px 30px; display: block; color: #94a3b8; text-decoration: none; border-left: 4px solid transparent; transition: 0.3s; }
        .nav-item.active { background: #1e293b; color: #fff; border-left: 4px solid #f1c40f; }
        .nav-item:hover { background: #1e293b; color: #fff; }

        /* Logout button at the very bottom */
        .logout-btn { 
            padding: 20px 30px; 
            color: #ff4d4d; 
            text-decoration: none; 
            font-weight: 700; 
            border-top: 1px solid #1e293b; 
            display: flex; 
            align-items: center; 
            gap: 10px;
        }
        .logout-btn:hover { background: #1e293b; }
        
        .main-content { flex: 1; padding: 40px; margin-left: 280px; }
        .card-container { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 30px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin: 25px 0; }
        .stat-box { padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; text-align: center; }
        .stat-box h2 { font-size: 24px; color: #0f172a; margin-top: 10px; }
        .stat-box p { color: #64748b; font-size: 14px; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 12px; background: #f8fafc; color: #64748b; font-size: 13px; border-bottom: 2px solid #edf2f7; }
        td { padding: 15px 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        
        .filter-form { display: flex; gap: 15px; align-items: flex-end; }
        .input-group { display: flex; flex-direction: column; gap: 5px; }
        input[type="date"] { padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .btn-view { background: #0f172a; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .btn-export { background: #f1c40f; color: #0f172a; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-weight: 700; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header"><i class="fas fa-taxi"></i> ADMIN PORTAL</div>
        <div class="nav-links">
            <a href="admin_dashboard.php" class="nav-item"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="manage_passengers.php" class="nav-item"><i class="fas fa-users"></i> Manage Passengers</a>
            <a href="manage_drivers.php" class="nav-item"><i class="fas fa-id-card"></i> Manage Drivers</a>
            <a href="manage_taxis.php" class="nav-item"><i class="fas fa-car-side"></i> Manage Taxis</a>
            <a href="assign_drivers.php" class="nav-item active"><i class="fas fa-handshake"></i>&nbsp;&nbsp; Assign Drivers</a>
            <a href="all_bookings.php" class="nav-item"><i class="fas fa-clipboard-list"></i> All Bookings</a>
            <a href="reports.php" class="nav-item active"><i class="fas fa-file-invoice-dollar"></i> Reports</a>
        </div>
        <a href="../passenger/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <h1>Financial & Booking Reports</h1>
        <p style="color: #64748b; margin-bottom: 25px;">Filter data by date to analyze system performance.</p>

        <div class="card-container">
            <form method="POST" class="filter-form">
                <div class="input-group">
                    <label style="font-size: 12px; font-weight: 600;">Start Date</label>
                    <input type="date" name="start_date" value="<?php echo $start_date; ?>">
                </div>
                <div class="input-group">
                    <label style="font-size: 12px; font-weight: 600;">End Date</label>
                    <input type="date" name="end_date" value="<?php echo $end_date; ?>">
                </div>
                <button type="submit" class="btn-view">Generate View</button>
                <a href="export_pdf.php?start=<?php echo $start_date; ?>&end=<?php echo $end_date; ?>" class="btn-export">
                    <i class="fas fa-file-pdf"></i> Export to PDF
                </a>
            </form>

            <div class="stats-grid">
                <div class="stat-box" style="border-top: 4px solid #0ea5e9;">
                    <p>Total Revenue</p>
                    <h2>$<?php echo number_format($stats['total_revenue'], 2); ?></h2>
                </div>
                <div class="stat-box" style="border-top: 4px solid #f1c40f;">
                    <p>Total Bookings</p>
                    <h2><?php echo $stats['total_rides']; ?></h2>
                </div>
                <div class="stat-box" style="border-top: 4px solid #16a34a;">
                    <p>Completed Rides</p>
                    <h2><?php echo $stats['completed_rides']; ?></h2>
                </div>
                <div class="stat-box" style="border-top: 4px solid #ef4444;">
                    <p>Cancelled Rides</p>
                    <h2><?php echo $stats['cancelled_rides']; ?></h2>
                </div>
            </div>

            <h3 style="margin-top: 40px; color: #0f172a;">Data Details</h3>
            <table>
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
                    <?php if($report_results->num_rows > 0): ?>
                        <?php while($row = $report_results->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            <td><strong><?php echo htmlspecialchars($row['passenger_name'] ?? 'Unknown'); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['pickup_location']); ?> ➔ <?php echo htmlspecialchars($row['drop_location']); ?></td>
                            <td>$<?php echo number_format($row['fare'], 2); ?></td>
                            <td><span style="font-weight:600; color: <?php echo ($row['status'] == 'Completed') ? '#16a34a' : (($row['status'] == 'Cancelled') ? '#ef4444' : '#0ea5e9'); ?>;"><?php echo strtoupper($row['status']); ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align: center; color: #94a3b8; padding: 30px;">No bookings found for this date range.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>