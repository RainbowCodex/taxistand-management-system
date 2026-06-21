<?php
include('../db_config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../passenger/login.php");
    exit();
}

if (!isset($_GET['id'])) { header("Location: manage_taxis.php"); exit(); }

$id = intval($_GET['id']);
$taxi = $conn->query("SELECT * FROM taxis WHERE taxi_id = $id")->fetch_assoc();

if (isset($_POST['update'])) {
    $v_num = mysqli_real_escape_string($conn, $_POST['vehicle_number']);
    $model = mysqli_real_escape_string($conn, $_POST['model']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "UPDATE taxis SET vehicle_number='$v_num', model='$model', type='$type', status='$status' WHERE taxi_id=$id";
    if ($conn->query($sql)) {
        header("Location: manage_taxis.php?msg=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Taxi | TaxiStand Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Exact styles from your update_driver.php */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; padding: 40px; }
        .container { max-width: 500px; margin: auto; }
        .branding-header { display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 40px; }
        .branding-header i { font-size: 35px; color: #f1c40f; }
        .branding-header h2 { font-size: 24px; color: #0f172a; text-transform: uppercase; }
        .card { background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; overflow: hidden; }
        .card-header { background: #0f172a; color: white; padding: 20px; display: flex; align-items: center; gap: 10px; }
        .card-header i { color: #f1c40f; }
        form { padding: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #64748b; font-size: 14px; }
        input, select { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; outline: none; }
        .btn-update { width: 100%; background: #f1c40f; color: #0f172a; border: none; padding: 14px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 16px; margin-top: 10px; }
        .btn-cancel { display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #94a3b8; font-weight: 600; }
    </style>
</head>
<body>

<div class="container">
    <div class="branding-header">
        <i class="fas fa-taxi"></i>
        <h2>TaxiStand <span style="color:#64748b; font-weight:400;">| Admin</span></h2>
    </div>

    <div class="card">
        <div class="card-header"><i class="fas fa-edit"></i> <h3>Edit Taxi Details</h3></div>
        <form method="POST">
            <div class="form-group">
                <label>Vehicle Number</label>
                <input type="text" name="vehicle_number" value="<?php echo $taxi['vehicle_number']; ?>" required>
            </div>
            <div class="form-group">
                <label>Model</label>
                <input type="text" name="model" value="<?php echo $taxi['model']; ?>" required>
            </div>
            <div class="form-group">
                <label>Type</label>
                <select name="type">
                    <option value="Standard" <?php if($taxi['type'] == 'Standard') echo 'selected'; ?>>Standard</option>
                    <option value="Premium" <?php if($taxi['type'] == 'Premium') echo 'selected'; ?>>Premium</option>
                    <option value="Economy" <?php if($taxi['type'] == 'Economy') echo 'selected'; ?>>Economy</option>
                </select>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="Available" <?php if($taxi['status'] == 'Available') echo 'selected'; ?>>Available</option>
                    <option value="On Trip" <?php if($taxi['status'] == 'On Trip') echo 'selected'; ?>>On Trip</option>
                    <option value="Maintenance" <?php if($taxi['status'] == 'Maintenance') echo 'selected'; ?>>Maintenance</option>
                </select>
            </div>
            <button type="submit" name="update" class="btn-update">Save Changes</button>
            <a href="manage_taxis.php" class="btn-cancel">Cancel</a>
        </form>
    </div>
</div>

</body>
</html>