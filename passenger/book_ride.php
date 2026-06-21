<?php
session_start();
include('../db_config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

// CAPTURE RE-BOOK DATA FROM URL
$re_pickup = $_GET['pickup'] ?? '';
$re_drop = $_GET['drop'] ?? '';
$re_type = $_GET['type'] ?? 'Standard';

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p_id = $_SESSION['user_id'];
    $pickup = mysqli_real_escape_string($conn, $_POST['pickup']);
    $drop = mysqli_real_escape_string($conn, $_POST['drop']);
    $type = mysqli_real_escape_string($conn, $_POST['taxi_type']);
    $promo = mysqli_real_escape_string($conn, $_POST['promo_code']); 

    $fare = 0;
    if ($type == "Economy") { $fare = 350.00; }
    elseif ($type == "Standard") { $fare = 650.00; }
    elseif ($type == "Premium") { $fare = 1200.00; }

    $sql = "INSERT INTO bookings (passenger_id, pickup_location, drop_location, taxi_type, promo_code, fare, status) 
            VALUES ('$p_id', '$pickup', '$drop', '$type', '$promo', '$fare', 'PENDING')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div style='color: #16a34a; background: #dcfce7; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid #b9f6ca;'>Booking request sent! Estimated Fare: <b>Rs. $fare</b></div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book a Ride | TaxiStand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }
        .booking-container { width: 100%; max-width: 480px; background: white; padding: 40px; border-radius: 24px; box-shadow: 0 15px 35px rgba(0,0,0,0.05); }
        h2 { font-size: 24px; font-weight: 700; color: #0f172a; margin-bottom: 8px; display: flex; align-items: center; gap: 12px; }
        p.subtitle { color: #64748b; font-size: 14px; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 700; color: #475569; text-transform: uppercase; }
        input, select { width: 100%; padding: 14px; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 15px; outline: none; }
        input:focus, select:focus { border-color: #f1c40f; }
        .btn-confirm { width: 100%; padding: 16px; background: #f1c40f; border: none; border-radius: 12px; font-weight: 800; cursor: pointer; font-size: 16px; transition: 0.3s; }
        .btn-confirm:hover { background: #e6b800; }
        .back-link { display: block; text-align: center; margin-top: 25px; color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="booking-container">
        <h2><i class="fas fa-map-location-dot" style="color: #f1c40f;"></i> Book Your Ride</h2>
        <p class="subtitle">Enter your details to request a nearby taxi.</p>
        <?php echo $message; ?>
        <form method="POST">
            <div class="form-group">
                <label>Pickup Point</label>
                <input type="text" name="pickup" value="<?php echo htmlspecialchars($re_pickup); ?>" placeholder="e.g. Blue Area, Islamabad" required>
            </div>
            <div class="form-group">
                <label>Drop-off Point</label>
                <input type="text" name="drop" value="<?php echo htmlspecialchars($re_drop); ?>" placeholder="e.g. Airport" required>
            </div>
            <div class="form-group">
                <label>Taxi Category</label>
                <select name="taxi_type">
                    <option value="Standard" <?php if($re_type == 'Standard') echo 'selected'; ?>>Standard (Sedan) - Rs. 650</option>
                    <option value="Premium" <?php if($re_type == 'Premium') echo 'selected'; ?>>Premium (SUV) - Rs. 1200</option>
                    <option value="Economy" <?php if($re_type == 'Economy') echo 'selected'; ?>>Economy (Mini) - Rs. 350</option>
                </select>
            </div>
            <div class="form-group"><label>Promo Code</label><input type="text" name="promo_code" placeholder="e.g. SAVE10"></div>
            <button type="submit" class="btn-confirm">CONFIRM BOOKING</button>
            <a href="pass_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </form>
    </div>
</body>
</html>