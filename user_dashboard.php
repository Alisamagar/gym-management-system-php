<?php
session_start();
include("func.php"); // Database connection ($con)

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$page = $_GET['page'] ?? 'dashboard';

// Helper function to dynamically find values regardless of DB column naming
function get_field($row, array $possible_keys, $default = 'N/A') {
    foreach ($row as $key => $val) {
        foreach ($possible_keys as $p_key) {
            if (strcasecmp($key, $p_key) === 0 && !empty(trim((string)$val))) {
                return $val;
            }
        }
    }
    return $default;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Gym Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #eef2f5; }
        .dashboard-card {
            border: none;
            border-radius: 10px;
            background: #ffffff;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        .card-icon {
            font-size: 2.5rem;
            color: #0d6efd;
        }
    </style>
</head>
<?php
$notify_email = $_SESSION['booking_email'] ?? ($_SESSION['email'] ?? '');
$sess_user = trim($_SESSION['username'] ?? '');

if (empty($notify_email) && $sess_user !== '' && isset($con)) {
    $safe_user = mysqli_real_escape_string($con, $sess_user);
    foreach (['users', 'members', 'user_register', 'register'] as $tbl) {
        try {
            $chk = mysqli_query($con, "SHOW TABLES LIKE '$tbl'");
            if ($chk && mysqli_num_rows($chk) > 0) {
                $cols_res = mysqli_query($con, "SHOW COLUMNS FROM `$tbl`");
                $cols = [];
                while ($cols_res && $c = mysqli_fetch_assoc($cols_res)) {
                    $cols[] = $c['Field'];
                }

                $where_parts = [];
                foreach (['username', 'user_name', 'email', 'Email', 'name', 'Name', 'full_name'] as $col_name) {
                    if (in_array($col_name, $cols, true)) {
                        $where_parts[] = "`$col_name` = '$safe_user'";
                    }
                }

                if (!empty($where_parts)) {
                    $where_sql = implode(' OR ', $where_parts);
                    $u_res = mysqli_query($con, "SELECT * FROM `$tbl` WHERE $where_sql LIMIT 1");
                    if ($u_res && mysqli_num_rows($u_res) > 0) {
                        $u_row = mysqli_fetch_assoc($u_res);
                        foreach (['email', 'Email', 'user_email'] as $email_col) {
                            if (!empty($u_row[$email_col])) {
                                $notify_email = $u_row[$email_col];
                                break;
                            }
                        }
                        if ($notify_email !== '') {
                            break;
                        }
                    }
                }
            }
        } catch (mysqli_sql_exception $e) {
            // Skip table if column structure differs
        }
    }
}

$notif_q = false;
if (isset($con)) {
    try {
        if (!empty($notify_email)) {
            $safe_email = mysqli_real_escape_string($con, $notify_email);
            $notif_q = mysqli_query(
                $con,
                "SELECT `packages`, `booking_date`, `booking_time`, `status`
                 FROM `bookings`
                 WHERE `Email` = '$safe_email' AND `status` IN ('Confirmed', 'Cancelled')
                 ORDER BY `id` DESC"
            );
        } elseif ($sess_user !== '') {
            $safe_user = mysqli_real_escape_string($con, $sess_user);
            $notif_q = mysqli_query(
                $con,
                "SELECT `packages`, `booking_date`, `booking_time`, `status`
                 FROM `bookings`
                 WHERE (`Email` = '$safe_user' OR `Name` = '$safe_user') AND `status` IN ('Confirmed', 'Cancelled')
                 ORDER BY `id` DESC"
            );
        }
    } catch (mysqli_sql_exception $e) {
        $notif_q = false;
    }
}

if ($notif_q && mysqli_num_rows($notif_q) > 0) {
    while ($n = mysqli_fetch_assoc($notif_q)) {
        $st    = htmlspecialchars($n['status']);
        $pkg   = htmlspecialchars($n['packages']);
        $bdate = htmlspecialchars($n['booking_date']);
        $btime = htmlspecialchars($n['booking_time']);
        $color = ($n['status'] === 'Confirmed') ? 'alert-success' : 'alert-danger';

        echo "<div class='alert {$color} m-3'>";
        echo "Your booking for <strong>{$pkg}</strong> on <strong>{$bdate}</strong> at <strong>{$btime}</strong> is <strong>{$st}</strong>.";
        echo "</div>";
    }
}
?>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="user_dashboard.php">User Dashboard</a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</nav>

<div class="container py-2">

<?php if ($page == 'dashboard'): ?>

    <!-- MAIN DASHBOARD CARDS -->
    <h3 class="fw-bold mb-4">User Control Panel</h3>
    <div class="row g-4 text-center">
        <div class="col-md-3">
            <div class="card dashboard-card h-100 p-3 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="card-icon mb-3"><i class="fas fa-user-plus"></i></div>
                        <h5 class="card-title fw-bold">Register</h5>
                        <p class="card-text text-muted small">Update your personal profile and select a gym trainer.</p>
                    </div>
                    <a href="user_dashboard.php?page=register" class="btn btn-primary w-100 mt-3">Go to Registration</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card h-100 p-3 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="card-icon mb-3"><i class="fas fa-dumbbell"></i></div>
                        <h5 class="card-title fw-bold">Trainer Details</h5>
                        <p class="card-text text-muted small">Check full list of available personal trainers.</p>
                    </div>
                    <a href="user_dashboard.php?page=trainers" class="btn btn-primary w-100 mt-3">View Trainers</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card h-100 p-3 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="card-icon mb-3"><i class="fas fa-box-open"></i></div>
                        <h5 class="card-title fw-bold">Package Details</h5>
                        <p class="card-text text-muted small">View available membership plans and pricing.</p>
                    </div>
                    <a href="user_dashboard.php?page=packages" class="btn btn-primary w-100 mt-3">View Packages</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card dashboard-card h-100 p-3 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="card-icon mb-3"><i class="fas fa-box-open"></i></div>
                        <h5 class="card-title fw-bold">Booking</h5>
                        <p class="card-text text-muted small">Book a gym package and view bookings.</p>
                    </div>
                    <a href="user_dashboard.php?page=booking" class="btn btn-primary w-100 mt-3">Book Now</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card h-100 p-3 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="card-icon mb-3 text-danger"><i class="fas fa-sign-out-alt"></i></div>
                        <h5 class="card-title fw-bold text-danger">Logout</h5>
                        <p class="card-text text-muted small">Sign out safely from your user account.</p>
                    </div>
                    <a href="logout.php" class="btn btn-danger w-100 mt-3">Logout</a>
                </div>
            </div>
        </div>
    </div>

<?php elseif ($page == 'register'): ?>

    <!-- REGISTER FORM -->
    <a href="user_dashboard.php" class="btn btn-dark btn-sm mb-3"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Register Details</h5>
        </div>
        <div class="card-body">
            <form action="func.php" method="POST">
    <div class="mb-3">
        <label class="form-label fw-bold">Full Name:</label>
        <input type="text" id="FullName" name="FullName" class="form-control" placeholder="Enter Full Name" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Email:</label> <!-- Changed name="Email" to name="email" -->
        <input type="email" name="email" class="form-control" placeholder="Enter Email" required> 
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Contact Number:</label>
        <input type="text" name="contact" class="form-control" placeholder="Enter Contact Number" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Assign Trainer:</label> <!-- Changed name="trainer" to name="docapp" -->
        <select name="docapp" class="form-select" required> 
            <option value="" disabled selected>Select Trainer</option>
            <?php
                $query = "SELECT * FROM trainer";
                $result = mysqli_query($con, $query);
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $tname = get_field($row, ['Name', 'name', 'trainer_name', 'fname', 'tname']);
                        echo "<option value='".htmlspecialchars($tname)."'>".htmlspecialchars($tname)."</option>";
                    }
                }
            ?>
        </select>
    </div>

    <!-- Added hidden input so $_POST['member_id'] receives a value -->
    <input type="hidden" name="member_id" value="<?php echo rand(100, 999); ?>">

    <button type="submit" name="pat_submit" class="btn btn-primary">Register</button>
