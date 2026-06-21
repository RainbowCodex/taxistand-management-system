<?php
include('../db_config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../passenger/login.php");
    exit();
}

if (!isset($_GET['id'])) { 
    header("Location: manage_drivers.php"); 
    exit(); 
}

$id = intval($_GET['id']);
$driver_query = $conn->query("SELECT * FROM passengers WHERE passenger_id = $id AND role='driver'");
$driver = $driver_query->fetch_assoc();

// If driver doesn't exist
if (!$driver) {
    header("Location: manage_drivers.php");
    exit();
}

if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $sql = "UPDATE passengers SET name='$name', phone='$phone', email='$email' WHERE passenger_id=$id";
    
    if ($conn->query($sql)) {
        // Redirect with the 'updated' message parameter
        header("Location: manage_drivers.php?msg=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Driver | TaxiStand Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; padding: 40px; }
        .container { max-width: 500px; margin: auto; }
        
        /* Branding Header */
        .branding-header { display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 40px; }
        .branding-header i { font-size: 35px; color: #f1c40f; }
        .branding-header h2 { font-size: 24px; color: #0f172a; text-transform: uppercase; }

        /* Form Card */
        .card { background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; overflow: hidden; }
        .card-header { background: #0f172a; color: white; padding: 20px; display: flex; align-items: center; gap: 10px; }
        .card-header i { color: #f1c40f; }
        
        form { padding: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #64748b; font-size: 14px; }
        
        input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; outline: none; transition: 0.3s; }
        input:focus { border-color: #f1c40f; box-shadow: 0 0 0 3px rgba(241, 196, 15, 0.1); }
        
        .btn-update { width: 100%; background: #f1c40f; color: #0f172a; border: none; padding: 14px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 16px; margin-top: 10px; transition: 0.3s; }
        .btn-update:hover { background: #d4ac0d; }
        
        .btn-cancel { display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #94a3b8; font-weight: 600; font-size: 14px; }
        .btn-cancel:hover { color: #ef4444; }
    </style>
</head>
<body>

<div class="container">
    <div class="branding-header">
        <i class="fas fa-taxi"></i>
        <h2>TaxiStand <span style="color:#64748b; font-weight:400;">| Admin</span></h2>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-user-edit"></i>
            <h3>Edit Driver Details</h3>
        </div>
        
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($driver['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($driver['email']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($driver['phone']); ?>" required>
            </div>
            
            <button type="submit" name="update" class="btn-update">Save Changes</button>
            <a href="manage_drivers.php" class="btn-cancel">Cancel and Go Back</a>
        </form>
    </div>
</div>

</body>
</html>