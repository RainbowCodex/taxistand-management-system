<?php
session_start();
include('../db_config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$filter = $_GET['status'] ?? 'All';

$query = "SELECT * FROM bookings WHERE passenger_id = '$user_id'";
if ($filter !== 'All') {
    $status_filter = mysqli_real_escape_string($conn, $filter);
    $query .= " AND status = '$status_filter'";
}
$query .= " ORDER BY created_at DESC";
$results = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings | TaxiStand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; padding: 40px; color: #1e293b; }
        .container { max-width: 1100px; margin: auto; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .filter-section { background: white; padding: 15px 25px; border-radius: 12px; display: flex; align-items: center; gap: 15px; margin-bottom: 25px; border: 1px solid #e2e8f0; }
        select { padding: 10px 15px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: inherit; cursor: pointer; }
        .bookings-table { width: 100%; border-collapse: collapse; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        th { background: #0f172a; color: white; text-align: left; padding: 18px; font-size: 13px; text-transform: uppercase; }
        td { padding: 18px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .badge { padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .PENDING { background: #fef9c3; color: #854d0e; }
        .ACCEPTED { background: #dcfce7; color: #166534; }
        .COMPLETED { background: #dbeafe; color: #1e40af; }
        .CANCELLED { background: #fee2e2; color: #991b1b; }
        
        /* Re-book Button Styling */
        .btn-rebook { background: #f1c40f; color: #0f172a; padding: 8px 15px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 800; display: inline-flex; align-items: center; gap: 5px; transition: 0.2s; }
        .btn-rebook:hover { background: #e6b800; transform: scale(1.05); }
        .btn-back { text-decoration: none; color: #64748b; font-weight: 600; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-flex">
            <h1><i class="fas fa-calendar-check" style="color: #f1c40f;"></i> My Bookings</h1>
            <a href="pass_dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Return to Dashboard</a>
        </div>

        <form method="GET" class="filter-section">
            <label style="font-weight: 600; color: #64748b;">Filter Status:</label>
            <select name="status" onchange="this.form.submit()">
                <option value="All" <?php if($filter == 'All') echo 'selected'; ?>>All History</option>
                <option value="PENDING" <?php if($filter == 'PENDING') echo 'selected'; ?>>Pending</option>
                <option value="ACCEPTED" <?php if($filter == 'ACCEPTED') echo 'selected'; ?>>Accepted</option>
                <option value="COMPLETED" <?php if($filter == 'COMPLETED') echo 'selected'; ?>>Completed</option>
            </select>
        </form>

        <table class="bookings-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Route Info</th>
                    <th>Fare</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($results && $results->num_rows > 0): ?>
                    <?php while($row = $results->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        <td>
                            <div style="font-weight: 700;"><?php echo htmlspecialchars($row['pickup_location']); ?></div>
                            <div style="font-size: 11px; color: #94a3b8;">→ <?php echo htmlspecialchars($row['drop_location']); ?></div>
                        </td>
                        <td style="font-weight: 700;">Rs. <?php echo number_format($row['fare'], 2); ?></td>
                        <td><span class="badge <?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
                        <td>
                            <?php if($row['status'] == 'COMPLETED'): ?>
                                <a href="book_ride.php?rebook=true&pickup=<?php echo urlencode($row['pickup_location']); ?>&drop=<?php echo urlencode($row['drop_location']); ?>&type=<?php echo urlencode($row['taxi_type']); ?>" class="btn-rebook">
                                    <i class="fas fa-redo"></i> RE-BOOK
                                </a>
                            <?php else: ?>
                                <span style="color: #cbd5e1; font-size: 12px;">No Actions</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">No bookings found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>