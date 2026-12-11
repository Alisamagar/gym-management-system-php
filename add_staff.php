<?php 
include('func.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Staff</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 650px;">
    <div class="card shadow-sm border-0">
        
        <!-- Header Bar -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 font-weight-bold">Add New Staff</h5>
            <a href="admin-panel.php" class="btn btn-light btn-sm font-weight-bold">&larr; Go Back</a>
        </div>
        
        <div class="card-body p-4">
            <form action="func.php" method="POST" autocomplete="off">
                
                <!-- First Name -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">First Name:</label>
                    <input type="text" name="fname" class="form-control" placeholder="Enter First Name" required>
                </div>

                <!-- Last Name -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Last Name:</label>
                    <input type="text" name="lname" class="form-control" placeholder="Enter Last Name" required>
                </div>

                <!-- Email ID -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Email ID:</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter Email Address" value="" autocomplete="off" required>
                </div>

                <!-- Contact Number -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Contact Number:</label>
                    <input type="text" name="contact" class="form-control" placeholder="Enter Contact Number" required>
                </div>

                <!-- Staff Role Dropdown -->
                <div class="form-group mb-4">
                    <label class="font-weight-bold">Staff Role:</label>
                    <select name="role" class="form-control" required>
                        <option value="" disabled selected>-- Select Role --</option>
                        <option value="Manager">Manager</option>
                        <option value="Receptionist">Receptionist</option>
                        <option value="Trainer">Trainer</option>
                        <option value="Cleaner">Cleaner</option>
                        <option value="Support Staff">Support Staff</option>
                    </select>
                </div>

                <!-- Submit Button -->
                <button type="submit" name="add_staff_submit" class="btn btn-primary font-weight-bold px-4">
                    Add Staff
                </button>

            </form>
        </div>

    </div>
</div>

</body>
</html>