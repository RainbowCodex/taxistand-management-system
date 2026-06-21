<?php
include('../db_config.php');

$start = $_GET['start'] ?? date('Y-m-01');
$end = $_GET['end'] ?? date('Y-m-d');

// SQL Query remains the same to pull your report data
$query = "SELECT b.*, p.name as passenger_name, t.vehicle_number 
          FROM bookings b 
          LEFT JOIN passengers p ON b.passenger_id = p.passenger_id 
          LEFT JOIN taxis t ON b.taxi_id = t.taxi_id 
          WHERE DATE(b.created_at) BETWEEN '$start' AND '$end'
          ORDER BY b.created_at DESC";

$results = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TaxiStand_Report_<?php echo $start; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #fff; 
            color: #1e293b;
            padding: 40px;
        }

        /* Report Header Styling to match Admin Portal */
        .report-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 3px solid #f1c40f; /* Your Yellow Accent */
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .logo-area h1 { 
            color: #0f172a; /* Your Sidebar Dark Blue */
            font-size: 24px; 
            margin: 0;
            text-transform: uppercase;
        }

        .report-info { text-align: right; font-size: 14px; color: #64748b; }

        /* Table Styling to match image_245fbe.png */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        th { 
            background-color: #0f172a; /* Matching Sidebar */
            color: #fff; 
            text-align: left; 
            padding: 15px; 
            font-size: 13px;
            text-transform: uppercase;
        }

        td { 
            padding: 15px; 
            border-bottom: 1px solid #f1f5f9; 
            font-size: 14px; 
        }

        tr:nth-child(even) { background-color: #f8fafc; }

        /* Status Badges to match your dashboard */
        .status { 
            font-weight: 700; 
            font-size: 12px; 
            text-transform: uppercase;
        }
        .status-accepted { color: #0ea5e9; }
        .status-completed { color: #16a34a; }
        .status-pending { color: #ca8a04; }

        .footer { 
            margin-top: 50px; 
            font-size: 12px; 
            color: #94a3b8; 
            text-align: center; 
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }

        /* Controls for the user (Hidden during Print/PDF export) */
        .no-print { 
            margin-bottom: 20px; 
            background: #f1f5f9; 
            padding: 15px; 
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
        }
        .btn {
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
        }
        .btn-back { color: #64748b; }
        .btn-print { background: #f1c40f; color: #0f172a; border: none; cursor: pointer; }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="reports.php" class="btn btn-back">← Back to Dashboard</a>
        <button onclick="window.print()" class="btn btn-print">Confirm & Save as PDF</button>
    </div>

    <div class="report-header">
        <div class="logo-area">
            <h1>TaxiStand <span style="font-weight:400; color:#64748b;">Management</span></h1>
            <p style="margin:5px 0 0 0; color:#f1c40f; font-weight:700;">OFFICIAL BOOKING REPORT</p>
        </div>
        <div class="report-info">
            <strong>Period:</strong> <?php echo date('M d, Y', strtotime($start)); ?> - <?php echo date('M d, Y', strtotime($end)); ?><br>
            <strong>Generated:</strong> <?php echo date('M d, Y H:i'); ?>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Passenger</th>
                <th>Route (Pickup ➔ Drop)</th>
                <th>Fare</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if($results->num_rows > 0): ?>
                <?php while($row = $results->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                    <td><strong><?php echo htmlspecialchars($row['passenger_name']); ?></strong></td>
                    <td>
                        <?php echo htmlspecialchars($row['pickup_location']); ?> ➔ 
                        <?php echo htmlspecialchars($row['drop_location']); ?>
                    </td>
                    <td>$<?php echo number_format($row['fare'], 2); ?></td>
                    <td>
                        <span class="status status-<?php echo strtolower($row['status']); ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align:center;">No records found for this period.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        TaxiStand System | Admin: <?php echo $_SESSION['user_name'] ?? 'Authorized Personnel'; ?> | Page 1 of 1
    </div>

</body>
</html>