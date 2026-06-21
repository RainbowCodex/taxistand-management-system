<?php
include('../db_config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

// Logic: Search Filter
$search = $_GET['search'] ?? '';
$query = "SELECT t.*, d.name as driver_name, d.phone as driver_phone 
          FROM taxis t 
          JOIN drivers d ON t.driver_id = d.driver_id 
          WHERE t.status = 'Available'";

if (!empty($search)) {
    $query .= " AND (t.vehicle_number LIKE '%$search%' OR t.model LIKE '%$search%')";
}

$available_taxis = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book a Ride | TaxiStand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Reusing your Passenger Dashboard Styles from image_163d39.png */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; display: flex; min-height: 100vh; }
        
        .sidebar { width: 280px; background: #0f172a; color: white; position: fixed; height: 100vh; display: flex; flex-direction: column; }
        .sidebar-header { padding: 30px; font-size: 20px; font-weight: 800; color: #f1c40f; border-bottom: 1px solid #1e293b; display: flex; align-items: center; gap: 10px; }
        .nav-links { flex: 1; padding: 20px 0; }
        .nav-item { padding: 15px 30px; display: block; color: #94a3b8; text-decoration: none; transition: 0.3s; }
        .nav-item.active { background: #1e293b; color: #fff; border-left: 4px solid #f1c40f; }
        .logout-btn { padding: 25px 30px; color: #ff4d4d; text-decoration: none; border-top: 1px solid #1e293b; font-weight: 600; }

        .main-content { flex: 1; padding: 40px; margin-left: 280px; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        /* Search Box Styling */
        .search-box { display: flex; gap: 10px; background: white; padding: 10px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .search-box input { border: none; padding: 10px; width: 300px; outline: none; font-family: inherit; }
        .btn-search { background: #0f172a; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }

        /* Taxi Grid */
        .taxi-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px; }
        .taxi-card { background: white; border-radius: 15px; padding: 20px; border-bottom: 4px solid #f1c40f; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: 0.3s; }
        .taxi-card:hover { transform: translateY(-5px); }
        .vehicle-icon { background: #fef9c3; color: #ca8a04; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 15px; }
        
        .status-badge { background: #dcfce7; color: #16a34a; padding: 4px 12px; border-radius: 50px; font-size: 12px; font-weight: 700; }
        .btn-request { width: 100%; margin-top: 20px; background: #f1c40f; color: #0f172a; border: none; padding: 12px; border-radius: 8px; font-weight: 700; cursor: pointer; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header"><i class="fas fa-taxi"></i> TAXISTAND</div>
        <div class="nav-links">
            <a href="passenger_dashboard.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
            <a href="book_a_ride.php" class="nav-item active"><i class="fas fa-car"></i> Book a Ride</a>
            <a href="my_trips.php" class="nav-item"><i class="fas fa-history"></i> My Trips</a>
            <a href="profile.php" class="nav-item"><i class="fas fa-user"></i> Profile</a>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout System</a>
    </div>

    <div class="main-content">
        <div class="header-flex">
            <div>
                <h1>Available Taxis</h1>
                <p style="color: #64748b;">Find a driver near you and start your journey.</p>
            </div>
            <form class="search-box" method="GET">
                <input type="text" name="search" placeholder="Search by model or taxi number..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn-search">Search</button>
            </form>
        </div>

        <div class="taxi-grid">
            <?php if ($available_taxis->num_rows > 0): ?>
                <?php while($taxi = $available_taxis->fetch_assoc()): ?>
                <div class="taxi-card">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div class="vehicle-icon"><i class="fas fa-car"></i></div>
                        <span class="status-badge">AVAILABLE</span>
                    </div>
                    <h3 style="margin-bottom: 5px;"><?php echo htmlspecialchars($taxi['model']); ?></h3>
                    <p style="color: #64748b; font-size: 14px;"><i class="fas fa-hashtag"></i> <?php echo htmlspecialchars($taxi['vehicle_number']); ?></p>
                    
                    <hr style="margin: 15px 0; border: 0; border-top: 1px solid #f1f5f9;">
                    
                    <div style="font-size: 14px;">
                        <p><strong>Driver:</strong> <?php echo htmlspecialchars($taxi['driver_name']); ?></p>
                        <p style="color: #64748b; margin-top: 5px;"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($taxi['driver_phone']); ?></p>
                    </div>

                    <button class="btn-request" onclick="location.href='confirm_booking.php?taxi_id=<?php echo $taxi['taxi_id']; ?>'">
                        REQUEST THIS TAXI
                    </button>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                    <i class="fas fa-search" style="font-size: 40px; color: #cbd5e1; margin-bottom: 10px;"></i>
                    <p style="color: #64748b;">No available taxis matching your search right now.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>