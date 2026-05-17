<?php
include('../db.php');

if(isset($_POST['save'])){

    $customer_id = $_POST['customer_id'];
    $previous = $_POST['previous'];
    $current = $_POST['current'];

    $query = "INSERT INTO meter_readings
    (customer_id, previous_reading, current_reading, reading_date)

    VALUES
    ('$customer_id','$previous','$current',NOW())";

    mysqli_query($conn, $query);

    echo "Reading Added Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Reading</title>
</head>
<body>

<h2>Add Meter Reading</h2>

<form method="POST">

Customer ID:<br>
<input type="number" name="customer_id" required><br><br>

Previous Reading:<br>
<input type="number" name="previous" required><br><br>

Current Reading:<br>
<input type="number" name="current" required><br><br>

<button type="submit" name="save">Save Reading</button>

</form>

</body>
</html>