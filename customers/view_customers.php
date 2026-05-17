<?php
session_start();
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
/** * 1. Security Check
 */
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php"); 
    exit();
}

/** * 2. Database Connection
 * Step out once to find db.php in the root folder
 */
require_once '../db.php'; 

// FORCE global scope for the connection variable
global $conn;

// Verify $conn exists
if (!isset($conn) || !$conn) {
    die("Database Error: The connection variable (\$conn) was not found. Please check your db.php file.");
}

/** * 3. Fetch Data
 */
$query = "SELECT * FROM customers ORDER BY customer_id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Directory | CivicWater</title>
    <link rel="stylesheet" href="../css/style.css"> 
    <style>
        :root {
            --primary: #1e3a8a;
            --text-muted: #64748b;
            --bg: #f8fafc;
        }
        body { background: var(--bg); font-family: 'Segoe UI', sans-serif; margin: 0; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
        .acc-badge { background: #eff6ff; color: var(--primary); padding: 4px 8px; border-radius: 4px; font-family: monospace; font-weight: bold; border: 1px solid #dbeafe; }
        .status-pill { padding: 4px 12px; border-radius: 9999px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .action-link { text-decoration: none; font-size: 0.85rem; font-weight: 600; padding: 6px 12px; border-radius: 6px; transition: 0.2s; color: #0ea5e9; border: 1px solid #0ea5e9; }
        .action-link:hover { background: #0ea5e9; color: white; }
    </style>
</head>
<body>

    <nav class="civic-nav" style="background: white; border-bottom: 1px solid #e2e8f0; height: 75px; display: flex; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div class="nav-inner" style="width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center;">
            <a href="../dashboard.php" style="text-decoration: none; color: var(--primary); font-size: 1.6rem; font-weight: 900;">CIVICWATER</a>
            <div class="nav-links">
                <a href="../dashboard.php" style="text-decoration: none; color: var(--text-muted); font-weight: 600; font-size: 14px;">← Back to Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <div>
                    <h2 style="margin: 0; color: var(--primary);">Customer Directory</h2>
                    <p style="margin: 5px 0 0; color: var(--text-muted); font-size: 0.9rem;">Manage registered accounts and service connectivity.</p>
                </div>
                <a href="add_customer.php" style="background: var(--primary); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px;">+ Add New Customer</a>
            </div>

            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 15px; text-align: left; color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Account & Meter</th>
                        <th style="padding: 15px; text-align: left; color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Full Name</th>
                        <th style="padding: 15px; text-align: left; color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Contact</th>
                        <th style="padding: 15px; text-align: left; color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Status</th>
                        <th style="padding: 15px; text-align: center; color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 15px;">
                                <span class="acc-badge"><?php echo htmlspecialchars($row['account_number']); ?></span>
                                <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 4px;">ID: #<?php echo $row['customer_id']; ?></div>
                            </td>
                            <td style="padding: 15px;"><strong><?php echo htmlspecialchars($row['fullname']); ?></strong></td>
                            <td style="padding: 15px; color: #475569;"><?php echo htmlspecialchars($row['contact']); ?></td>
                            <td style="padding: 15px;">
                                <?php 
                                    $status = !empty($row['status']) ? $row['status'] : 'Active';
                                    $is_active = (strtolower($status) == 'active');
                                    $pill_bg = $is_active ? '#dcfce7' : '#fee2e2';
                                    $pill_text = $is_active ? '#166534' : '#991b1b';
                                ?>
                                <span class="status-pill" style="background: <?php echo $pill_bg; ?>; color: <?php echo $pill_text; ?>;">
                                    <?php echo $status; ?>
                                </span>
                            </td>
                            <td style="padding: 15px; text-align: center;">
                                <a href="edit_customer.php?id=<?php echo $row['customer_id']; ?>" class="action-link">Edit / View</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="padding: 30px; text-align: center; color: var(--text-muted);">No customers found in the database.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>