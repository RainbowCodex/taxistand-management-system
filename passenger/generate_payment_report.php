<?php
session_start();
include('../db_config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch completed bookings for this passenger
// Note: Changed status to 'completed' to match the database enum values
$query = $conn->query("SELECT * FROM bookings WHERE passenger_id = '$user_id' AND status = 'completed' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Report | <?php echo htmlspecialchars($user_name); ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 40px; color: #1e293b; background-color: #f8fafc; }
        .report-container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
        .report-header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 20px; margin-bottom: 40px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #0f172a; color: white; padding: 12px; text-align: left; text-transform: uppercase; font-size: 13px; }
        td { padding: 15px 12px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        tr:hover { background-color: #f1f5f9; }
        
        .total-section { margin-top: 30px; text-align: right; font-size: 20px; font-weight: 700; border-top: 2px solid #0f172a; padding-top: 15px; }
        
        /* Navigation Button Styling */
        .no-print { margin-bottom: 20px; display: flex; gap: 10px; justify-content: space-between; max-width: 900px; margin-left: auto; margin-right: auto; }
        .btn { padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; cursor: pointer; border: none; transition: 0.2s; }
        .btn-back { background: #64748b; color: white; }
        .btn-back:hover { background: #475569; }
        .btn-print { background: #f1c40f; color: #0f172a; }
        .btn-print:hover { background: #d4ac0d; }

        /* Hide buttons during printing */
        @media print {
            .no-print { display: none; }
            body { padding: 0; background: white; }
            .report-container { box-shadow: none; border: none; max-width: 100%; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="pass_dashboard.php" class="btn btn-back">← Back to Dashboard</a>
        <button onclick="window.print()" class="btn btn-print"><i class="fas fa-print"></i> Print Report</button>
    </div>

    <div class="report-container">
        <div class="report-header">
            <h1 style="margin: 0; color: #0f172a;">TaxiStand Management System</h1>
            <h3 style="color: #64748b; margin-top: 5px;">Individual Payment Report: <?php echo htmlspecialchars($user_name); ?></h3>
            <p style="font-size: 14px;">Generated on: <?php echo date('F d, Y - h:i A'); ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Date</th>
                    <th>Route</th>
                    <th>Vehicle Type</th>
                    <th>Fare Paid</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total_spent = 0;
                if ($query && $query->num_rows > 0):
                    while($row = $query->fetch_assoc()): 
                        $display_id = $row['booking_id'];
                        $fare = !empty($row['fare']) ? (float)$row['fare'] : 0.00;
                        $total_spent += $fare;
                ?>
                <tr>
                    <td><strong>#<?php echo htmlspecialchars($display_id); ?></strong></td>
                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                    <td>
                        <span style="font-size: 12px; color: #64748b;">From:</span> <?php echo htmlspecialchars($row['pickup_location']); ?><br>
                        <span style="font-size: 12px; color: #64748b;">To:</span> <?php echo htmlspecialchars($row['drop_location']); ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['taxi_type'] ?? 'Standard'); ?></td>
                    <td style="font-weight: 600;">Rs. <?php echo number_format($fare, 2); ?></td>
                </tr>
                <?php endwhile; ?>
                <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #94a3b8; padding: 50px;">
                        No completed payments found in your history.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="total-section">
            Total Spent: Rs. <?php echo number_format($total_spent, 2); ?>
        </div>
        
        <div style="margin-top: 40px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 20px;">
            This is an automated payment summary for your account.
        </div>
    </div>

</body>
</html>