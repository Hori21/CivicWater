<?php
include('../db.php');

$query = mysqli_query($conn,
"SELECT * FROM payments");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment History</title>
</head>
<body>

<h2>Payment History</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Payment ID</th>
    <th>Bill ID</th>
    <th>Payment Date</th>
    <th>Amount Paid</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>
    <td><?php echo $row['payment_id']; ?></td>
    <td><?php echo $row['bill_id']; ?></td>
    <td><?php echo $row['payment_date']; ?></td>
    <td>₱<?php echo $row['amount_paid']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>