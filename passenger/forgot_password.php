<?php
include('../db_config.php');
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // Verify if email and phone match in the database
    $sql = "SELECT * FROM passengers WHERE email = '$email' AND phone = '$phone'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['reset_email'] = $email; // Store in session to use on next page
        header("Location: reset_new_password.php");
        exit();
    } else {
        $message = "<div class='alert error'>Details do not match our records!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | TaxiStand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; display: flex; justify-content: center; align-items: center; min-height: 100vh; color: #f8fafc; }
        .reset-card { background: #1e293b; padding: 40px; border-radius: 20px; border: 1px solid #334155; width: 100%; max-width: 400px; text-align: center; }
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-control { width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #334155; background: #0f172a; color: white; margin-top: 5px; }
        .btn-submit { width: 100%; padding: 14px; background: #f1c40f; color: #0f172a; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; }
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .error { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid #ef4444; }
    </style>
</head>
<body>
    <div class="reset-card">
        <h2 style="color:#f1c40f; margin-bottom:10px;">Verify Identity</h2>
        <p style="color:#94a3b8; font-size:14px; margin-bottom:25px;">Enter your details to reset password</p>
        
        <?php echo $message; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Registered Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control" required placeholder="As per your profile">
            </div>
            <button type="submit" class="btn-submit">Verify Details</button>
        </form>
        <br>
        <a href="login.php" style="color:#94a3b8; text-decoration:none; font-size:13px;">Back to Login</a>
    </div>
</body>
</html>