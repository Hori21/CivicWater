<?php
session_start();

// 1. Database Connection (Ensure db.php uses 'water_billing_db')
require_once('db.php');

if (isset($_POST['username']) && isset($_POST['password'])) {
    
    $login_id = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password']; 

    // --- STEP 1: CHECK FOR ADMIN ---
    $admin_query = "SELECT * FROM users WHERE username='$login_id' AND role='admin' LIMIT 1";
    $admin_res = mysqli_query($conn, $admin_query);

    if (mysqli_num_rows($admin_res) == 1) {
        $admin_data = mysqli_fetch_assoc($admin_res);
        
        // Admin plain text check
        if ($pass === $admin_data['password']) {
            session_regenerate_id();
            $_SESSION['user_id'] = $admin_data['id']; // Unified name
            $_SESSION['user'] = $admin_data['username'];
            $_SESSION['role'] = 'admin';
            header("Location: dashboard.php");
            exit();
        }
    }

    // --- STEP 2: CHECK FOR CUSTOMER (Nica Flores, etc.) ---
    $cust_query = "SELECT * FROM customers WHERE account_number='$login_id' LIMIT 1";
    $cust_res = mysqli_query($conn, $cust_query);

    if (mysqli_num_rows($cust_res) == 1) {
        $cust_data = mysqli_fetch_assoc($cust_res);
        
        // Verify against the $2y$10... hash in your database
        if (password_verify($pass, $cust_data['password'])) {
            session_regenerate_id();
            
            // CRITICAL FIX: Match the variable name used in user_dashboard.php
            $_SESSION['user_id'] = $cust_data['customer_id']; 
            $_SESSION['user'] = $cust_data['fullname'];
            $_SESSION['role'] = 'user';
            
            header("Location: user_dashboard.php");
            exit();
        }
    }

    // --- STEP 3: FAILURE ---
    header("Location: index.php?error=Invalid Credentials");
    exit();

} else {
    header("Location: index.php");
    exit();
}
?>