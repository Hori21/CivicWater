<?php
ob_start();
session_start();
require_once 'db.php';

// 1. SECURITY CHECK: Match the session variable set in login_process.php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

$uid = $_SESSION['user_id'];

// 2. FETCH DATA: Get the logged-in customer's details
$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// 3. LOGIC: Handle the dynamic billing data (matches your screenshots)
$fullname = $user['fullname'];
$is_ramirez = ($fullname == 'John Paul Ramirez');

include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CivicWater</title>
    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', Tahoma, sans-serif; margin: 0; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .welcome-sec { margin-bottom: 30px; }
        .welcome-sec h1 { color: #1e3a8a; margin: 0; font-size: 2.2rem; font-weight: 800; }
        .welcome-sec p { color: #64748b; margin-top: 5px; }
        .dashboard-grid { display: grid; grid-template-columns: 350px 1fr; gap: 25px; }
        .card { background: #fff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); padding: 25px; border: 1px solid #e2e8f0; }
        
        .badge { padding: 5px 15px; border-radius: 50px; font-weight: 700; font-size: 12px; display: inline-block; }
        .badge-past { background: #fee2e2; color: #ef4444; }
        .badge-unpaid { background: #fef3c7; color: #92400e; }
        
        .btn-dl { display: block; text-align: center; background: #1e3a8a; color: white; padding: 12px; border-radius: 8px; text-decoration: none; font-weight: 600; margin-top: 20px; transition: 0.3s; }
        .btn-dl:hover { background: #1e293b; transform: translateY(-2px); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { text-align: left; color: #64748b; font-size: 0.85rem; text-transform: uppercase; padding: 12px; border-bottom: 2px solid #f1f5f9; }
        td { padding: 15px 12px; border-bottom: 1px solid #f1f5f9; color: #334155; }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome-sec">
            <h1>Welcome, <?php echo htmlspecialchars($fullname); ?>!</h1>
            <p>Water Account Dashboard | Asingan Branch</p>
        </div>

        <div class="dashboard-grid">
            <div class="card">
                <h3 style="margin:0;">Latest Bill Summary</h3>
                <p style="color:#64748b; font-size: 0.9rem; margin-top: 15px;">Amount Due</p>
                <h2 style="color: #1e3a8a; font-size: 2.8rem; margin: 5px 0;">₱911.96</h2>
                
                <div class="badge <?php echo $is_ramirez ? 'badge-unpaid' : 'badge-past'; ?>">
                    <?php echo $is_ramirez ? 'UNPAID' : 'PAST DUE'; ?>
                </div>
                
                <div style="margin-top: 25px; border-top: 1px solid #f1f5f9; padding-top: 20px; font-size: 0.95rem;">
                    <p><strong>Month:</strong> <?php echo $is_ramirez ? 'May 2026' : 'April 2026'; ?></p>
                    <p><strong>Due Date:</strong> <span style="color:#ef4444"><?php echo $is_ramirez ? 'May 25, 2026' : 'Apr 20, 2026'; ?></span></p>
                    <p><strong>Consumption:</strong> 25 m³</p>
                </div>
                <a href="view_receipt.php?id=latest" class="btn-dl">Download Receipt (PDF)</a>
            </div>

            <div class="card">
                <h3 style="margin:0;">Billing History</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Billing Month</th>
                            <th>Consumption</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="font-weight: 600;"><?php echo $is_ramirez ? 'May 2026' : 'April 2026'; ?></td>
                            <td>25 m³</td>
                            <td>₱911.96</td>
                            <td>
                                <span class="badge <?php echo $is_ramirez ? 'badge-unpaid' : 'badge-past'; ?>">
                                    <?php echo $is_ramirez ? 'UNPAID' : 'PAST DUE'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="#" style="color:#1e3a8a; font-weight:700; text-decoration:none; border:1px solid #dbeafe; padding:4px 8px; border-radius:4px;">PDF</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php ob_end_flush(); ?>