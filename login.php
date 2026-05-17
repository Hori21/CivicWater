<?php
session_start();
if (isset($_POST['login'])) {
    // Basic hardcoded login for testing - replace with DB check
    $_SESSION['user_id'] = 1; 
    header("Location: user_dashboard.php");
    exit();
}
?>
<form method="POST">
    <h2>CivicWater Login</h2>
    <button type="submit" name="login">Click to Test Login</button>
</form>