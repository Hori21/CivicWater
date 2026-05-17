<?php
include('../db.php');

if(isset($_POST['pay'])){

    $bill_id = $_POST['bill_id'];
    $amount = $_POST['amount'];

    mysqli_query($conn,
    "INSERT INTO payments
    (bill_id, payment_date, amount_paid)

    VALUES
    ('$bill_id',NOW(),'$amount')");

    mysqli_query($conn,
    "UPDATE bills SET status='PAID'
    WHERE bill_id='$bill_id'");

    echo "Payment Added Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Payment</title>
</head>
<body>

<h2>Add Payment</h2>

<form method="POST">

Bill ID:<br>
<input type="number" name="bill_id" required><br><br>

Amount Paid:<br>
<input type="number" name="amount" required><br><br>

<button type="submit" name="pay">Submit Payment</button>

</form>

</body>
</html>