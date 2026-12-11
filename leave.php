<?php
session_start();
include('func.php');

// Determine view type from URL (defaults to 'staff')
$type = isset($_GET['type']) && $_GET['type'] === 'trainer' ? 'trainer' : 'staff';

// Check if 'trainer_id' column exists in database table
$check_col = mysqli_query($con, "SHOW COLUMNS FROM leave_requests LIKE 'trainer_id'");
$has_trainer_id = ($check_col && mysqli_num_rows($check_col) > 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo ucfirst($type); ?> Leave Requests</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body style="background-color: #f0f4f8;">

<div class="container mt-5">
    <div class="card shadow-sm border-0">
        
        <!-- Header Section -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><?php echo ucfirst($type); ?> Leave Applications</h4>
            <a href="admin-panel.php" class="btn btn-light btn-sm font-weight-bold">&larr; Go Back</a>
        </div>

        <!-- Tab Switches -->
        <div class="card-body bg-light border-bottom py-2">
            <ul class="nav nav-pills">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($type === 'staff') ? 'active' : ''; ?>" href="leave.php?type=staff">Staff Leaves</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($type === 'trainer') ? 'active' : ''; ?>" href="leave.php?type=trainer">Trainer Leaves</a>
                </li>
            </ul>
        </div>

        <!-- Table Content -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>Req ID</th>
                            <th><?php echo ($type === 'trainer') ? 'Trainer ID' : 'Staff ID'; ?></th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Construct query based on active tab and table structure
                        if ($type === 'trainer') {
                            if ($has_trainer_id) {
                                $query = "SELECT * FROM leave_requests WHERE trainer_id IS NOT NULL AND trainer_id != ''";
                            } else {
                                $query = "SELECT * FROM leave_requests WHERE role = 'Trainer'";
                            }
                        } else {
                            if ($has_trainer_id) {
                                $query = "SELECT * FROM leave_requests WHERE staff_id IS NOT NULL AND staff_id != ''";
                            } else {
                                $query = "SELECT * FROM leave_requests WHERE role = 'Staff'";
                            }
                        }

                        $result = mysqli_query($con, $query);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $req_id     = $row['req_id'] ?? $row['id'];
                                $user_id    = ($type === 'trainer') ? ($row['trainer_id'] ?? $row['user_id'] ?? 'N/A') : ($row['staff_id'] ?? $row['user_id'] ?? 'N/A');
                                $start_date = $row['start_date'];
                                $end_date   = $row['end_date'];
                                $reason     = $row['reason'];
                                $status     = $row['status'] ?? 'Pending';
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($req_id); ?></td>
                                    <td><?php echo htmlspecialchars($user_id); ?></td>
                                    <td><?php echo htmlspecialchars($start_date); ?></td>
                                    <td><?php echo htmlspecialchars($end_date); ?></td>
                                    <td><?php echo htmlspecialchars($reason); ?></td>
                                    <td>
                                        <?php if ($status === 'Approved'): ?>
                                            <span class="badge badge-success">Approved</span>
                                        <?php elseif ($status === 'Rejected'): ?>
                                            <span class="badge badge-danger">Rejected</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="func.php?approve_leave=<?php echo $req_id; ?>&type=<?php echo $type; ?>" class="btn btn-sm btn-success">Approve</a>
                                        <a href="func.php?reject_leave=<?php echo $req_id; ?>&type=<?php echo $type; ?>" class="btn btn-sm btn-danger">Reject</a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center py-4 text-muted'>No leave requests found for " . ucfirst($type) . "s.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

</body>
</html>sss