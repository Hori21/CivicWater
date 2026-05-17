<?php
include('../db.php');

$query = mysqli_query($conn,
"SELECT * FROM meter_readings");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Readings</title>
</head>
<body>

<h2>Meter Readings</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Reading ID</th>
    <th>Customer ID</th>
    <th>Previous</th>
    <th>Current</th>
    <th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>
    <td><?php echo $row['reading_id']; ?></td>
    <td><?php echo $row['customer_id']; ?></td>
    <td><?php echo $row['previous_reading']; ?></td>
    <td><?php echo $row['current_reading']; ?></td>
    <td><?php echo $row['reading_date']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>