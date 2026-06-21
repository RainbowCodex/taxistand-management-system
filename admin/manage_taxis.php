<?php
include('../db_config.php');

// Security Check: Only allow Admins
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../passenger/login.php");
    exit();
}

$message = "";

// 1. Logic: Add New Taxi
if (isset($_POST['add_taxi'])) {
    $v_num = mysqli_real_escape_string($conn, $_POST['vehicle_number']);
    $model = mysqli_real_escape_string($conn, $_POST['model']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);

    $checkNum = $conn->query("SELECT * FROM taxis WHERE vehicle_number='$v_num'");
    if ($checkNum->num_rows > 0) {
        $message = "<div class='alert error'>Vehicle Number already exists!</div>";
    } else {
        $sql = "INSERT INTO taxis (vehicle_number, model, type) VALUES ('$v_num', '$model', '$type')";
        if ($conn->query($sql)) {
            $message = "<div class='alert success'>New taxi added successfully!</div>";
        }
    }
}

// 2. Logic: Remove Taxi
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM taxis WHERE taxi_id = $id");
    header("Location: manage_taxis.php?msg=deleted");
    exit();
}

// 3. Fetch all Taxis
$taxis = $conn->query("SELECT * FROM taxis ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Taxis | TaxiStand Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Using the exact styles from your provided code to maintain consistency */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; padding: 40px; }
        .container { max-width: 1100px; margin: auto; }
        .branding-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; }
        .logo-area { display: flex; align-items: center; gap: 15px; }
        .logo-area i { font-size: 35px; color: #f1c40f; }
        .logo-area h2 { font-size: 24px; color: #0f172a; text-transform: uppercase; }
        .btn-back { text-decoration: none; color: #64748b; font-weight: 600; }
        .card { background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); margin-bottom: 30px; border: 1px solid #e2e8f0; overflow: hidden; }
        .card-header { background: #0f172a; color: white; padding: 15px 25px; display: flex; align-items: center; gap: 10px; }
        .card-header i { color: #f1c40f; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; padding: 25px; }
        input, select { padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; }
        input:focus { border-color: #f1c40f; }
        .btn-submit { background: #f1c40f; color: #0f172a; border: none; padding: 12px 25px; border-radius: 8px; font-weight: 700; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px 25px; background: #1e293b; color: #94a3b8; font-size: 12px; text-transform: uppercase; }
        td { padding: 15px 25px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .btn-delete { color: #ef4444; text-decoration: none; font-weight: 600; padding: 6px 12px; border: 1px solid #ef4444; border-radius: 6px; }
        .btn-delete:hover { background: #ef4444; color: white; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; }
        .success { background: #dcfce7; color: #16a34a; border: 1px solid #16a34a; }
        .error { background: #fee2e2; color: #ef4444; border: 1px solid #ef4444; }
        .status-badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; }
        .bg-available { background: #dcfce7; color: #16a34a; }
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
            if(isset($_GET['msg']) && $_GET['msg'] == 'deleted') {
                echo "<div class='alert error'>Taxi removed from the fleet.</div>";
            }
        ?>
    </div>

    <div class="card">
        <div class="card-header"><i class="fas fa-plus-circle"></i> <h3>Add New Taxi</h3></div>
        <form method="POST" class="form-grid">
            <input type="text" name="vehicle_number" placeholder="Vehicle Number (e.g. ABC-1234)" required>
            <input type="text" name="model" placeholder="Car Model (e.g. Toyota Camry)" required>
            <select name="type" required>
                <option value="Standard">Standard</option>
                <option value="Premium">Premium</option>
                <option value="Economy">Economy</option>
            </select>
            <button type="submit" name="add_taxi" class="btn-submit">Register Vehicle</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header"><i class="fas fa-car"></i> <h3>Current Fleet Inventory</h3></div>
        <table>
            <thead>
                <tr>
                    <th>Vehicle Details</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $taxis->fetch_assoc()): ?>
                <tr>
                    <td>
                        <div style="font-weight:700; color:#0f172a;"><?php echo $row['vehicle_number']; ?></div>
                        <div style="font-size:12px; color:#94a3b8;"><?php echo $row['model']; ?></div>
                    </td>
                    <td><?php echo $row['type']; ?></td>
                    <td><span class="status-badge bg-available"><?php echo $row['status']; ?></span></td>
                    <td>
                        <a href="update_taxi.php?id=<?php echo $row['taxi_id']; ?>" style="color: #0ea5e9; text-decoration:none; margin-right:15px; font-weight:600;">Edit</a>
                        <a href="manage_taxis.php?delete_id=<?php echo $row['taxi_id']; ?>" class="btn-delete" onclick="return confirm('Remove this vehicle?')">Delete</a>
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
    }, 3000);
</script>

</body>
</html>