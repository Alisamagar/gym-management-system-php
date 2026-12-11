<?php 
include('func.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Package</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body style="background-color: #f8f9fa;">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Add New Package</h4>
            <a href="admin-panel.php" class="btn btn-light btn-sm">Go Back</a>
        </div>
        <div class="card-body">
            <form action="func.php" method="POST">
                <div class="mb-3">
    <label for="package_name" class="form-label">Package Name:</label>
    <select name="package_name" id="package_name" class="form-select" required>
        <option value="" disabled selected>Select a Package</option>
        <option value="Cardio Only">Cardio Only</option>
        <option value="Weight Training">Weight Training</option>
        <option value="Full Gym Access">Full Gym Access</option>
        <option value="VIP / Personal Training Combo">VIP / Personal Training Combo</option>
    </select>
</div>
                <div class="form-group">
                    <label>Duration:</label>
                    <input type="text" name="duration" class="form-control" placeholder="e.g., 1 Month / 3 Months" required>
                </div>
                <div class="form-group">
                    <label>Price / Amount (Rs.):</label>
                    <input type="text" name="amount" class="form-control" placeholder="e.g., 2000" required>
                </div>
                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Enter package details..." required></textarea>
                </div>
                <button type="submit" name="add_package_submit" class="btn btn-primary btn-block">Save Package</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>