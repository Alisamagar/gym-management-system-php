<?php
session_start();
include('func.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register New Members</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body style="background-color: #f0f4f8;">

<div class="container mt-5" style="max-width: 650px;">
    <div class="card shadow-sm border-0">
        
        <!-- Header Bar with Go Back Button -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 font-weight-bold">Register New Members</h5>
            <a href="admin-panel.php" class="btn btn-light btn-sm font-weight-bold">&larr; Go Back</a>
        </div>

        <div class="card-body p-4">
            <form action="func.php" method="POST">
                
                <!-- FullName -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">FullName:</label>
                    <input type="text" id="FullName" name="FullName" class="form-control" placeholder="Enter Full Name" required>
                </div>

                <!-- Email -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Email:</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter Email Address" required>
                </div>

                <!-- Member ID -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Member ID:</label>
                    <input type="text" id="member_id" name="member_id" class="form-control" placeholder="Enter Member ID" required>
                </div>

                <!-- Contact -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Contact:</label>
                    <input type="text" id="contact" name="contact" class="form-control" placeholder="Enter Phone Number" required>
                </div>

                <!-- Trainer Dropdown -->
                <div class="form-group mb-4">
                    <label class="font-weight-bold">Trainer:</label>
                    <select id="docapp" name="docapp" class="form-control" required>
                        <option value="" disabled selected>Select Trainer</option>
                        <?php
                            $query = "SELECT fname, lname FROM trainer";
                            $result = mysqli_query($con, $query);

                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $trainer_fullname = trim($row['fname'] . ' ' . $row['lname']);
                                    echo "<option value='" . htmlspecialchars($trainer_fullname) . "'>" . htmlspecialchars($trainer_fullname) . "</option>";
                                }
                            } else {
                                echo "<option value='General Trainer'>General Trainer</option>";
                            }
                        ?>
                    </select>
                </div>

                <!-- Submit Button -->
                <div class="form-group mt-4">
                    <button type="submit" name="pat_submit" class="btn btn-primary btn-block font-weight-bold py-2">
                        Register Member
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

</body>
</html>