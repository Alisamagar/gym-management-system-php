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
if (isset($_GET['confirm_booking']) && isset($con)) {
    $bid = intval($_GET['confirm_booking']);
    mysqli_query($con, "UPDATE `bookings` SET `status` = 'Confirmed' WHERE `id` = $bid");
    header("Location: staff-dashboard.php?page=booking_history");
    exit();
}

if (isset($_GET['cancel_booking']) && isset($con)) {
    $bid = intval($_GET['cancel_booking']);
    mysqli_query($con, "UPDATE `bookings` SET `status` = 'Cancelled' WHERE `id` = $bid");
    header("Location: staff-dashboard.php?page=booking_history");
    exit();
}
// Fetch Staff Details safely
$staff_id = "";
$staff_fullname = ucfirst($current_user);
$staff_email = "";
$staff_contact = "";

try {
    $staff_query = mysqli_query($con, "SELECT * FROM staff WHERE email='$current_user' OR name='$current_user'");
    if (!$staff_query) {
        $staff_query = mysqli_query($con, "SELECT * FROM staff");
    }
    
    if ($staff_query && mysqli_num_rows($staff_query) > 0) {
        $s_data = mysqli_fetch_assoc($staff_query);
        $staff_id = $s_data['id'] ?? $s_data['staff_id'] ?? '';
        $staff_fullname = $s_data['name'] ?? $s_data['fullname'] ?? ucfirst($current_user);
        $staff_email = $s_data['email'] ?? '';
        $staff_contact = $s_data['contact'] ?? $s_data['phone'] ?? '';
    }
} catch (Exception $e) {
    $staff_fullname = ucfirst($current_user);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Gym Management System</title>
    <!-- Bootstrap CSS & FontAwesome Icons -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-custom { background-color: #007bff; color: #fff; padding: 12px 20px; }
        .card-box {
            background: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            padding: 25px 20px; text-align: center; transition: transform 0.2s ease;
            height: 100%; display: flex; flex-direction: column; justify-content: space-between;
        }
        .card-box:hover { transform: translateY(-4px); }
        .card-icon { font-size: 2.2rem; color: #007bff; margin-bottom: 12px; }
        .card-title-custom { font-size: 1.15rem; font-weight: 700; color: #2c3e50; margin-bottom: 6px; }
        .card-desc { font-size: 0.85rem; color: #6c757d; margin-bottom: 18px; }
        .btn-custom { width: 100%; font-weight: 500; font-size: 0.9rem; }
    </style>
</head>
<body>

    <!-- Header Navbar -->
    <div class="navbar-custom d-flex justify-content-between align-items-center">
        <h4 class="m-0" style="font-size: 1.25rem;">Staff Dashboard</h4>
        <span>Welcome, <strong>Staff</strong></span>
    </div>

    <!-- Main Content Area -->
    <div class="container my-4">

    <!-- 1. MAIN CARD GRID VIEW (DEFAULT) -->
    <?php if ($page == ''): ?>
        <h3 class="font-weight-bold mb-4" style="color: #333;">Staff Control Panel</h3>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card-box">
                    <div>
                        <div class="card-icon"><i class="fas fa-user-plus"></i></div>
                        <div class="card-title-custom">Register Member</div>
                        <div class="card-desc">Add new gym members to the system database.</div>
                    </div>
                    <a href="staff-dashboard.php?page=register" class="btn btn-primary btn-custom">Go to Registration</a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card-box">
                    <div>
                        <div class="card-icon"><i class="fas fa-id-card"></i></div>
                        <div class="card-title-custom">Member Details</div>
                        <div class="card-desc">View and search registered gym members list.</div>
                    </div>
                    <a href="staff-dashboard.php?page=members" class="btn btn-primary btn-custom">View Members</a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card-box">
                    <div>
                        <div class="card-icon"><i class="fas fa-dumbbell"></i></div>
                        <div class="card-title-custom">Trainer Details</div>
                        <div class="card-desc">Check full list of available gym trainers.</div>
                    </div>
                    <a href="staff-dashboard.php?page=trainers" class="btn btn-primary btn-custom">View Trainers</a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card-box">
                    <div>
                        <div class="card-icon"><i class="fas fa-calendar-alt"></i></div>
                        <div class="card-title-custom">Apply for Leave</div>
                        <div class="card-desc">Submit a leave request application.</div>
                    </div>
                    <a href="staff-dashboard.php?page=leave" class="btn btn-primary btn-custom">Apply Leave</a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card-box">
                    <div>
                        <div class="card-icon"><i class="fas fa-edit"></i></div>
                        <div class="card-title-custom">Edit Profile</div>
                        <div class="card-desc">Update your account details and password.</div>
                    </div>
                    <a href="staff-dashboard.php?page=profile" class="btn btn-primary btn-custom">Edit Profile</a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card-box">
                    <div>
                        <div class="card-icon text-danger"><i class="fas fa-sign-out-alt"></i></div>
                        <div class="card-title-custom text-danger">Logout</div>
                        <div class="card-desc">Sign out safely from your staff account.</div>
                    </div>
                    <a href="logout.php" class="btn btn-danger btn-custom">Logout</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
    <div class="card shadow-sm h-100 text-center">
        <div class="card-body d-flex flex-column justify-content-between">
            <div>
                <h5 class="card-title">Booking History</h5>
                <p class="card-text text-muted">View member bookings and confirm or cancel requests.</p>
            </div>
            <a href="staff-dashboard.php?page=booking_history" class="btn btn-primary mt-3">View Booking History</a>
        </div>
    </div>

        </div>

    <!-- 2. REGISTER MEMBER PAGE (MATCHES ADMIN PANEL FORM) -->
     <?php elseif ($page == 'booking_history'): ?>
    <a href="staff-dashboard.php" class="btn btn-secondary btn-sm mb-3">&larr; Back to Dashboard</a>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Booking History</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>S.N</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>booking_date</th>
                            <th>booking_time</th>
                            <th>packages</th>
                            <th>status</th>
                            <th>action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $b_res = isset($con) ? mysqli_query($con, "SELECT * FROM `bookings` ORDER BY `id` DESC") : false;
                        if ($b_res && mysqli_num_rows($b_res) > 0) {
                            $sn = 1;
                            while ($row = mysqli_fetch_assoc($b_res)) {
                                $id       = intval($row['id'] ?? 0);
                                $bname    = htmlspecialchars($row['Name'] ?? '');
                                $bemail   = htmlspecialchars($row['Email'] ?? '');
                                $bdate    = htmlspecialchars($row['booking_date'] ?? '');
                                $btime    = htmlspecialchars($row['booking_time'] ?? '');
                                $bpackage = htmlspecialchars($row['packages'] ?? '');
                                $bstatus  = htmlspecialchars($row['status'] ?? 'Pending');

                                echo "<tr>";
                                echo "<td>" . $sn++ . "</td>";
                                echo "<td>{$bname}</td>";
                                echo "<td>{$bemail}</td>";
                                echo "<td>{$bdate}</td>";
                                echo "<td>{$btime}</td>";
                                echo "<td>{$bpackage}</td>";
                                echo "<td>{$bstatus}</td>";
                                echo "<td>
                                    <a href='staff-dashboard.php?page=booking_history&confirm_booking={$id}' class='btn btn-success btn-sm'>Confirm</a>
                                    <a href='staff-dashboard.php?page=booking_history&cancel_booking={$id}' class='btn btn-danger btn-sm'>Cancel</a>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center text-muted'>No bookings found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php elseif ($page == 'register'): ?>
        <a href="staff-dashboard.php" class="btn btn-secondary mb-3">&larr; Back to Dashboard</a>
        <div class="card">
            <div class="card-header bg-primary text-white"><h4 class="m-0">Register New Member</h4></div>
            <div class="card-body">
                <form action="func.php" method="POST">
                    <div class="form-group">
                        <label>FullName:</label>
                        <input type="text" name="FullName" class="form-control" placeholder="Enter Full Name" required>
                    </div>
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
                    </div>
                    <div class="form-group">
                        <label>Member ID:</label>
                        <input type="text" name="Member_ID" class="form-control" placeholder="Enter Member ID" required>
                    </div>
                    <div class="form-group">
                        <label>Contact Number:</label>
                        <input type="text" name="contact" class="form-control" placeholder="Enter Contact Number" required>
                    </div>
                    <div class="form-group">
                        <label>Assign Trainer (docapp):</label>
                        <select name="docapp" class="form-control" required>
                            <option value="" disabled selected>Select Trainer</option>
                            <?php
                            $trainers = mysqli_query($con, "SELECT fname, lname FROM trainer");
                            if ($trainers && mysqli_num_rows($trainers) > 0) {
                                while ($t = mysqli_fetch_assoc($trainers)) {
                                    $t_name = trim($t['fname'] . ' ' . $t['lname']);
                                    echo "<option value='".htmlspecialchars($t_name)."'>".htmlspecialchars($t_name)."</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit" name="pat_submit" class="btn btn-primary">Register Member</button>
                </form>
            </div>
        </div>

    <!-- 3. MEMBER DETAILS PAGE -->
    <?php elseif ($page == 'members'): ?>
        <a href="staff-dashboard.php" class="btn btn-secondary mb-3">&larr; Back to Dashboard</a>
        <div class="card">
            <div class="card-header bg-primary text-white"><h4 class="m-0">Member Details</h4></div>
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
                            echo "<tr><td colspan='5' class='text-center'>No member details found in database.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    <!-- 4. TRAINER DETAILS PAGE -->
    <?php elseif ($page == 'trainers'): ?>
        <a href="staff-dashboard.php" class="btn btn-secondary mb-3">&larr; Back to Dashboard</a>
        <div class="card">
            <div class="card-header bg-primary text-white"><h4 class="m-0">Trainer Details</h4></div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Trainer ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($con, "SELECT * FROM trainer");
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $fullname = trim(($row['fname'] ?? '') . ' ' . ($row['lname'] ?? ''));
                                echo "<tr>
                                    <td>".htmlspecialchars($row['Trainer_id'] ?? '-')."</td>
                                    <td>".htmlspecialchars($fullname ?: '-')."</td>
                                    <td>".htmlspecialchars($row['Email'] ?? '-')."</td>
                                    <td>".htmlspecialchars($row['phone'] ?? '-')."</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>No trainers found in database.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    <!-- 5. APPLY FOR LEAVE PAGE -->
    <?php elseif ($page == 'leave'): ?>
        <a href="staff-dashboard.php" class="btn btn-secondary mb-3">&larr; Back to Dashboard</a>
        <div class="card">
            <div class="card-header bg-primary text-white"><h4 class="m-0">Apply for Leave</h4></div>
            <div class="card-body">
                <form action="func.php" method="POST">
                    <div class="form-group">
                        <label>Staff ID:</label>
                        <input type="text" name="staff_id" class="form-control" value="<?php echo htmlspecialchars($staff_id ?? $_SESSION['staff_id'] ?? ''); ?>" placeholder="Enter Staff ID" required>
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
                    <input type="hidden" name="role_type" value="Staff">
                    <button type="submit" name="staff_leave_submit" class="btn btn-primary">Submit Leave Application</button>
                </form>
            </div>
        </div>

    <!-- 6. EDIT PROFILE PAGE -->
    <?php elseif ($page == 'profile'): ?>
        <a href="staff-dashboard.php" class="btn btn-secondary mb-3">&larr; Back to Dashboard</a>
        <div class="card">
            <div class="card-header bg-primary text-white"><h4 class="m-0">Edit Profile</h4></div>
            <div class="card-body">
                <form action="func.php" method="POST">
                    <div class="form-group">
                        <label>Username (Account ID):</label>
                        <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($current_user); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Full Name:</label>
                        <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($staff_fullname); ?>" placeholder="Enter Full Name" required>
                    </div>
                    <div class="form-group">
                        <label>Contact Number:</label>
                        <input type="text" name="contact" class="form-control" value="<?php echo htmlspecialchars($staff_contact); ?>" placeholder="Enter Contact Number" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address:</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($staff_email); ?>" placeholder="Enter Email" required>
                    </div>
                    <div class="form-group">
                        <label>New Password (Optional):</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Enter new password to change">
                    </div>
                    <button type="submit" name="update_staff_profile" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>

    <?php endif; ?>

    </div>

</body>
</html>