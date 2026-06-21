<?php
session_start();
// Database Configuration
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "taxistand";

$conn = new mysqli($host, $user, $pass, $dbname);
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Check if user exists with the selected role
    $sql = "SELECT * FROM passengers WHERE email = '$email' AND role = '$role'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Verify the hashed password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['passenger_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            // Redirect based on role
            if ($role == 'admin') {
                header("Location: ../admin/admin_dashboard.php");
            } elseif ($role == 'driver') {
                header("Location: ../driver/driver_dashboard.php");
            } else {
                header("Location: pass_dashboard.php");
            }
            exit();
        } else {
            $message = "<div class='alert error'>Invalid password!</div>";
        }
    } else {
        $message = "<div class='alert error'>No account found for this role!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Taxi Stand System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
            background-image: radial-gradient(circle at 50% 50%, #1e293b 0%, #0f172a 100%);
            display: flex; justify-content: center; align-items: center; min-height: 100vh; color: #f8fafc;
        }
        .login-card {
            background: #1e293b; padding: 40px; border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid #334155; width: 100%; max-width: 400px;
        }
        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { font-size: 28px; color: #f1c40f; text-transform: uppercase; }
        
        .form-group { margin-bottom: 20px; position: relative; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 14px; color: #cbd5e1; }
        .form-control {
            width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid #334155;
            background: #0f172a; color: white; font-size: 15px;
        }
        .form-control:focus { outline: none; border-color: #f1c40f; }

        .flex-helper { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .forgot-link { color: #f1c40f; text-decoration: none; font-size: 13px; font-weight: 600; }
        
        .btn-submit {
            width: 100%; padding: 14px; background: #f1c40f; color: #0f172a;
            border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.3s;
        }
        .btn-submit:hover { background: #d4ac0d; transform: translateY(-2px); }

        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-size: 14px; }
        .error { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid #ef4444; }
        .footer-text { text-align: center; margin-top: 25px; font-size: 14px; color: #94a3b8; }
        .footer-text a { color: #f1c40f; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="header">
        <i class="fas fa-taxi" style="font-size: 40px; color: #f1c40f; margin-bottom: 10px;"></i>
        <h2>Welcome Back</h2>
    </div>

    <?php echo $message; ?>

    <form action="login.php" method="POST">
        <div class="form-group">
            <label>Login As</label>
            <select name="role" class="form-control" required>
                <option value="user">User (Passenger)</option>
                <option value="driver">Driver</option>
                <option value="admin">Administrator</option>
            </select>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="yourname@email.com" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <div class="flex-helper">
            <label style="font-size: 13px; color: #94a3b8; cursor: pointer;">
                <input type="checkbox"> Remember me
            </label>
            <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
        </div>

        <button type="submit" class="btn-submit">Sign In</button>
    </form>

    <div class="footer-text">
        Don't have an account? <a href="register.php">Register Now</a>
    </div>
</div>

</body>
</html>