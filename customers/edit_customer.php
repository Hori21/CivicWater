<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: ../index.php"); exit(); }

$conn = mysqli_connect("localhost", "root", "", "water_billing_db");

// 1. GET CUSTOMER DATA TO PRE-FILL THE FORM
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = mysqli_query($conn, "SELECT * FROM customers WHERE customer_id = '$id'");
    $customer = mysqli_fetch_assoc($query);

    if (!$customer) { die("Customer not found."); }
} else {
    header("Location: view_customers.php");
    exit();
}

// 2. HANDLE THE UPDATE LOGIC
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $meter_number = mysqli_real_escape_string($conn, $_POST['meter_number']); // Added this

    $update_sql = "UPDATE customers SET 
                   fullname = '$fullname', 
                   address = '$address', 
                   contact = '$contact',
                   status = '$status',
                   meter_number = '$meter_number' 
                   WHERE customer_id = '$id'";

    if (mysqli_query($conn, $update_sql)) {
        header("Location: view_customers.php?success=Changes saved successfully!");
        exit();
    } else {
        $msg = "<div style='color:red; margin-bottom:15px; font-weight:bold;'>Update failed: " . mysqli_error($conn) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AquaFlow | Edit Customer</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background-color: var(--bg-main);">

    <?php include('../header.php'); ?>

    <div class="container">
        <div class="card" style="max-width: 600px; margin: 30px auto;">
            <div style="border-bottom: 1px solid #e2e8f0; margin-bottom: 25px; padding-bottom: 10px;">
                <h2 style="margin: 0; color: var(--primary);">Edit Consumer Details</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Updating Records for: <strong><?php echo htmlspecialchars($customer['account_number']); ?></strong></p>
            </div>

            <?php echo $msg; ?>

            <form action="" method="POST" class="styled-form">
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold; color: #64748b;">Account Number</label>
                    <input type="text" value="<?php echo htmlspecialchars($customer['account_number']); ?>" readonly 
                           style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:6px; background: #f1f5f9; color: #64748b; cursor: not-allowed;">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Meter Serial Number</label>
                    <input type="text" name="meter_number" value="<?php echo htmlspecialchars($customer['meter_number']); ?>" required 
                           style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:6px;">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Full Name</label>
                    <input type="text" name="fullname" value="<?php echo htmlspecialchars($customer['fullname']); ?>" required 
                           style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:6px;">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Complete Address</label>
                    <textarea name="address" rows="2" required
                              style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;"><?php echo htmlspecialchars($customer['address']); ?></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Contact Number</label>
                    <input type="text" name="contact" value="<?php echo htmlspecialchars($customer['contact']); ?>" required 
                           style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:6px;">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Account Status</label>
                    <select name="status" style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:6px;">
                        <?php 
                            $curr_status = isset($customer['status']) ? $customer['status'] : 'Active';
                        ?>
                        <option value="Active" <?php if($curr_status == 'Active') echo 'selected'; ?>>Active</option>
                        <option value="Inactive" <?php if($curr_status == 'Inactive') echo 'selected'; ?>>Inactive</option>
                    </select>
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end; border-top: 1px solid #e2e8f0; margin-top: 20px; padding-top: 20px;">
                    <a href="view_customers.php" style="text-decoration:none; padding: 10px 20px; background:#f1f5f9; border-radius:6px; color:#475569; font-weight: 500;">Cancel</a>
                    <button type="submit" class="btn btn-primary" style="padding: 10px 20px; cursor:pointer;">Update Records</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>