<?php
session_start();
require_once 'db.php';

// Security: Only allow Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_user = mysqli_real_escape_string($conn, $_POST['username']);
    $new_pass = $_POST['password'];
    $current_admin = $_SESSION['user'];

    if (!empty($new_pass)) {
        // Update both (assuming plain text for your current admin setup)
        $sql = "UPDATE users SET username = '$new_user', password = '$new_pass' WHERE username = '$current_admin'";
    } else {
        // Update only username
        $sql = "UPDATE users SET username = '$new_user' WHERE username = '$current_admin'";
    }

    if (mysqli_query($conn, $sql)) {
        $_SESSION['user'] = $new_user;
        $success = "Admin settings updated successfully!";
    } else {
        $error = "Update failed: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Settings | CivicWater</title>
    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .settings-card { background: white; padding: 40px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; width: 400px; }
        h2 { color: #1e3a8a; margin-top: 0; font-weight: 800; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #64748b; font-size: 0.9rem; }
        input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; }
        .btn-save { background: #1e3a8a; color: white; border: none; padding: 14px; width: 100%; border-radius: 8px; font-weight: 700; cursor: pointer; margin-top: 10px; }
        .msg { padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-size: 0.9rem; font-weight: 600; }
        .msg-success { background: #dcfce7; color: #166534; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #64748b; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="settings-card">
        <h2>Admin Settings</h2>
        
        <?php if($success): ?>
            <div class="msg msg-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Admin Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($_SESSION['user']); ?>" required>
            </div>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password" placeholder="Leave blank to keep current">
            </div>
            <button type="submit" class="btn-save">Save Changes</button>
            <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        </form>
    </div>
</body>
</html>