<?php 
include('func.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register New Trainer</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 700px;">
    <div class="card shadow-sm border-0">
        <!-- Header with Title and Go Back Button -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 font-weight-bold">Register New Trainer</h5>
            <a href="admin-panel.php" class="btn btn-light btn-sm font-weight-bold">Go Back</a>
        </div>
        
        <div class="card-body p-4">
            <form action="func.php" method="POST">
                
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Trainer ID:</label>
                    <input type="text" name="Trainer_id" class="form-control" placeholder="Enter Trainer ID" required>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">First Name:</label>
                    <input type="text" name="fname" class="form-control" placeholder="Enter First Name" required>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">Last Name:</label>
                    <input type="text" name="lname" class="form-control" placeholder="Enter Last Name" required>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">Phone:</label>
                    <input type="text" name="contact" class="form-control" placeholder="Enter Phone Number" required>
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold">Email ID:</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter Email Address" required>
                </div>

                <!-- Submit Button matches tra_submit in func.php -->
                <button type="submit" name="tra_submit" class="btn btn-primary font-weight-bold px-4">
                    Register
                </button>

            </form>
        </div>
    </div>
</div>

</body>
</html>