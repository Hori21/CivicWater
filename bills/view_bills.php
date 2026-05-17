<?php
session_start();
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");

if (!isset($_SESSION['user'])) { 
    header("Location: ../index.php"); 
    exit(); 
}

// 1. Database Connection with path stepping out
require_once '../db.php';

// 2. Verify $conn
if (!isset($conn)) {
    die("Error: Database connection variable is not defined in db.php.");
}

// 3. The SQL Query (Assuming bills table has customer_id column)
$query = "SELECT b.*, c.fullname, c.account_number 
          FROM bills b 
          JOIN customers c ON b.customer_id = c.customer_id 
          ORDER BY b.bill_id DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CivicWater | Billing Records</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root { --civic-navy: #1e3a8a; }
        body { background-color: #f1f5f9; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .civic-nav { background: white; border-bottom: 1px solid #e2e8f0; height: 75px; display: flex; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .nav-inner { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #f8fafc; color: #64748b; font-size: 0.85rem; text-transform: uppercase; }
        .status-badge { padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; }
        .status-badge.paid { background: #dcfce7; color: #166534; }
        .status-badge.unpaid { background: #fee2e2; color: #991b1b; }
        .acc-text { font-family: monospace; color: var(--civic-navy); font-weight: bold; }
        .btn-civic { background: var(--civic-navy); color: white; padding: 10px 15px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>

    <nav class="civic-nav">
        <div class="nav-inner">
            <a href="../dashboard.php" style="text-decoration: none; color: var(--civic-navy); font-size: 1.6rem; font-weight: 900;">CIVICWATER</a>
            <a href="../dashboard.php" style="text-decoration: none; color: #64748b; font-weight: 600;">← Back to Dashboard</a>
        </div>
    </nav>

    <div class="container">
        <div class="card" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <div>
                    <h2 style="margin: 0; color: var(--civic-navy);">Billing Overview</h2>
                    <p style="margin: 5px 0 0; color: #64748b; font-size: 0.9rem;">Asingan Water District - Billing Management</p>
                </div>
                <a href="generate_bill.php" class="btn-civic">+ Generate New Bill</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Bill ID</th>
                        <th>Account & Customer</th>
                        <th>Reading (Prev/Pres)</th>
                        <th>Usage</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th style="text-align: center;">Action</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>#<?php echo $row['bill_id']; ?></td>
                            <td>
                                <span class="acc-text"><?php echo htmlspecialchars($row['account_number']); ?></span><br>
                                <strong><?php echo htmlspecialchars($row['fullname']); ?></strong>
                            </td>
                            <td style="color: #64748b;">
                                <?php echo number_format($row['previous_reading'], 2); ?> → <?php echo number_format($row['present_reading'], 2); ?>
                            </td>
                            <td><strong><?php echo $row['cubic_meter_used']; ?> m³</strong></td>
                            <td style="font-weight: bold; color: var(--civic-navy);">₱<?php echo number_format($row['amount'], 2); ?></td>
                            <td>
                                <span class="status-badge <?php echo strtolower($row['status']); ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <a href="print_bill.php?id=<?php echo $row['bill_id']; ?>" target="_blank" style="color: var(--civic-navy); font-weight: bold; text-decoration: none;">Print</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">No records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>