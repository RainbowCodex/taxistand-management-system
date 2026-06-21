<?php
session_start();
include('../db_config.php');

// Security Check - Match the logic in pass_dashboard.php
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$passenger_id = $_SESSION['user_id'];
$message = "";

// Logic: Handle Cancellation Request
if (isset($_POST['cancel_booking_id'])) {
    $b_id = intval($_POST['cancel_booking_id']);
    
    // Check if booking belongs to this user and is still 'pending' or 'accepted'
    $check = $conn->query("SELECT taxi_id FROM bookings WHERE booking_id = $b_id AND passenger_id = $passenger_id AND status IN ('pending', 'accepted')");
    
    if ($check->num_rows > 0) {
        $booking_data = $check->fetch_assoc();
        $taxi_id = $booking_data['taxi_id'];
        
        // Update booking status
        $update = $conn->query("UPDATE bookings SET status = 'cancelled' WHERE booking_id = $b_id");
        
        // Make the taxi available again
        if ($taxi_id) {
            $conn->query("UPDATE taxis SET status = 'Available' WHERE taxi_id = $taxi_id");
        }
        
        $message = "<div class='alert success'><i class='fas fa-check-circle'></i> Booking #$b_id has been cancelled successfully.</div>";
    } else {
        $message = "<div class='alert error'><i class='fas fa-exclamation-triangle'></i> Unable to cancel. The ride might be in progress or already completed.</div>";
    }
}

// Fetch active bookings that can be cancelled
$query = "SELECT b.*, t.model, t.vehicle_number 
          FROM bookings b 
          LEFT JOIN taxis t ON b.taxi_id = t.taxi_id 
          WHERE b.passenger_id = $passenger_id AND b.status IN ('pending', 'accepted') 
          ORDER BY b.created_at DESC";
