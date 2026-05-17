<?php
if(session_status() === PHP_SESSION_NONE) { session_start(); }
$base_url = "http://localhost/water_billing_system/";
?>
<style>
    .civic-nav { background: #ffffff; border-bottom: 1px solid #e2e8f0; height: 75px; display: flex; align-items: center; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.05); font-family: 'Segoe UI', sans-serif; }
    .nav-inner { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; }
    .nav-links { display: flex; align-items: center; gap: 15px; }
    .n-link { text-decoration: none; color: #475569; font-weight: 600; padding: 10px 18px; border-radius: 8px; transition: all 0.3s ease; font-size: 14px; }
    .n-link:hover { background: #f1f5f9; color: #1e3a8a; transform: translateY(-2px); }
    .btn-settings { border: 2px solid #1e3a8a; color: #1e3a8a; display: flex; align-items: center; gap: 8px; }
    .btn-settings:hover { background: #1e3a8a; color: #fff; }
    .btn-logout { background: #fee2e2; color: #ef4444; border: 1px solid #fecaca; }
    .btn-logout:hover { background: #ef4444; color: #fff; }
</style>

<nav class="civic-nav">
    <div class="nav-inner">
        <a href="user_dashboard.php" style="text-decoration:none; color:#1e3a8a; font-size:1.6rem; font-weight:900; letter-spacing: 0.5px;">CIVICWATER</a>
        <div class="nav-links">
            <a href="user_dashboard.php" class="n-link">Dashboard</a>
            <a href="edit_profile.php" class="n-link btn-settings">Settings</a>
            <a href="logout.php" class="n-link btn-logout">Logout</a>
        </div>
    </div>
</nav>