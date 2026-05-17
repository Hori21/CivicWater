<?php
session_start();

// 1. Try to include the existing db.php
if (file_exists('../db.php')) {
    include('../db.php');
}

// 2. FORCED CONNECTION FALLBACK
if (!isset($conn) || !$conn) {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "water_billing_db";
    $conn = mysqli_connect($host, $user, $pass, $dbname);
}

// 3. Final Connection Check
if (!$conn) {
    die("Database Connection Error: " . mysqli_connect_error());
}

// 4. Security Check
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No Bill ID provided in the URL.");
}

$bill_id = mysqli_real_escape_string($conn, $_GET['id']);

// 5. Fetch bill details
$query = "SELECT b.*, c.fullname 
          FROM bills b 
          JOIN customers c ON b.customer_id = c.customer_id 
          WHERE b.bill_id = '$bill_id' 
          LIMIT 1";

$result = mysqli_query($conn, $query);
$bill = mysqli_fetch_assoc($result);

if (!$bill) {
    die("Error: Bill record #$bill_id not found.");
}

// --- VAT CALCULATIONS ---
$total_amount = $bill['amount'];
$subtotal = $total_amount / 1.12; // Base price before tax
$vat_amount = $total_amount - $subtotal; // The 12% VAT portion
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Bill #<?php echo $bill['bill_id']; ?></title>
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
            .receipt { border: none !important; box-shadow: none !important; margin: 0 !important; }
        }
    </style>
</head>
<body style="background-color: #f1f5f9; padding: 20px;">

    <div style="text-align: center; margin-bottom: 20px;" class="no-print">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #1e3a8a; color: white; border: none; border-radius: 5px; font-weight: bold;">
            🖨️ Click to Print
        </button>
        <a href="view_bills.php" style="margin-left: 10px; text-decoration: none; color: #64748b;">Back to List</a>
    </div>

    <div class="receipt" style="width: 320px; font-family: 'Courier New', Courier, monospace; font-size: 12px; margin: auto; padding: 20px; border: 1px solid #333; background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        
        <div style="text-align: center; text-transform: uppercase; margin-bottom: 10px;">
            <strong style="font-size: 18px;">CIVICWATER</strong><br>
            <small>Official Water Billing System</small><br>
            <small>Asingan, Pangasinan</small>
        </div>
        
        <hr style="border-top: 1px dashed #000;">
        
        <div style="margin-bottom: 10px;">
            <strong>Statement No:</strong> #CW-<?php echo $bill['bill_id']; ?><br>
            <strong>Consumer:</strong> <?php echo strtoupper(htmlspecialchars($bill['fullname'])); ?><br>
            <strong>Period:</strong> <?php echo htmlspecialchars($bill['billing_month']); ?>
        </div>

        <hr style="border-top: 1px dashed #000;">
        
        <div style="display: flex; justify-content: space-between;">
            <span>Present Rdg:</span> <span><?php echo number_format($bill['present_reading'], 2); ?></span>
        </div>
        <div style="display: flex; justify-content: space-between;">
            <span>Previous Rdg:</span> <span><?php echo number_format($bill['previous_reading'], 2); ?></span>
        </div>
        <div style="display: flex; justify-content: space-between; font-weight: bold;">
            <span>Usage (m³):</span> <span><?php echo $bill['cubic_meter_used']; ?></span>
        </div>
        
        <hr style="border-top: 1px dashed #000;">
        
        <div style="display: flex; justify-content: space-between;">
            <span>Subtotal:</span> <span>₱<?php echo number_format($subtotal, 2); ?></span>
        </div>
        <div style="display: flex; justify-content: space-between;">
            <span>VAT (12%):</span> <span>₱<?php echo number_format($vat_amount, 2); ?></span>
        </div>
        
        <div style="display: flex; justify-content: space-between; font-size: 1.1rem; font-weight: bold; padding-top: 5px;">
            <span>TOTAL AMOUNT:</span> <span>₱<?php echo number_format($total_amount, 2); ?></span>
        </div>

        <div style="text-align: center; margin-top: 20px;">
            <p>PLEASE PAY BY: <strong><?php echo date('M d, Y', strtotime($bill['due_date'])); ?></strong></p>
            <p style="font-size: 10px;">Thank you for your civic contribution.</p>
        </div>
    </div>
</body>
</html>