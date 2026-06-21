<?php
include('../db_config.php');
if (!isset($_SESSION['reset_email'])) { header("Location: forgot_password.php"); exit(); }

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['confirm_pass'];

    if ($new_pass === $confirm_pass) {
        $hashed_password = password_hash($new_pass, PASSWORD_BCRYPT);
        $email = $_SESSION['reset_email'];

        $sql = "UPDATE passengers SET password = '$hashed_password' WHERE email = '$email'";
        if ($conn->query($sql) === TRUE) {
            unset($_SESSION['reset_email']); // Clear session
            $message = "<div class='alert success'>Password updated! <a href='login.php' style='color:#f1c40f;'>Login now</a></div>";
        }
    } else {
        $message = "<div class='alert error'>Passwords do not match!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Password | TaxiStand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* (Use same CSS as above for consistency) */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; display: flex; justify-content: center; align-items: center; min-height: 100vh; color: #f8fafc; }
        .reset-card { background: #1e293b; padding: 40px; border-radius: 20px; border: 1px solid #334155; width: 100%; max-width: 400px; text-align: center; }
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-control { width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #334155; background: #0f172a; color: white; margin-top: 5px; }
        .btn-submit { width: 100%; padding: 14px; background: #f1c40f; color: #0f172a; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; }
        .alert { padding: 15px; border-radius: 10px; margin-bottom: 25px; text-align: center; }
        .success { background: rgba(34, 197, 94, 0.1); color: #4ade80; border: 1px solid #22c55e; }
        .error { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid #ef4444; }
    </style>
</head>
<body>
    <div class="reset-card">
        <h2 style="color:#f1c40f; margin-bottom:10px;">Reset Password</h2>
        <?php echo $message; ?>
        <form method="POST">
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="new_pass" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_pass" class="form-control" required>
            </div>
            <button type="submit" class="btn-submit">Update Password</button>
        </form>
    </div>
</body>
</html>