</form>
        </div>
    </div>

<?php elseif ($page == 'trainers'): ?>

    <!-- TRAINERS LIST -->
    <a href="user_dashboard.php" class="btn btn-dark btn-sm mb-3"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Trainer Details</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Trainer Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "SELECT * FROM trainer";
                        $result = mysqli_query($con, $query);
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $tname = get_field($row, ['Name', 'name', 'trainer_name', 'fname', 'tname', 'username']);
                                $temail = get_field($row, ['email', 'mail', 'user_email']);
                                $tphone = get_field($row, ['phone', 'contact', 'mobile', 'phone_number', 'number']);
                                
                                echo "<tr>";
                                echo "<td>".htmlspecialchars($tname)."</td>";
                                echo "<td>".htmlspecialchars($temail)."</td>";
                                echo "<td>".htmlspecialchars($tphone)."</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center text-muted'>No trainers registered yet.</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($page == 'packages'): ?>

    <!-- PACKAGES LIST -->
    <a href="user_dashboard.php" class="btn btn-dark btn-sm mb-3"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Package Details</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Package Name</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "SELECT * FROM package";
                        $result = mysqli_query($con, $query);
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $pname = get_field($row, ['package_name', 'pname', 'name', 'Package_Name', 'title'], 'Package');
                                $pduration = get_field($row, ['duration', 'time', 'period'], '1 Month');
                                $pprice = get_field($row, ['price', 'amount', 'cost', 'fee', 'Package_Price'], '0');
                                $pdesc = get_field($row, ['description', 'desc', 'details'], 'Full access');

                                echo "<tr>";
                                echo "<td class='fw-bold'>".htmlspecialchars($pname)."</td>";
                                echo "<td>".htmlspecialchars($pduration)."</td>";
                                echo "<td>$".htmlspecialchars($pprice)."</td>";
                                echo "<td>".htmlspecialchars($pdesc)."</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center text-muted'>No package plans found in database.</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php elseif ($page == 'booking'): ?>
    <?php
    if (isset($_GET['cancel_booking']) && isset($con)) {
        $bid = intval($_GET['cancel_booking']);
        mysqli_query($con, "DELETE FROM `bookings` WHERE `id` = $bid");
        echo "<script>window.location.href='user_dashboard.php?page=booking';</script>";
        exit();
    }

    $pkg_options = [];
    if (isset($con)) {
        $pkg_q = mysqli_query($con, "SELECT * FROM `package`");
        if ($pkg_q) {
            while ($p = mysqli_fetch_assoc($pkg_q)) {
                $pname = function_exists('get_field')
                    ? get_field($p, ['package_name', 'pname', 'name', 'package', 'title', 'Package'])
                    : ($p['package_name'] ?? $p['name'] ?? reset($p));
                if ($pname !== false && $pname !== '' && $pname !== 'N/A') {
                    $pkg_options[] = $pname;
                }
            }
        }
    }
    ?>

    <a href="user_dashboard.php" class="btn btn-dark btn-sm mb-3"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

    <!-- Booking Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">New Booking</h5>
        </div>
        <div class="card-body">
            <form action="func.php" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Name</label>
                        <input type="text" name="name" class="form-control" maxlength="20" placeholder="Enter your name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" maxlength="40" placeholder="Enter your email" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Booking Date</label>
                        <input type="date" name="booking_date" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Booking Time</label>
                        <input type="time" name="booking_time" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Packages</label>
                        <?php if (!empty($pkg_options)): ?>
                            <select name="packages" class="form-select" required>
                                <option value="" disabled selected>Select Package</option>
                                <?php foreach ($pkg_options as $pkg): ?>
                                    <option value="<?php echo htmlspecialchars($pkg); ?>"><?php echo htmlspecialchars($pkg); ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="text" name="packages" class="form-control" maxlength="50" placeholder="Enter package" required>
                        <?php endif; ?>
                    </div>
                </div>
                <button type="submit" name="user_booking_submit" class="btn btn-primary mt-3">Submit Booking</button>
            </form>
        </div>
    </div>

<?php endif; ?>

</div>

</body>
</html>