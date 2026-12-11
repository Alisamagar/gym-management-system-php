<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Connection
$hostname = "localhost";
$username = "root";
$password = "";
$databaseName = "gym_db";

$con = mysqli_connect($hostname, $username, $password, $databaseName);

if (!$con) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$page = $_GET['page'] ?? '';
$current_user = $_SESSION['username'];

// Fetch Trainer Details Safely
$trainer_id = "";
$trainer_fullname = ucfirst($current_user);
$trainer_email = "";
$trainer_phone = "";

try {
    $trainer_query = mysqli_query($con, "SELECT * FROM trainer WHERE Email='$current_user' OR fname='$current_user'");
    if (!$trainer_query) {
        $trainer_query = mysqli_query($con, "SELECT * FROM trainer");
    }

    if ($trainer_query && mysqli_num_rows($trainer_query) > 0) {
        $t_data = mysqli_fetch_assoc($trainer_query);
        $trainer_id = $t_data['Trainer_id'] ?? '';
        $fname = $t_data['fname'] ?? '';
        $lname = $t_data['lname'] ?? '';
        $trainer_fullname = trim("$fname $lname") ?: ucfirst($current_user);
        $trainer_email = $t_data['Email'] ?? '';
        $trainer_phone = $t_data['phone'] ?? '';
    }
} catch (Exception $e) {
    $trainer_fullname = ucfirst($current_user);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer Dashboard - Gym Management System</title>
    <!-- Bootstrap CSS & FontAwesome Icons -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-custom { background-color: #28a745; color: #fff; padding: 12px 20px; }
        .card-box {
            background: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            padding: 25px 20px; text-align: center; transition: transform 0.2s ease;
            height: 100%; display: flex; flex-direction: column; justify-content: space-between;
        }
        .card-box:hover { transform: translateY(-4px); }
        .card-icon { font-size: 2.2rem; color: #28a745; margin-bottom: 12px; }
        .card-title-custom { font-size: 1.15rem; font-weight: 700; color: #2c3e50; margin-bottom: 6px; }
        .card-desc { font-size: 0.85rem; color: #6c757d; margin-bottom: 18px; }
        .btn-custom { width: 100%; font-weight: 500; font-size: 0.9rem; }
    </style>
</head>
<body>

    <!-- Header Navbar -->
    <div class="navbar-custom d-flex justify-content-between align-items-center">
        <h4 class="m-0" style="font-size: 1.25rem;">Trainer Dashboard</h4>
        <span>Welcome, <strong>Trainer</strong></span>
    </div>

    <!-- Main Content Area -->
    <div class="container my-4">

    <!-- 1. MAIN CARD GRID VIEW (DEFAULT) -->
    <?php if ($page == ''): ?>
        <h3 class="font-weight-bold mb-4" style="color: #333;">Trainer Control Panel</h3>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card-box">
                    <div>
                        <div class="card-icon"><i class="fas fa-users"></i></div>
                        <div class="card-title-custom">Trainee Members</div>
                        <div class="card-desc">View all assigned members and training details.</div>
                    </div>
                    <a href="trainer-dashboard.php?page=members" class="btn btn-success btn-custom">View Members</a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card-box">
                    <div>
                        <div class="card-icon"><i class="fas fa-calendar-alt"></i></div>
                        <div class="card-title-custom">Apply for Leave</div>
                        <div class="card-desc">Submit a leave application request.</div>
                    </div>
                    <a href="trainer-dashboard.php?page=leave" class="btn btn-success btn-custom">Apply Leave</a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card-box">
                    <div>
                        <div class="card-icon"><i class="fas fa-user-edit"></i></div>
                        <div class="card-title-custom">Edit Profile</div>
                        <div class="card-desc">Update your personal account details and password.</div>
                    </div>
                    <a href="trainer-dashboard.php?page=profile" class="btn btn-success btn-custom">Edit Profile</a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card-box">
                    <div>
                        <div class="card-icon text-danger"><i class="fas fa-sign-out-alt"></i></div>
                        <div class="card-title-custom text-danger">Logout</div>
                        <div class="card-desc">Sign out safely from your trainer account.</div>
                    </div>
                    <a href="logout.php" class="btn btn-danger btn-custom">Logout</a>
                </div>
            </div>
        </div>

    <!-- 2. MEMBER DETAILS PAGE -->
    <?php elseif ($page == 'members'): ?>
        <a href="trainer-dashboard.php" class="btn btn-secondary mb-3">&larr; Back to Dashboard</a>
        <div class="card">
            <div class="card-header bg-success text-white"><h4 class="m-0">Trainee Member Details</h4></div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Member ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Assigned Trainer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($con, "SELECT * FROM doctorapp");
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                    <td>".htmlspecialchars($row['Member_ID'] ?? '-')."</td>
                                    <td>".htmlspecialchars($row['FullName'] ?? '-')."</td>
                                    <td>".htmlspecialchars($row['Email'] ?? '-')."</td>
                                    <td>".htmlspecialchars($row['contact'] ?? '-')."</td>
                                    <td>".htmlspecialchars($row['docapp'] ?? '-')."</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>No training members found in database.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    <!-- 3. APPLY FOR LEAVE PAGE -->
    <?php elseif ($page == 'leave'): ?>
        <a href="trainer-dashboard.php" class="btn btn-secondary mb-3">&larr; Back to Dashboard</a>
        <div class="card">
            <div class="card-header bg-success text-white"><h4 class="m-0">Apply for Leave</h4></div>
            <div class="card-body">
                <form action="func.php" method="POST">
                    <div class="form-group">
                        <label>Trainer ID:</label>
                        <input type="text" name="trainer_id" class="form-control" value="<?php echo htmlspecialchars($trainer_id ?? $_SESSION['trainer_id'] ?? ''); ?>" placeholder="Enter Trainer ID" required>
                    </div>
                    <div class="form-group">
                        <label>Trainer Name:</label>
                        <input type="text" name="trainer_name" class="form-control" value="<?php echo htmlspecialchars($trainer_fullname); ?>">
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Start Date:</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>End Date:</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Reason for Leave:</label>
                        <textarea name="reason" class="form-control" rows="4" placeholder="Explain the reason for leave request..." required></textarea>
                    </div>
                    <input type="hidden" name="role_type" value="Trainer">
                    <button type="submit" name="trainer_leave_submit" class="btn btn-success">Submit Leave Application</button>
                </form>
            </div>
        </div>

    <!-- 4. EDIT PROFILE PAGE -->
    <?php elseif ($page == 'profile'): ?>
        <a href="trainer-dashboard.php" class="btn btn-secondary mb-3">&larr; Back to Dashboard</a>
        <div class="card">
            <div class="card-header bg-success text-white"><h4 class="m-0">Edit Profile</h4></div>
            <div class="card-body">
                <form action="func.php" method="POST">
                    <div class="form-group">
                        <label>Trainer ID:</label>
                        <input type="text" name="Trainer_id" class="form-control" value="<?php echo htmlspecialchars($trainer_id); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Full Name:</label>
                        <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($trainer_fullname); ?>" placeholder="Enter Full Name" required>
                    </div>
                    <div class="form-group">
                        <label>Contact Number (Phone):</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($trainer_phone); ?>" placeholder="Enter Phone Number" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address:</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($trainer_email); ?>" placeholder="Enter Email" required>
                    </div>
                    <div class="form-group">
                        <label>New Password (Optional):</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Enter new password to change">
                    </div>
                    <button type="submit" name="update_trainer_profile" class="btn btn-success">Update Profile</button>
                </form>
            </div>
        </div>

    <?php endif; ?>

    </div>

</body>
</html>