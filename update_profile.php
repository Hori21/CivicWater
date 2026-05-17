<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    
    // Clean inputs
    $name    = mysqli_real_escape_string($conn, $_POST['fullname']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $pass    = $_POST['password'];

    // Start building the query
    $sql = "UPDATE customers SET 
            fullname = '$name', 
            address = '$address', 
            contact_number = '$contact'";

    // Only update password if the user actually typed something new
    if (!empty($pass)) {
        // Use password_hash if you use encryption, otherwise just escape it
        $hashed_pass = mysqli_real_escape_string($conn, $pass); 
        $sql .= ", password = '$hashed_pass'";
    }

    $sql .= " WHERE customer_id = '$uid'";

    if (mysqli_query($conn, $sql)) {
        header("Location: edit_profile.php?success=1");
    } else {
        die("Error updating profile: " . mysqli_error($conn));
    }
}
?>