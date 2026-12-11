<?php
session_start();
include('func.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Details - Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body style="background-color: #f0f4f8;">

<div class="container mt-5">
    <div class="card shadow-sm border-0">
        
        <!-- Header Bar with "Go Back" Button -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h4 class="m-0 font-weight-bold">Registered Staff Details</h4>
            <a href="admin-panel.php" class="btn btn-light btn-sm font-weight-bold">&larr; Go Back</a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    
                    <!-- Table Headers with First Name, Last Name, and Role -->
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Staff ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM staff";
                        $result = mysqli_query($con, $query);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $sid   = $row['sid'] ?? $row['staff_id'] ?? $row['id'] ?? 'N/A';
                                
                                // Fetch First Name and Last Name
                                $fname = $row['fname'] ?? 'N/A';
                                $lname = $row['lname'] ?? 'N/A';

                                // Fallback if full name was stored under 'name' or 'username'
                                if (($fname === 'N/A' || empty($fname)) && !empty($row['name'])) {
                                    $parts = explode(' ', trim($row['name']), 2);
                                    $fname = $parts[0] ?? 'N/A';
                                    $lname = $parts[1] ?? 'N/A';
                                }

                                $email   = $row['email'] ?? 'N/A';
                                $contact = $row['contact'] ?? $row['phone'] ?? 'N/A';
                                $role    = $row['role'] ?? 'N/A';

                                echo "<tr>
                                        <td>" . htmlspecialchars($sid) . "</td>
                                        <td>" . htmlspecialchars($fname) . "</td>
                                        <td>" . htmlspecialchars($lname) . "</td>
                                        <td>" . htmlspecialchars($email) . "</td>
                                        <td>" . htmlspecialchars($contact) . "</td>
                                        <td>" . htmlspecialchars($role) . "</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center py-4 text-muted'>No staff members found in database.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

</body>
</html>