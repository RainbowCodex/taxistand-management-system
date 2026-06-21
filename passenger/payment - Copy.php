<?php
session_start();
include('../db_config.php');

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// FIX: Updated query to use correct column names and handle the Fatal Error
$history_query = $conn->query("SELECT * FROM bookings WHERE passenger_id = '$user_id' AND status = 'COMPLETED' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments | TaxiStand</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; padding: 40px; color: #0f172a; }
        .payment-container { max-width: 1000px; margin: auto; }
        .grid { display: grid; grid-template-columns: 350px 1fr; gap: 30px; margin-top: 20px; }
        .card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; }
        
        h2 { font-size: 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #1e293b; }
        
        /* Payment Method Styling */
        .method-option { display: flex; align-items: center; gap: 15px; padding: 18px; border: 2px solid #f1f5f9; border-radius: 15px; margin-bottom: 12px; cursor: pointer; transition: 0.3s; position: relative; }
        .method-option:hover { border-color: #f1c40f; background: #fffdf5; }
        .method-option input[type="radio"] { cursor: pointer; accent-color: #f1c40f; width: 18px; height: 18px; }
        .method-icon { font-size: 20px; width: 30px; text-align: center; }

        /* Table Styling matching your Admin Reports */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; font-size: 12px; color: #64748b; padding: 12px 10px; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; }
        td { padding: 15px 10px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        
        .status-paid { color: #16a34a; font-weight: 700; font-size: 11px; background: #dcfce7; padding: 5px 12px; border-radius: 20px; text-transform: uppercase; }
        .btn-report { background: #0f172a; color: white; padding: 12px 20px; border-radius: 10px; text-decoration: none; font-size: 13px; font-weight: 600; transition: 0.2s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-report:hover { background: #1e293b; }
        .btn-save { width: 100%; background: #f1c40f; border: none; padding: 15px; border-radius: 12px; font-weight: 800; color: #0f172a; cursor: pointer; margin-top: 10px; transition: 0.3s; }
    </style>
</head>
<body>

    <div class="payment-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
            <div>
                <h1 style="font-size: 28px;">Payment Settings</h1>
                <p style="color: #64748b; font-size: 14px;">Manage your methods and view transaction reports.</p>
            </div>
            <a href="pass_dashboard.php" style="color: #64748b; text-decoration: none; font-weight: 600;"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>

        <div class="grid">
            <div class="card">
                <h2><i class="fas fa-wallet" style="color: #f1c40f;"></i> Select Method</h2>
                <form>
                    <label class="method-option">
                        <input type="radio" name="pay_method" checked>
                        <div class="method-icon"><i class="fas fa-money-bill-wave" style="color: #16a34a;"></i></div>
                        <div>
                            <div style="font-weight: 700; font-size: 14px;">Cash on Arrival</div>
                            <div style="font-size: 12px; color: #64748b;">Pay after your trip</div>
                        </div>
                    </label>

                    <label class="method-option">
                        <input type="radio" name="pay_method">
                        <div class="method-icon"><i class="fab fa-cc-visa" style="color: #2563eb;"></i></div>
                        <div>
                            <div style="font-weight: 700; font-size: 14px;">Credit / Debit Card</div>
                            <div style="font-size: 12px; color: #64748b;">Visa, Mastercard</div>
                        </div>
                    </label>

                    <label class="method-option">
                        <input type="radio" name="pay_method">
                        <div class="method-icon"><i class="fas fa-mobile-alt" style="color: #9333ea;"></i></div>
                        <div>
                            <div style="font-weight: 700; font-size: 14px;">Digital Wallet</div>
                            <div style="font-size: 12px; color: #64748b;">EasyPaisa, JazzCash</div>
                        </div>
                    </label>

                    <button type="button" class="btn-save" onclick="alert('Payment preference saved!')">SAVE PREFERENCE</button>
                </form>
            </div>

            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2><i class="fas fa-history" style="color: #f1c40f;"></i> Recent Transactions</h2>
                    <a href="generate_payment_report.php" class="btn-report">
                        <i class="fas fa-file-export"></i> GENERATE REPORT
                    </a>
                </div>

                <?php if ($history_query && $history_query->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Route Detail</th>
                            <th>Fare</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $history_query->fetch_assoc()): ?>
                        <tr>
                            <td style="font-weight: 600;"><?php echo date('d M, Y', strtotime($row['created_at'])); ?></td>
                            <td style="color: #475569;">
                                <?php echo htmlspecialchars($row['pickup_location']); ?> 
                                <i class="fas fa-long-arrow-alt-right" style="margin: 0 5px; color: #cbd5e1;"></i> 
                                <?php echo htmlspecialchars($row['drop_location']); ?>
                            </td>
                            <td style="font-weight: 700;">Rs. <?php echo number_format($row['fare'], 2); ?></td>
                            <td><span class="status-paid">PAID</span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px; color: #94a3b8;">
                        <i class="fas fa-receipt" style="font-size: 40px; margin-bottom: 10px; opacity: 0.5;"></i>
                        <p>No completed payments found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>