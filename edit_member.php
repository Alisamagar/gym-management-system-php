<?php 
include('func.php'); 

$id = isset($_GET['id']) ? mysqli_real_escape_string($con, $_GET['id']) : '';
$row = [];

if ($id != '') {
    $query = "SELECT * FROM doctorapp WHERE Member_ID='$id'"; 
    $result = mysqli_query($con, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Member</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body style="background-color: #f8f9fa;">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Edit Member Details</h4>
            <a href="admin-panel.php" class="btn btn-light btn-sm">Go Back</a>
        </div>
        <div class="card-body">
            <form action="func.php" method="POST">
                
                <!-- Visible & Readonly Member ID -->
                <div class="form-group mb-3">
                    <label class="font-weight-bold">Member ID:</label>
                    <input type="text" name="member_id" class="form-control" value="<?php echo $row['Member_ID'] ?? $id; ?>" readonly style="background-color: #e9ecef;">
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">Full Name:</label>
                    <input type="text" name="FullName" class="form-control" value="<?php echo $row['FullName'] ?? ''; ?>" required>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">Email:</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $row['Email'] ?? ''; ?>" required>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">Contact:</label>
                    <input type="text" name="contact" class="form-control" value="<?php echo $row['contact'] ?? ''; ?>" required>
                </div>

                <button type="submit" name="update_member_submit" class="btn btn-warning btn-block font-weight-bold">Update Member</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>