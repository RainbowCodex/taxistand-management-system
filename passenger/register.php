<?php
// Database Configuration
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "taxistand";

$conn = new mysqli($host, $user, $pass, $dbname);
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    if ($password !== $confirm_password) {
        $message = "<div class='alert error'>Passwords do not match!</div>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $checkEmail = "SELECT email FROM passengers WHERE email = '$email'";
        $result = $conn->query($checkEmail);

        if ($result->num_rows > 0) {
            $message = "<div class='alert error'>Email already exists!</div>";
        } else {
            $sql = "INSERT INTO passengers (name, email, password, phone, address, dob, role) 
                    VALUES ('$name', '$email', '$hashed_password', '$phone', '$address', '$dob', '$role')";
            
            if ($conn->query($sql) === TRUE) {
                $message = "<div class='alert success'>Account created successfully! <a href='login.php' style='color:white;'>Login here</a></div>";
            } else {
                $message = "<div class='alert error'>Error: " . $conn->error . "</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Taxi Stand System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
            background-image: radial-gradient(circle at 50% 50%, #1e293b 0%, #0f172a 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 40px 20px; /* Extra padding for scrolling on mobile */
            color: #f8fafc;
        }

        .container { width: 100%; max-width: 450px; }

        .register-card {
            background: #1e293b;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid #334155;
        }

        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { font-size: 28px; font-weight: 700; color: #f1c40f; text-transform: uppercase; }
        .header p { color: #94a3b8; font-size: 14px; margin-top: 5px; }

        /* Vertical Layout logic */
        .form-group { margin-bottom: 20px; display: flex; flex-direction: column; }
        .form-group label { margin-bottom: 8px; font-size: 14px; color: #cbd5e1; font-weight: 500; }
        
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid #334155;
            background: #0f172a;
            color: white;
            font-size: 15px;
            transition: border-color 0.3s ease;
        }

        .form-control:focus { outline: none; border-color: #f1c40f; }

        /* Style for the dropdown/select */
        select.form-control { cursor: pointer; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='white'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 1rem center; background-size: 1em; }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: #f1c40f;
            color: #0f172a;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            text-transform: uppercase;
        }

        .btn-submit:hover { background: #d4ac0d; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(241, 196, 15, 0.3); }

        .footer-text { text-align: center; margin-top: 25px; font-size: 14px; color: #94a3b8; }
        .footer-text a { color: #f1c40f; text-decoration: none; font-weight: 600; }

        .alert { padding: 15px; border-radius: 10px; margin-bottom: 25px; font-size: 14px; text-align: center; }
        .success { background: rgba(34, 197, 94, 0.1); color: #4ade80; border: 1px solid #22c55e; }
        .error { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid #ef4444; }
    </style>
</head>
<body>

<div class="container">
    <div class="register-card">
        <div class="header">
            <h2>Taxi Stand</h2>
            <p>Registration Form</p>
        </div>

        <?php echo $message; ?>

        <form action="register.php" method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control" placeholder="03xxxxxxxxx" required>
            </div>

            <div class="form-group">
                <label>Home Address</label>
                <input type="text" name="address" class="form-control" placeholder="Street, City, State" required>
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Select Role</label>
                <select name="role" class="form-control" required>
                    <option value="" disabled selected>-- Choose Role --</option>
                    <option value="user">User (Passenger)</option>
                    <option value="driver">Driver</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>

            <button type="submit" class="btn-submit">Create Account</button>
        </form>

        <div class="footer-text">
            Already a member? <a href="login.php">Login here</a>
        </div>
    </div>
</div>

</body>
</html>