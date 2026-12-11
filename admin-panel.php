<?php
// Database configuration
$hostname = "localhost";
$username = "root";
$password = "";
$databaseName = "gym_db";

// Connect to MySQL database
$connect = mysqli_connect($hostname, $username, $password, $databaseName);

// Fetch trainers list for registration dropdown
$query = "SELECT * FROM `Trainer`";
$result1 = mysqli_query($connect, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Gym Management System</title>
    
    <!-- Bootstrap 4 & FontAwesome Icons -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar-custom {
            background-color: #007bff;
            color: white;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 15px;
        }

        .section-title {
            text-align: center;
            color: #333;
            font-weight: 600;
            margin-bottom: 30px;
        }

        /* Card Grid Layout */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card-panel {
            background: #ffffff;
            border-radius: 8px;
            padding: 25px 20px;
            text-align: center;
            border: none;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-panel:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        .card-icon {
            font-size: 38px;
            color: #007bff;
            margin-bottom: 12px;
        }

        .card-panel h5 {
            font-weight: 600;
            color: #222;
            margin-bottom: 8px;
        }

        .card-panel p {
            font-size: 13px;
            color: #666;
            margin-bottom: 20px;
        }

        .registration-box {
            background: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            margin-bottom: 50px;
        }

        .registration-header {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 25px;
            font-size: 18px;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <!-- Header Navigation -->
    <div class="navbar-custom d-flex justify-content-between align-items-center">
        <h4 class="m-0">Admin Dashboard</h4>
        <span>Welcome, Admin</span>
    </div>

    <div class="dashboard-container">
        <h2 class="section-title">Admin Control Panel</h2>

        <!-- Card Grid matching Staff Dashboard style -->
        <div class="dashboard-grid">

            <div class="card-panel">
                <div>
                    <i class="fa-solid fa-user-plus card-icon"></i>
                    <h5>Register Member</h5>
                    <p>Add new gym members into the database.</p>
                </div>
                <a href="register.php" class="btn btn-primary btn-block font-weight-bold">Go to Registration</a>
            </div>

            <div class="card-panel">
                <div>
                    <i class="fa-solid fa-address-card card-icon"></i>
                    <h5>Member Details</h5>
                    <p>View and search registered gym members list.</p>
                </div>
                <a href="trainer_details.php" class="btn btn-primary btn-block">View Members</a>
            </div>

            <div class="card-panel">
                <div>
                    <i class="fa-solid fa-box-open card-icon"></i>
                    <h5>Package Details</h5>
                    <p>Manage membership packages and subscription tiers.</p>
                </div>
                <a href="package.php" class="btn btn-primary btn-block">View Packages</a>
                 <a href="add_package.php" class="btn btn-primary btn-block">Add Packages</a>
            </div>

            <div class="card-panel">
                <div>
                    <i class="fa-solid fa-file-invoice-dollar card-icon"></i>
                    <h5>Payments</h5>
                    <p>Track membership billing, invoices, and payment logs.</p>
                </div>
                <a href="payment.php" class="btn btn-primary btn-block">View Payments</a>
            </div>

            <div class="card-panel">
                <div>
                    <i class="fa-solid fa-dumbbell card-icon"></i>
                    <h5>Trainer Details</h5>
                    <p>Check full list of available gym trainers.</p>
                </div>
                <a href="trainer.php" class="btn btn-primary btn-block">View Trainers</a>
            </div>

            <div class="card-panel">
                <div>
                    <i class="fa-solid fa-user-ninja card-icon"></i>
                    <h5>Add New Trainer</h5>
                    <p>Register new fitness instructors to the team.</p>
                </div>
                <a href="add_trainer.php" class="btn btn-primary btn-block">Add Trainer</a>
            </div>

            <div class="card-panel">
                <div>
                    <i class="fa-solid fa-users-gear card-icon"></i>
                    <h5>Staff Details</h5>
                    <p>View and manage staff accounts and credentials.</p>
                </div>
                <a href="staff_details.php" class="btn btn-primary btn-block">View Staff</a>
            </div>

            <div class="card-panel">
                <div>
                    <i class="fa-solid fa-user-tie card-icon"></i>
                    <h5>Add New Staff</h5>
                    <p>Onboard new administrative and support personnel.</p>
                </div>
                <a href="add_staff.php" class="btn btn-primary btn-block">Add Staff</a>
            </div>

            <div class="card-panel">
                <div>
                    <i class="fa-solid fa-calendar-days card-icon"></i>
                    <h5>Leave Details</h5>
                    <p>Overview of all leave records and approval history.</p>
                </div>
                <a href="leave.php" class="btn btn-primary btn-block">Leave Details</a>
            </div>

            <div class="card-panel">
                <div>
                    <i class="fa-solid fa-right-from-bracket card-icon text-danger"></i>
                    <h5 class="text-danger">Logout</h5>
                    <p>Sign out safely from your admin account session.</p>
                </div>
                <a href="logout.php" class="btn btn-danger btn-block">Logout</a>
            </div>

        </div>
        
</body>
</html>
   