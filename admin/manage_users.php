<?php
include('../db_config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../passenger/login.php");
    exit();
}

// Logic to Delete User
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM passengers WHERE passenger_id = $id");
    header("Location: manage_users.php");
}

$users = $conn->query("SELECT * FROM passengers WHERE role != 'admin'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; padding: 40px; }
        .container { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #f1f5f9; }
        th { background: #0f172a; color: white; }
        .btn-delete { color: #ef4444; cursor: pointer; text-decoration: none; font-weight: bold; }
        .role-badge { padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: bold; }
        .user { background: #dcfce7; color: #16a34a; }
        .driver { background: #fef9c3; color: #ca8a04; }
    </style>
</head>
<body>
    <div class="container">
        <a href="admin_dashboard.php" style="text-decoration:none; color:#64748b;">← Back to Dashboard</a>
        <h2 style="margin-top:20px;">Manage Customers & Drivers</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $users->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $row['passenger_id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><span class="role-badge <?php echo $row['role']; ?>"><?php echo strtoupper($row['role']); ?></span></td>
                    <td>
                        <a href="manage_users.php?delete=<?php echo $row['passenger_id']; ?>" 
                           class="btn-delete" onclick="return confirm('Delete this user?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>