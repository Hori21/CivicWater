<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: ../index.php"); exit(); }

$conn = mysqli_connect("localhost", "root", "", "water_billing_db");

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);

    // --- AUTO-GENERATE NUMBERS ---
    $query = mysqli_query($conn, "SELECT customer_id FROM customers ORDER BY customer_id DESC LIMIT 1");
    $last_row = mysqli_fetch_assoc($query);
    $next_id = ($last_row) ? $last_row['customer_id'] + 1 : 1;
    
    // Create unique IDs for both Account and physical Meter
    $account_number = "ACC-" . (1000 + $next_id);
    $meter_number = "MET-" . (1000 + $next_id);

    // Insert into customers with all necessary columns
    $sql = "INSERT INTO customers (fullname, address, contact, account_number, meter_number, status) 
            VALUES ('$fullname', '$address', '$contact', '$account_number', '$meter_number', 'Active')";

    if (mysqli_query($conn, $sql)) {
        header("Location: view_customers.php?success=Account Created!");
        exit();
    } else {
        $msg = "<div style='color:red; margin-bottom:15px; font-weight:bold;'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AquaFlow | Add Customer</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background-color: var(--bg-main);">
    <?php include('../header.php'); ?>
    <div class="container">
        <div class="card" style="max-width: 600px; margin: 30px auto;">
            <div style="border-bottom: 1px solid #e2e8f0; margin-bottom: 25px; padding-bottom: 10px;">
                <h2 style="margin: 0; color: var(--primary);">Register Consumer</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Complete the details below to generate a new service account.</p>
            </div>
            
            <?php echo $msg; ?>
            
            <form action="" method="POST" class="styled-form">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Full Name</label>
                    <input type="text" name="fullname" placeholder="First Name Last Name" required style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:6px;">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Complete Address</label>
                    <textarea name="address" rows="2" placeholder="Street, Barangay, City" required
                              style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;"></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Contact Number</label>
                    <input type="text" name="contact" placeholder="09XXXXXXXXX" required style="width:100%; padding:10px; border:1px solid #e2e8f0; border-radius:6px;">
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end; align-items: center;">
                    <a href="view_customers.php" style="text-decoration:none; color:#64748b; font-weight:500;">Cancel</a>
                    <button type="submit" class="btn btn-primary" style="padding: 10px 25px; cursor:pointer;">Save Consumer</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>