$results = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Bookings | TaxiStand</title>
    <!-- Standardized Fonts and Icons matching Dashboard -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS Synchronized with pass_dashboard.php */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; display: flex; min-height: 100vh; }
        
        /* SIDEBAR - EXACT MATCH TO DASHBOARD (280px) */
        .sidebar { width: 280px; background: #0f172a; color: white; position: fixed; height: 100vh; display: flex; flex-direction: column; z-index: 1000; }
        .sidebar-header { padding: 30px; font-size: 20px; font-weight: 800; color: #f1c40f; border-bottom: 1px solid #1e293b; display: flex; align-items: center; gap: 10px; }
        
        .nav-links { flex: 1; padding: 20px 0; }
        .nav-item { padding: 15px 30px; display: block; color: #94a3b8; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; font-size: 14px; }
        .nav-item i { margin-right: 10px; width: 20px; text-align: center; }
        .nav-item:hover, .nav-item.active { background: #1e293b; color: #fff; border-left: 4px solid #f1c40f; }
        
        .logout-btn { padding: 25px 30px; color: #ff4d4d; text-decoration: none; border-top: 1px solid #1e293b; font-weight: 600; font-size: 14px; }

        /* MAIN CONTENT AREA */
        .main-content { flex: 1; padding: 40px; margin-left: 280px; }
        .container { max-width: 900px; }
        
        h1 { color: #0f172a; margin-bottom: 10px; font-size: 28px; font-weight: 800; }
        .sub-header { color: #64748b; margin-bottom: 30px; font-size: 15px; }

        /* ALERTS */
        .alert { padding: 16px; border-radius: 12px; margin-bottom: 25px; font-weight: 600; display: flex; align-items: center; gap: 10px; font-size: 14px; }
        .success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .error { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        /* CARDS WITH COLORFUL EMOJI-LIKE ICONS */
        .booking-card { 
            background: white; 
            border-radius: 20px; 
            padding: 24px; 
            margin-bottom: 20px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.02); 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 5px solid #f1c40f;
            transition: transform 0.2s ease;
        }
        .booking-card:hover { transform: translateY(-3px); }

        .info h3 { margin-bottom: 12px; color: #1e293b; font-size: 18px; font-weight: 700; }
        .info p { margin: 6px 0; font-size: 14px; color: #64748b; display: flex; align-items: center; gap: 10px; }
        .info p strong { color: #334155; font-weight: 600; width: 60px; display: inline-block; }
        
        /* Icon Colors specifically requested */
        .icon-pickup { color: #22c55e; font-size: 16px; } /* Green */
        .icon-drop { color: #ef4444; font-size: 16px; }   /* Red */
        .icon-car { color: #3b82f6; font-size: 16px; }    /* Blue */
        .icon-time { color: #64748b; font-size: 16px; }   /* Slate */

        .status-pill { 
            display: inline-block; 
            padding: 4px 12px; 
            border-radius: 20px; 
            font-size: 11px; 
            font-weight: 800; 
            text-transform: uppercase; 
            margin-bottom: 10px; 
            letter-spacing: 0.5px;
        }
        .status-pending { background: #fef3c7; color: #b45309; }
        .status-accepted { background: #dcfce7; color: #15803d; }

        /* BUTTONS */
        .btn-cancel { 
            background: #fff1f2; 
            color: #e11d48; 
            border: 1px solid #fecdd3; 
            padding: 12px 20px; 
            border-radius: 12px; 
            font-weight: 700; 
            cursor: pointer; 
            transition: all 0.2s ease; 
            font-size: 13px;
            text-transform: uppercase;
        }
        .btn-cancel:hover { 
            background: #e11d48; 
            color: white; 
            box-shadow: 0 4px 12px rgba(225, 29, 72, 0.2);
        }

        /* EMPTY STATE */
        .empty-state { 
            text-align: center; 
            padding: 60px 40px; 
            background: white; 
            border-radius: 20px; 
            border: 2px dashed #cbd5e1; 
            color: #64748b; 
        }
        .empty-state i { color: #cbd5e1; font-size: 50px; margin-bottom: 20px; }

        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .sidebar-header span, .nav-item span, .logout-btn span { display: none; }
            .main-content { margin-left: 70px; padding: 20px; }
            .booking-card { flex-direction: column; align-items: flex-start; gap: 20px; }
            .btn-cancel { width: 100%; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Section: EXACT MATCH TO DASHBOARD -->
    <div class="sidebar">
        <div class="sidebar-header"><i class="fas fa-taxi"></i> <span>TAXISTAND</span></div>
        <div class="nav-links">
            <a href="pass_dashboard.php" class="nav-item"><i class="fas fa-home"></i> <span>Dashboard</span></a>
            <a href="check_availability.php" class="nav-item"><i class="fas fa-search"></i> <span>Search Taxi</span></a>
            <a href="book_ride.php" class="nav-item"><i class="fas fa-car"></i> <span>Book Ride</span></a>
            <a href="my_bookings.php" class="nav-item"><i class="fas fa-history"></i> <span>My Bookings</span></a>
            <a href="cancel_bookings.php" class="nav-item active" style="color: #fda4af;"><i class="fas fa-times-circle"></i> <span>Cancel Bookings</span></a>
            <!-- <a href="profile.php" class="nav-item"><i class="fas fa-user"></i> <span>Profile</span></a> -->
            <a href="payment.php" class="nav-item"><i class="fas fa-credit-card"></i> <span>Payment</span></a>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> <span>Logout System</span></a>
    </div>

    <!-- Main Content Section -->
    <div class="main-content">
        <div class="container">
            <h1>Cancel My Rides</h1>
            <p class="sub-header">Manage your active booking requests and cancellations.</p>
            
            <?php echo $message; ?>

            <?php if ($results && $results->num_rows > 0): ?>
                <?php while($row = $results->fetch_assoc()): ?>
                    <div class="booking-card">
                        <div class="info">
                            <span class="status-pill status-<?php echo strtolower($row['status']); ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                            <h3>Booking #<?php echo $row['booking_id']; ?></h3>
                            
                            <p><i class="fas fa-map-marker-alt icon-pickup"></i> <strong>From:</strong> <?php echo htmlspecialchars($row['pickup_location']); ?></p>
                            <p><i class="fas fa-location-arrow icon-drop"></i> <strong>To:</strong> <?php echo htmlspecialchars($row['drop_location']); ?></p>
                            <p><i class="fas fa-car icon-car"></i> <strong>Vehicle:</strong> <?php echo htmlspecialchars($row['model'] ?? 'Driver Assignment Pending'); ?></p>
                            <p><i class="fas fa-clock icon-time"></i> <strong>Time:</strong> <?php echo date('d M, h:i A', strtotime($row['created_at'])); ?></p>
                        </div>
                        
                        <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking? This action cannot be undone.');">
                            <input type="hidden" name="cancel_booking_id" value="<?php echo $row['booking_id']; ?>">
                            <button type="submit" class="btn-cancel">
                                <i class="fas fa-trash-alt"></i> Cancel Ride
                            </button>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-check"></i>
                    <h3>No Active Bookings</h3>
                    <p>You don't have any pending or accepted rides to cancel at this moment.</p>
                    <br>
                    <a href="book_ride.php" style="color: #f1c40f; font-weight: 700; text-decoration: none;">Book a new ride now &rarr;</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>