<?php
ob_start();
session_start();
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$uid = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// 1. Fetch current user data
$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// 2. Handle Profile Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $new_password = $_POST['new_password'];

    if (!empty($new_password)) {
        // Hash the new password if provided
        $hashed_pw = password_hash($new_password, PASSWORD_DEFAULT);
        $update_query = "UPDATE customers SET fullname=?, address=?, contact=?, password=? WHERE customer_id=?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("ssssi", $fullname, $address, $contact, $hashed_pw, $uid);
    } else {
        $update_query = "UPDATE customers SET fullname=?, address=?, contact=? WHERE customer_id=?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("sssi", $fullname, $address, $contact, $uid);
    }

    if ($update_stmt->execute()) {
        $_SESSION['user'] = $fullname; // Update session name
        header("Location: edit_profile.php?success=1");
        exit();
    } else {
        $error_msg = "Failed to update profile.";
    }
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile | CivicWater</title>
    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .profile-container { max-width: 600px; margin: 50px auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; color: #1e3a8a; margin-bottom: 8px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
        .btn-save { background: #1e3a8a; color: white; border: none; padding: 14px; width: 100%; border-radius: 8px; font-weight: 700; cursor: pointer; margin-top: 10px; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; text-align: center; }
        .alert-success { background: #dcfce7; color: #166534; }
    </style>
</head>
<body>
    <div class="profile-container">
        <h2 style="color:#1e3a8a; border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; margin-top: 0;">Update Profile</h2>
        
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success">Profile updated successfully!</div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact" value="<?php echo htmlspecialchars($user['contact'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>New Password (Optional)</label>
                <input type="password" name="new_password" placeholder="Leave blank to keep current">
            </div>

            <button type="submit" name="update_profile" class="btn-save">Save Changes</button>
            <div style="text-align: center; margin-top: 20px;">
            </div>
        </form>
    </div>
</body>
</html>
<?php ob_end_flush(); ?>