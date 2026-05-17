<?php
session_start();
require_once 'db.php';
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");// Check if admin is logged in
    
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Fetch total customers
$customer_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM customers");
$customer_count = mysqli_fetch_assoc($customer_count_query)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CivicWater</title>
    <style>
        :root {
            --primary: #1e3a8a;
            --danger: #ef4444;
            --bg: #f8fafc;
            --white: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }
        body { background: var(--bg); font-family: 'Segoe UI', sans-serif; margin: 0; }
        .civic-nav { background: var(--white); border-bottom: 1px solid #e2e8f0; height: 75px; display: flex; align-items: center; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .nav-inner { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; }
        .logo { text-decoration: none; color: var(--primary); font-size: 1.6rem; font-weight: 900; letter-spacing: 0.5px; }
        .nav-links { display: flex; align-items: center; gap: 15px; }
        .n-link { text-decoration: none; color: var(--text-muted); font-weight: 600; padding: 10px 18px; border-radius: 8px; transition: all 0.3s ease; font-size: 14px; display: inline-flex; align-items: center; }
        .n-link:not(.btn-nav):hover { background: #f1f5f9; color: var(--primary); }
        .btn-nav { border: 2px solid transparent; }
        .btn-nav:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); }
        .btn-settings { border: 2px solid var(--primary); color: var(--primary); }
        .btn-settings:hover { background: var(--primary); color: white !important; }
        .btn-logout { border: 2px solid var(--danger); color: var(--danger); }
        .btn-logout:hover { background: var(--danger); color: white !important; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2); }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .welcome-card { background: var(--white); padding: 30px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 25px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: var(--white); padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0; }
        .stat-card h3 { margin: 0; color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase; }
        .stat-card p { margin: 10px 0 0 0; font-size: 2rem; font-weight: 800; color: var(--primary); }
        table { width: 100%; border-collapse: collapse; background: var(--white); border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; }
        th { text-align: left; background: #f8fafc; padding: 15px; color: var(--text-muted); font-size: 0.85rem; border-bottom: 2px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: var(--text-main); }
    </style>
</head>
<body>
    <nav class="civic-nav">
        <div class="nav-inner">
            <a href="dashboard.php" class="logo">CIVICWATER</a>
            <div class="nav-links">
                <a href="dashboard.php" class="n-link">Dashboard</a>
                <a href="customers/view_customers.php" class="n-link">Customers</a>
                <a href="bills/view_bills.php" class="n-link">Billing</a>
                <a href="admin_settings.php" class="n-link btn-nav btn-settings">Settings</a>
                <a href="logout.php" class="n-link btn-nav btn-logout">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="welcome-card">
            <h1 style="margin:0; color: var(--primary);">Welcome, Admin <?php echo htmlspecialchars($_SESSION['user']); ?>!</h1>
            <p style="color: var(--text-muted); margin: 5px 0 0 0;">Asingan Branch Administration Portal</p>
        </div>
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Customers</h3>
                <p><?php echo $customer_count; ?></p>
            </div>
            <div class="stat-card">
                <h3>System Status</h3>
                <p style="color: #10b981; font-size: 1.2rem;">● Active & Online</p>
            </div>
        </div>
    </div>
</body>
</html>