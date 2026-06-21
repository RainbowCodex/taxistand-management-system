<?php
session_start();
include('../db_config.php');

// Security Check: Only logged-in users can search for taxis
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$search = $_GET['search'] ?? '';

// Query to fetch available taxis. 
// We only want taxis that are marked as 'Available' in the database.
$query = "SELECT * FROM taxis WHERE status = 'Available'";

if (!empty($search)) {
    // Escaping search input for security against SQL injection
    $search_term = $conn->real_escape_string($search);
    $query .= " AND (model LIKE '%$search_term%' OR vehicle_number LIKE '%$search_term%')";
}

$results = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Taxi | TaxiStand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; padding: 40px; color: #1e293b; margin: 0; }
        .search-container { max-width: 800px; margin: auto; }
        h1 { font-size: 28px; color: #0f172a; margin-bottom: 10px; }
        .search-bar { display: flex; gap: 10px; margin-bottom: 30px; }
        .search-bar input { flex: 1; padding: 14px; border-radius: 12px; border: 1.5px solid #cbd5e1; outline: none; transition: 0.3s; font-size: 15px; }
        .search-bar input:focus { border-color: #f1c40f; box-shadow: 0 0 0 4px rgba(241, 196, 15, 0.1); }
        .btn-search { background: #0f172a; color: white; padding: 12px 30px; border: none; border-radius: 12px; cursor: pointer; font-weight: 600; transition: 0.2s; }
        .btn-search:hover { background: #1e293b; transform: translateY(-1px); }
        
        .taxi-card { background: white; padding: 25px; border-radius: 18px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border-left: 6px solid #f1c40f; transition: 0.3s; }
        .taxi-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        
        .taxi-details h3 { margin: 5px 0; font-size: 18px; color: #0f172a; }
        .taxi-type { font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 1.2px; font-weight: 700; background: #f1f5f9; padding: 3px 8px; border-radius: 4px; }
        .plate-number { color: #64748b; font-size: 14px; margin-top: 5px; }
        
        .status-badge { background: #dcfce7; color: #16a34a; padding: 6px 14px; border-radius: 50px; font-size: 11px; font-weight: 800; display: inline-block; margin-bottom: 10px; }
        .btn-book-now { background: #f1c40f; color: #0f172a; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 24px; border-radius: 10px; transition: 0.2s; display: inline-block; }
        .btn-book-now:hover { background: #eab308; box-shadow: 0 4px 12px rgba(241, 196, 15, 0.3); }
        
        .empty-state { text-align: center; padding: 60px; background: white; border-radius: 20px; border: 2px dashed #e2e8f0; }
        .back-nav { display: inline-block; margin-top: 30px; text-decoration: none; color: #64748b; font-weight: 600; transition: 0.2s; }
        .back-nav:hover { color: #0f172a; }
    </style>
</head>
<body>
    <div class="search-container">
        <h1><i class="fas fa-taxi text-yellow-500"></i> Available Rides</h1>
        <p style="color: #64748b; margin-bottom: 30px;">Find the perfect taxi for your journey and book in seconds.</p>
        
        <form class="search-bar" method="GET">
            <input type="text" name="search" placeholder="Search by car model or plate number..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn-search">Find Taxi</button>
        </form>

        <?php if ($results && $results->num_rows > 0): ?>
            <?php while($row = $results->fetch_assoc()): ?>
            <div class="taxi-card">
                <div class="taxi-details">
                    <span class="taxi-type"><?php echo htmlspecialchars($row['taxi_type'] ?? 'Standard'); ?></span>
                    <h3><?php echo htmlspecialchars($row['model']); ?></h3>
                    <p class="plate-number"><i class="fas fa-fingerprint"></i> <?php echo htmlspecialchars($row['vehicle_number']); ?></p>
                </div>
                <div style="text-align: right;">
                    <span class="status-badge">ONLINE & READY</span><br>
                    <a href="confirm_booking.php?taxi_id=<?php echo $row['taxi_id']; ?>" class="btn-book-now">
                        Book Now <i class="fas fa-chevron-right" style="font-size: 12px; margin-left: 5px;"></i>
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-car-crash" style="font-size: 48px; color: #cbd5e1; margin-bottom: 20px;"></i>
                <h3 style="margin: 0; color: #475569;">No Taxis Available</h3>
                <p style="color: #94a3b8; margin-top: 10px;">Try searching for a different model or check back in a few minutes.</p>
                <?php if(!empty($search)): ?>
                    <a href="check_availability.php" style="color: #f1c40f; text-decoration: none; font-weight: 600; display: block; margin-top: 15px;">Clear Search</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <a href="pass_dashboard.php" class="back-nav">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</body>
</html>