<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: ../index.php"); exit(); }

$conn = mysqli_connect("localhost", "root", "", "water_billing_db");

// 1. Get the ID from the URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Fetch customer details
    $query = mysqli_query($conn, "SELECT * FROM customers WHERE customer_id = '$id'");
    $customer = mysqli_fetch_assoc($query);

    if (!$customer) { die("Customer profile not found."); }
} else {
    header("Location: view_customers.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AquaFlow | Customer Profile</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .profile-header { background: #f8fafc; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 25px; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .info-item label { display: block; font-size: 0.7rem; text-transform: uppercase; color: #64748b; font-weight: 700; margin-bottom: 6px; letter-spacing: 0.025em; }
        .info-item p { font-size: 1.1rem; color: #1e293b; margin: 0; font-weight: 600; }
        .status-tag { padding: 6px 14px; border-radius: 50px; font-size: 0.8rem; font-weight: bold; display: inline-block; }
        
        .history-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .history-table th { text-align: left; padding: 12px; color: #94a3b8; font-size: 0.8rem; border-bottom: 2px solid #f1f5f9; }
        .history-table td { padding: 12px; border-bottom: 1px solid #f1f5f9; font-size: 0.95rem; }
    </style>
</head>
<body style="background-color: var(--bg-main);">

    <?php include('../header.php'); ?>

    <div class="container" style="margin-top: 30px; max-width: 900px;">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <a href="view_customers.php" style="text-decoration:none; color: #64748b; font-size: 0.9rem; font-weight: 500;">← Back to Directory</a>
                <div style="display: flex; gap: 10px;">
                     <a href="edit_customer.php?id=<?php echo $customer['customer_id']; ?>" class="btn-secondary" style="text-decoration:none; padding: 8px 16px; font-size: 0.85rem;">Edit Profile</a>
                </div>
            </div>

            <div style="margin-bottom: 30px;">
                <h1 style="margin:0; color: var(--primary); font-size: 1.8rem;"><?php echo htmlspecialchars($customer['fullname']); ?></h1>
                <p style="color: #64748b; margin-top: 4px;">Account Overview & History</p>
            </div>

            <div class="profile-header">
                <div class="info-grid">
                    <div class="info-item">
                        <label>Account ID</label>
                        <p style="color: #0ea5e9; font-family: monospace;"><?php echo htmlspecialchars($customer['account_number']); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Meter Serial</label>
                        <p><?php echo htmlspecialchars($customer['meter_number']); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Phone Number</label>
                        <p><?php echo htmlspecialchars($customer['contact']); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Service Status</label>
                        <?php $is_active = ($customer['status'] == 'Active'); ?>
                        <div class="status-tag" style="background: <?php echo $is_active ? '#dcfce7' : '#fee2e2'; ?>; color: <?php echo $is_active ? '#166534' : '#991b1b'; ?>;">
                            <?php echo $customer['status']; ?>
                        </div>
                    </div>
                </div>
                <div style="margin-top: 25px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                    <label style="display: block; font-size: 0.7rem; text-transform: uppercase; color: #64748b; font-weight: 700; margin-bottom: 6px;">Service Address</label>
                    <p style="font-size: 1.05rem; color: #334155; line-height: 1.5;"><?php echo htmlspecialchars($customer['address']); ?></p>
                </div>
            </div>

            <div style="margin-top: 40px;">
                <h3 style="color: #1e293b; margin-bottom: 5px;">Billing History</h3>
                <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 20px;">Detailed log of all generated invoices for this account.</p>
                
                <?php
                // Fetch bills for THIS specific customer
                $bill_query = mysqli_query($conn, "SELECT * FROM bills WHERE customer_id = '$id' ORDER BY bill_id DESC");
                
                if(mysqli_num_rows($bill_query) > 0): ?>
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>Bill ID</th>
                                <th>Period</th>
                                <th>Usage</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($bill = mysqli_fetch_assoc($bill_query)): ?>
                            <tr>
                                <td>#<?php echo $bill['bill_id']; ?></td>
                                <td><?php echo $bill['billing_month']; ?></td>
                                <td><?php echo $bill['cubic_meter_used']; ?> m³</td>
                                <td style="font-weight: bold;">₱<?php echo number_format($bill['amount'], 2); ?></td>
                                <td>
                                    <span style="font-size: 0.8rem; font-weight: 600; color: <?php echo ($bill['status'] == 'Paid') ? '#16a34a' : '#ca8a04'; ?>;">
                                        <?php echo $bill['status']; ?>
                                    </span>
                                </td>
                                <td><a href="../bills/print_bill.php?id=<?php echo $bill['bill_id']; ?>" target="_blank" style="color: #0ea5e9; text-decoration: none; font-weight: 600;">Print</a></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div style="padding: 40px; background: #f8fafc; border-radius: 8px; text-align: center; border: 1px dashed #cbd5e1;">
                        <p style="color: #94a3b8; margin: 0;">No billing records have been generated for this customer yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>