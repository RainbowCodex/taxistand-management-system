<?php
session_start();
include('../db_config.php');

// Security Check - Always start session BEFORE checking it
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch total trip count
$trips_query = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE passenger_id = '$user_id'");
$total_trips = $trips_query->fetch_assoc()['total'];

// Fetch total amount spent (only for COMPLETED rides)
$spent_query = $conn->query("SELECT SUM(fare) as total_spent FROM bookings WHERE passenger_id = '$user_id' AND status = 'COMPLETED'");
$total_spent = $spent_query->fetch_assoc()['total_spent'] ?? 0.00;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Passenger Dashboard | TaxiStand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background: #0f172a; color: white; position: fixed; height: 100vh; display: flex; flex-direction: column; }
        .sidebar-header { padding: 30px; font-size: 20px; font-weight: 800; color: #f1c40f; border-bottom: 1px solid #1e293b; display: flex; align-items: center; gap: 10px; }
        .nav-links { flex: 1; padding: 20px 0; }
        .nav-item { padding: 15px 30px; display: block; color: #94a3b8; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; }
        .nav-item:hover, .nav-item.active { background: #1e293b; color: #fff; border-left: 4px solid #f1c40f; }
        .logout-btn { padding: 25px 30px; color: #ff4d4d; text-decoration: none; border-top: 1px solid #1e293b; font-weight: 600; }
        .main-content { flex: 1; padding: 40px; margin-left: 280px; }
        .card-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 30px; }
        .stat-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border-bottom: 5px solid #f1c40f; transition: 0.3s; }
        .stat-card h3 { color: #1e293b; margin-top: 15px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header"><i class="fas fa-taxi"></i> TAXISTAND</div>
        <div class="nav-links">
            <a href="pass_dashboard.php" class="nav-item active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="check_availability.php" class="nav-item"><i class="fas fa-search"></i> Search Taxi</a>
            <a href="book_ride.php" class="nav-item"><i class="fas fa-car"></i> Book Ride</a>
            <a href="my_bookings.php" class="nav-item"><i class="fas fa-history"></i> My Bookings</a>
            <!-- Newly Added Option: Cancel Bookings -->
            <!-- <a href="cancel_bookings.php" class="nav-item" style="color: #fda4af;"><i class="fas fa-times-circle"></i>&nbsp;&nbsp; Cancel Bookings</a> -->
             <a href="cancel_bookings.php" class="nav-item" style="color: #94A3B8;"><i class="fas fa-times-circle"></i>&nbsp;&nbsp; Cancel Bookings</a>
            <!-- <a href="profile.php" class="nav-item"><i class="fas fa-user"></i> Profile</a> -->
            <a href="payment.php" class="nav-item"><i class="fas fa-credit-card"></i> Payment</a>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout System</a>
    </div>

    <div class="main-content">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
        <p style="color: #64748b;">Ready for your next journey?</p>

        <div class="card-row">
            <div class="stat-card">
                <i class="fas fa-plus-circle" style="color: #f1c40f; font-size: 24px;"></i>
                <h3>New Booking</h3>
                <p style="font-size: 14px; color: #64748b; margin: 10px 0;">Request a ride from the nearest taxi stand instantly.</p>
                <a href="book_ride.php" style="color: #f1c40f; text-decoration: none; font-weight: 700;">BOOK NOW →</a>
            </div>

            <div class="stat-card">
                <i class="fas fa-route" style="color: #f1c40f; font-size: 24px;"></i>
                <h3>Total Trips</h3>
                <p style="font-size: 24px; font-weight: 700; margin: 10px 0;"><?php echo $total_trips; ?></p>
            </div>

            <div class="stat-card">
                <i class="fas fa-wallet" style="color: #f1c40f; font-size: 24px;"></i>
                <h3>Total Spent</h3>
                <p style="font-size: 24px; font-weight: 700; margin: 10px 0;">Rs. <?php echo number_format($total_spent, 2); ?></p>
            </div>
        </div>
    </div>
</body>
</html>