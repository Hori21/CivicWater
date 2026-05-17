<?php
session_start();

// 1. Fixed Path: Since this file is in 'bills/', go up one level to find db.php
$db_path = dirname(__DIR__) . '/db.php';

if (file_exists($db_path)) {
    require_once $db_path;
} else {
    die("Error: db.php not found at " . $db_path);
}

/** @var mysqli $conn */ // This line stops the "Undefined variable" red error in VS Code

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 2. Capture and Clean Data
    $cid           = mysqli_real_escape_string($conn, $_POST['customer_id']);
    $billing_month = mysqli_real_escape_string($conn, $_POST['billing_month']);
    $period_from   = mysqli_real_escape_string($conn, $_POST['period_from']);
    $period_to     = mysqli_real_escape_string($conn, $_POST['period_to']);
    $prev_rdg      = mysqli_real_escape_string($conn, $_POST['previous_rdg']);
    $pres_rdg      = mysqli_real_escape_string($conn, $_POST['present_rdg']);
    $due_date      = mysqli_real_escape_string($conn, $_POST['due_date']);
    
    // 3. The Math
    $consumption = $pres_rdg - $prev_rdg;
    
    if ($consumption < 0) {
        header("Location: generate_bill.php?error=Present reading cannot be lower than previous.");
        exit();
    }

    $rate_per_cum = 32.57; 
    $basic_charge = $consumption * $rate_per_cum;
    $vat = $basic_charge * 0.12;
    $total_amount = $basic_charge + $vat;

    // 4. SQL Query - Optimized for your Dashboard
    $sql = "INSERT INTO bills (
                customer_id, 
                previous_reading, 
                present_reading, 
                billing_month, 
                period_from, 
                period_to, 
                cubic_meter_used, 
                amount, 
                due_date, 
                status
            ) VALUES (
                '$cid', 
                '$prev_rdg', 
                '$pres_rdg', 
                '$billing_month', 
                '$period_from', 
                '$period_to', 
                '$consumption', 
                '$total_amount', 
                '$due_date', 
                'Unpaid'
            )";

    if (mysqli_query($conn, $sql)) {
        header("Location: view_bills.php?status=success");
        exit();
    } else {
        // This will tell you exactly what is wrong if the query fails
        die("Database Error: " . mysqli_error($conn));
    }
}
?>