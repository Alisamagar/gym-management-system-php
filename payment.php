<?php
$hostname = "localhost";
$username = "root";
$password = "";
$databaseName = "gym_db";

$con = mysqli_connect($hostname, $username, $password, $databaseName);

// Handle payment form submission with duplicate key error handling
if (isset($_POST['pay_submit'])) {
    $Payment_id    = mysqli_real_escape_string($con, $_POST['Payment_id'] ?? '');
    $Amount        = mysqli_real_escape_string($con, $_POST['Amount'] ?? '');
    $customer_id   = mysqli_real_escape_string($con, $_POST['customer_id'] ?? '');
    $customer_name = mysqli_real_escape_string($con, $_POST['customer_name'] ?? '');
    $payment_type  = mysqli_real_escape_string($con, $_POST['payment_type'] ?? '');

    try {
        $query = "INSERT INTO Payment (Payment_id, Amount, customer_id, payment_type, customer_name) 
                  VALUES ('$Payment_id', '$Amount', '$customer_id', '$payment_type', '$customer_name')";
        
        $result = mysqli_query($con, $query);

        if ($result) {
            echo "<script>alert('Payment successful.'); window.location.href='payment.php';</script>";
        }
    } catch (mysqli_sql_exception $e) {
        // Handle Duplicate Entry Error (Error code 1062)
        if ($e->getCode() == 1062) {
            echo "<script>alert('Error: Payment ID ($Payment_id) already exists. Please enter a unique Payment ID.'); window.location.href='payment.php';</script>";
        } else {
            echo "<script>alert('Database Error: " . addslashes($e->getMessage()) . "'); window.location.href='payment.php';</script>";
        }
    }
}

// Fetch existing payments from database
$query = "SELECT * FROM Payment";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Details</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body style="background-color: #ffffff; padding: 30px;">

    <div class="container-fluid">
        <!-- Blue Main Card Container -->
        <div class="card" style="background-color: #007bff; color: white; border: none; border-radius: 4px; padding: 25px;">
            
            <!-- Top Header with Go Back Button -->
            <div class="row align-items-center mb-4">
                <div class="col-md-2">
                    <a href="admin-panel.php" class="btn btn-light text-dark font-weight-bold">Go Back</a>
                </div>
                <div class="col-md-10">
                    <h2 class="m-0" style="font-weight: 500;">Payment Details</h2>
                </div>
            </div>

            <!-- Payment Table -->
            <div class="table-responsive mb-5">
                <table class="table" style="color: white; border-top: 1px solid rgba(255, 255, 255, 0.3);">
                    <thead>
                        <tr style="border-bottom: 2px solid rgba(255, 255, 255, 0.4);">
                            <th>Payment ID</th>
                            <th>Amount</th>
                            <th>Payment Type</th>
                            <th>Customer ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_array($result)): 
                                $pid   = $row['Payment_id']   ?? $row['payment_id']   ?? '';
                                $amt   = $row['Amount']       ?? $row['amount']       ?? '';
                                $ptype = $row['payment_type'] ?? $row['Payment_Type'] ?? '';
                                $cid   = $row['customer_id']  ?? $row['Customer_ID']  ?? '';
                        ?>
                        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.2);">
                            <td><?php echo htmlspecialchars($pid); ?></td>
                            <td><?php echo htmlspecialchars($amt); ?></td>
                            <td><?php echo htmlspecialchars($ptype); ?></td>
                            <td><?php echo htmlspecialchars($cid); ?></td>
                        </tr>
                        <?php 
                            endwhile; 
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>No payment records found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Make New Payment Form -->
            <h3 class="mb-4" style="font-weight: 500;">Make new Payment</h3>

            <form action="payment.php" method="POST">
                <div class="form-group">
                    <label>Payment ID</label>
                    <input type="text" name="Payment_id" class="form-control" placeholder="Enter Unique Payment ID (e.g. 501)" required>
                </div>

                <div class="form-group">
                    <label>Amount</label>
                    <input type="number" name="Amount" class="form-control" placeholder="Enter Amount" required>
                </div>

                <div class="form-group">
                    <label>Customer ID</label>
                    <input type="text" name="customer_id" class="form-control" placeholder="Enter Customer ID" required>
                </div>

                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" name="customer_name" class="form-control" placeholder="Enter Customer Name" required>
                </div>

                <!-- Payment Options Dropdown -->
                <div class="form-group">
                    <label>Payment Type</label>
                    <select name="payment_type" class="form-control" required>
                        <option value="" disabled selected>-- Select Payment Type --</option>
                        <option value="Cash">Cash</option>
                        <option value="eSewa">eSewa</option>
                        <option value="Khalti">Khalti</option>
                    </select>
                </div>

                <br>
                <input type="submit" name="pay_submit" value="PAY" class="btn btn-primary" style="background-color: #0056b3; border: none; padding: 8px 24px;">
            </form>

        </div>
    </div>

</body>
</html>