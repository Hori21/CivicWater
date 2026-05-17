<?php
session_start(); // CRITICAL: Must be at the very top
require_once('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Step 1: Insert basic info
    $insert_customer = "INSERT INTO customers (fullname, contact, address, password, status, date_registered) 
                        VALUES ('$fullname', '$contact', '$address', '$pass', 'Active', NOW())";

    if (mysqli_query($conn, $insert_customer)) {
        $new_id = mysqli_insert_id($conn);
        $generated_acc = "ACC-" . (1000 + $new_id);

        // Step 2: Update with generated Account Number
        $update_acc = "UPDATE customers SET account_number = '$generated_acc' WHERE customer_id = $new_id";
        
        if (mysqli_query($conn, $update_acc)) {
            // SUCCESS: Store the account number in a session to show the popup on the next page
            $_SESSION['new_acc'] = $generated_acc; 
            header("Location: register.php"); // Redirect back to register to see the popup
            exit();
        } else {
            header("Location: register.php?error=Failed to generate account number.");
            exit();
        }
    } else {
        header("Location: register.php?error=Registration failed. Database error.");
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}
?>