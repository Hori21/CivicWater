<?php
session_start();
// 1. Connection to your database
$conn = mysqli_connect("localhost", "root", "", "water_billing_db");

// Check if user is logged in (Security)
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

// 2. Fetch customers for the dropdown menu
$customer_query = "SELECT customer_id, fullname FROM customers ORDER BY fullname ASC";
$customers = mysqli_query($conn, $customer_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaFlow | Generate Bill</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 40px auto;
        }
        select, input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            display: block;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            font-weight: 600;
            color: var(--text-dark);
        }
        .row {
            display: flex;
            gap: 15px;
        }
        .row .form-group {
            flex: 1;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="form-container">
            <div class="card">
                <h2 style="color: var(--primary); margin-bottom: 20px;">Generate New Bill</h2>
                
                <form action="process_billing.php" method="POST">
                    
                    <div class="form-group">
                        <label>Select Customer</label>
                        <select name="customer_id" required>
                            <option value="">-- Choose a Customer --</option>
                            <?php while($row = mysqli_fetch_assoc($customers)): ?>
                                <option value="<?php echo $row['customer_id']; ?>">
                                    <?php echo htmlspecialchars($row['fullname']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Billing Month</label>
                        <select name="billing_month" required>
                            <?php
                            $months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
                            $currentYear = date("Y");
                            foreach ($months as $m) {
                                $val = "$m $currentYear";
                                echo "<option value='$val'>$val</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label>Period From</label>
                            <input type="date" name="period_from" required>
                        </div>
                        <div class="form-group">
                            <label>Period To</label>
                            <input type="date" name="period_to" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label>Previous Reading (m³)</label>
                            <input type="number" step="0.01" name="previous_rdg" placeholder="0.00" required>
                        </div>
                        <div class="form-group">
                            <label>Present Reading (m³)</label>
                            <input type="number" step="0.01" name="present_rdg" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Due Date</label>
                        <input type="date" name="due_date" required>
                    </div>

                    <div style="display: flex; gap: 10px; margin-top: 30px;">
                        <button type="submit" class="btn btn-primary" style="flex: 2;">Save & Create Bill</button>
                        <a href="view_bills.php" class="btn" style="flex: 1; text-align: center; background: #64748b; color: white; text-decoration: none;">Cancel</a>
                    </div>

                </form>
            </div>
        </div>
    </div>

</body>
</html>