<?php
include('../db_config.php');

// Security Check: Only allow Admins
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../passenger/login.php");
    exit();
}

$message = "";

// 1. Logic: Add New Driver
if (isset($_POST['add_driver'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $checkEmail = $conn->query("SELECT * FROM passengers WHERE email='$email'");
    if ($checkEmail->num_rows > 0) {
        $message = "<div class='alert error'>Email already registered!</div>";
    } else {
        $sql = "INSERT INTO passengers (name, email, phone, password, role) VALUES ('$name', '$email', '$phone', '$password', 'driver')";
        if ($conn->query($sql)) {
            $message = "<div class='alert success'>New driver added successfully!</div>";
        }
    }
}

// 2. Logic: Remove Driver
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM passengers WHERE passenger_id = $id AND role = 'driver'");
    header("Location: manage_drivers.php?msg=deleted");
    exit();
}

// 3. Fetch all Drivers
$drivers = $conn->query("SELECT * FROM passengers WHERE role = 'driver' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Drivers | TaxiStand Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; padding: 40px; }
        .container { max-width: 1100px; margin: auto; }
        
        /* Branding & Navigation */
        .branding-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; }
        .logo-area { display: flex; align-items: center; gap: 15px; }
        .logo-area i { font-size: 35px; color: #f1c40f; }
        .logo-area h2 { font-size: 24px; color: #0f172a; text-transform: uppercase; }
        .btn-back { text-decoration: none; color: #64748b; font-weight: 600; }

        /* Form Card */
        .card { background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); margin-bottom: 30px; border: 1px solid #e2e8f0; overflow: hidden; }
        .card-header { background: #0f172a; color: white; padding: 15px 25px; display: flex; align-items: center; gap: 10px; }
        .card-header i { color: #f1c40f; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; padding: 25px; }
        
        input, select { padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; }
        input:focus { border-color: #f1c40f; }
        .btn-submit { background: #f1c40f; color: #0f172a; border: none; padding: 12px 25px; border-radius: 8px; font-weight: 700; cursor: pointer; }

        /* Table Styles */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px 25px; background: #1e293b; color: #94a3b8; font-size: 12px; text-transform: uppercase; }
        td { padding: 15px 25px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .btn-delete { color: #ef4444; text-decoration: none; font-weight: 600; padding: 6px 12px; border: 1px solid #ef4444; border-radius: 6px; }
        .btn-delete:hover { background: #ef4444; color: white; }

        /* Alerts */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; transition: opacity 0.5s ease; }
        .success { background: #dcfce7; color: #16a34a; border: 1px solid #16a34a; }
        .error { background: #fee2e2; color: #ef4444; border: 1px solid #ef4444; }
    </style>
</head>
<body>

<div class="container">
    <div class="branding-header">
        <div class="logo-area">
            <i class="fas fa-taxi"></i>
            <h2>TaxiStand <span style="color:#64748b; font-weight:400;">| Admin</span></h2>
        </div>
        <a href="admin_dashboard.php" class="btn-back"><i class="fas fa-chevron-left"></i> Back to Dashboard</a>
    </div>

    <div id="status-msg">
        <?php 
            echo $message; 
            if(isset($_GET['msg'])) {
                if($_GET['msg'] == 'deleted') {
                    echo "<div class='alert error'>Driver removed successfully from the system.</div>";
                } elseif($_GET['msg'] == 'updated') {
                    echo "<div class='alert success'>Driver information updated successfully!</div>";
                }
            }
        ?>
    </div>

    <div class="card">
        <div class="card-header"><i class="fas fa-user-plus"></i> <h3>Add New Driver</h3></div>
        <form method="POST" class="form-grid">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="add_driver" class="btn-submit">Register Driver</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header"><i class="fas fa-id-card"></i> <h3>Active Drivers Fleet</h3></div>
        <table>
            <thead>
                <tr>
                    <th>Driver Details</th>
                    <th>Contact</th>
                    <th>Joined Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $drivers->fetch_assoc()): ?>
                <tr>
                    <td>
                        <div style="font-weight:700; color:#0f172a;"><?php echo $row['name']; ?></div>
                        <div style="font-size:12px; color:#94a3b8;">ID: #DRV-<?php echo $row['passenger_id']; ?></div>
                    </td>
                    <td>
                        <div><?php echo $row['email']; ?></div>
                        <div style="color:#64748b;"><?php echo $row['phone']; ?></div>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                    <td>
                        <a href="update_driver.php?id=<?php echo $row['passenger_id']; ?>" style="color: #0ea5e9; text-decoration:none; margin-right:15px; font-weight:600;">Edit</a>
                        <a href="manage_drivers.php?delete_id=<?php echo $row['passenger_id']; ?>" class="btn-delete" onclick="return confirm('Remove this driver from system?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    setTimeout(function() {
        const msgDiv = document.getElementById('status-msg');
        if (msgDiv) {
            msgDiv.style.opacity = '0';
            setTimeout(() => msgDiv.style.display = 'none', 500);
        }
    }, 3000); // 3 seconds
</script>

</body>
</html>