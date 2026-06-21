<?php
session_start();
include('../db_config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$search = $_GET['search'] ?? '';

// Query to fetch available taxis
$query = "SELECT * FROM taxis WHERE status = 'Available'";

if (!empty($search)) {
    // Escaping search input for security
    $search_term = $conn->real_escape_string($search);
    $query .= " AND (model LIKE '%$search_term%' OR vehicle_number LIKE '%$search_term%')";
}

$results = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Taxi | TaxiStand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; padding: 40px; color: #1e293b; }
        .search-container { max-width: 800px; margin: auto; }
        .search-bar { display: flex; gap: 10px; margin-bottom: 30px; }
        .search-bar input { flex: 1; padding: 12px; border-radius: 10px; border: 1px solid #cbd5e1; outline: none; transition: 0.3s; }
        .search-bar input:focus { border-color: #f1c40f; box-shadow: 0 0 0 3px rgba(241, 196, 15, 0.1); }
        .btn-search { background: #0f172a; color: white; padding: 12px 25px; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; transition: 0.2s; }
        .btn-search:hover { background: #1e293b; }
        .taxi-card { background: white; padding: 25px; border-radius: 15px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border-left: 5px solid #f1c40f; }
        .status-badge { background: #dcfce7; color: #16a34a; padding: 5px 15px; border-radius: 50px; font-size: 12px; font-weight: 700; }
        .btn-book-now { background: #f1c40f; color: #0f172a; text-decoration: none; font-weight: 700; font-size: 14px; padding: 10px 20px; border-radius: 8px; transition: 0.2s; }
        .btn-book-now:hover { background: #e6b800; transform: translateX(5px); }
        .taxi-type { font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="search-container">
        <h1><i class="fas fa-search"></i> Find Available Taxis</h1>
        <p style="color: #64748b; margin-bottom: 20px;">Select a specific taxi from the list below to book instantly.</p>
        
        <form class="search-bar" method="GET">
            <input type="text" name="search" placeholder="Search by model or plate number..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn-search">Search</button>
        </form>

        <?php if ($results && $results->num_rows > 0): ?>
            <?php while($row = $results->fetch_assoc()): ?>
            <div class="taxi-card">
                <div>
                    <span class="taxi-type"><?php echo htmlspecialchars($row['taxi_type'] ?? 'Standard'); ?></span>
                    <h3 style="margin: 5px 0;"><?php echo htmlspecialchars($row['model']); ?></h3>
                    <p style="color: #64748b; font-size: 14px;"><i class="fas fa-hashtag"></i> <?php echo htmlspecialchars($row['vehicle_number']); ?></p>
                </div>
                <div style="text-align: right;">
                    <span class="status-badge">AVAILABLE</span><br><br>
                    <!-- FIXED LINK: Now points to confirm_booking.php with taxi_id -->
                    <a href="confirm_booking.php?taxi_id=<?php echo $row['taxi_id']; ?>" class="btn-book-now">Book This Ride →</a>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 50px; background: white; border-radius: 15px;">
                <i class="fas fa-car-side" style="font-size: 40px; color: #cbd5e1; margin-bottom: 15px;"></i>
                <p style="color: #64748b;">No available taxis found at the moment.</p>
            </div>
        <?php endif; ?>
        
        <br>
        <a href="pass_dashboard.php" style="text-decoration:none; color:#64748b; font-weight: 600;"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
</body>
</html>