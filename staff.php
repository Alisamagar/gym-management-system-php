<?php
session_start();
include('func.php');
include('header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Control Panel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f6f9; }
        .card-box {
            background: #ffffff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
            margin-bottom: 25px;
            transition: transform 0.2s ease;
        }
        .card-box:hover { transform: translateY(-5px); }
        .card-box h4 { font-weight: 600; color: #333; }
        .card-box p { color: #777; font-size: 14px; height: 40px; }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4 text-center font-weight-bold">Staff Control Panel</h2>
    
    <div class="row">
        <!-- Register Member -->
        <div class="col-md-4">
            <div class="card-box">
                <div class="display-4 text-primary mb-2">+</div>
                <h4>Register Member</h4>
                <p>Add new gym members to the system database.</p>
                <a href="staff-dashboard.php?page=register" class="btn btn-primary btn-block">Go to Registration</a>
            </div>
        </div>

        <!-- Member Details -->
        <div class="col-md-4">
            <div class="card-box">
                <div class="display-4 text-primary mb-2">📋</div>
                <h4>Member Details</h4>
                <p>View and search registered gym members list.</p>
                <a href="staff-dashboard.php?page=member-details" class="btn btn-primary btn-block">View Members</a>
            </div>
        </div>

        <!-- Trainer Details -->
        <div class="col-md-4">
            <div class="card-box">
                <div class="display-4 text-primary mb-2">🏋️</div>
                <h4>Trainer Details</h4>
                <p>Check full list of available gym trainers.</p>
                <a href="staff-dashboard.php?page=trainer-details" class="btn btn-primary btn-block">View Trainers</a>
            </div>
        </div>

        <!-- Apply for Leave -->
        <div class="col-md-4">
            <div class="card-box">
                <div class="display-4 text-primary mb-2">📝</div>
                <h4>Apply for Leave</h4>
                <p>Submit a leave request application.</p>
                <a href="staff-dashboard.php?page=leave-request" class="btn btn-primary btn-block">Apply Leave</a>
            </div>
        </div>

        <!-- Edit Profile -->
        <div class="col-md-4">
            <div class="card-box">
                <div class="display-4 text-primary mb-2">✏️</div>
                <h4>Edit Profile</h4>
                <p>Update your account name, email, or password.</p>
                <a href="staff-dashboard.php?page=edit-profile" class="btn btn-primary btn-block">Edit Profile</a>
            </div>
        </div>

        <!-- Logout -->
        <div class="col-md-4">
            <div class="card-box">
                <div class="display-4 text-danger mb-2">🚪</div>
                <h4>Logout</h4>
                <p>Sign out safely from your staff account.</p>
                <a href="logout.php" class="btn btn-danger btn-block">Logout</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>