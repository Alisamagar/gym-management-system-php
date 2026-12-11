<?php
$con = mysqli_connect("localhost", "root", "", "gym_db");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['trainer_leave_submit']) ||isset($_POST['staff_leave_submit']) ||isset($_POST['submit_leave'])) {
    $role_type  = $_POST['role_type'] ?? (isset($_POST['staff_leave_submit']) ? 'Staff' : 'Trainer');
    $raw_id     = $_POST['staff_id'] ?? $_POST['trainer_id'] ?? $_SESSION['staff_id'] ?? $_SESSION['trainer_id'] ?? '';
    $user_id    = mysqli_real_escape_string($con, trim((string)$raw_id));
    $start_date = mysqli_real_escape_string($con, $_POST['start_date'] ?? '');
    $end_date   = mysqli_real_escape_string($con, $_POST['end_date'] ?? '');
    $reason     = mysqli_real_escape_string($con, trim((string)($_POST['reason'] ?? '')));
    $status     = 'Pending';

    if ($user_id === '' || $start_date === '' || $end_date === '' || $reason === '') {
        echo "<script>alert('Please fill in all required leave fields.'); window.history.back();</script>";
        exit();
    }

    if (strtotime($end_date) < strtotime($start_date)) {
        echo "<script>alert('End Date cannot be earlier than Start Date!'); window.history.back();</script>";
        exit();
    }

    if ($role_type === 'Staff') {
        $staff_val   = "'$user_id'";
        $trainer_val = "NULL";
        $redirect    = "staff-dashboard.php?page=leave";
    } else {
        $staff_val   = "NULL";
        $trainer_val = "'$user_id'";
        $redirect    = "trainer-dashboard.php?page=leave";
    }

    $query = "INSERT INTO leave_requests (staff_id, trainer_id, start_date, end_date, reason, status)
              VALUES ($staff_val, $trainer_val, '$start_date', '$end_date', '$reason', '$status')";

    if (mysqli_query($con, $query)) {
        echo "<script>alert('Leave Request Submitted Successfully!'); window.location.href='$redirect';</script>";
        exit();
    } else {
        $err = addslashes(mysqli_error($con));
        echo "<script>alert('Error Submitting Request: $err'); window.history.back();</script>";
        exit();
    }
}

if (isset($_GET['approve_leave']) || isset($_GET['reject_leave'])) {
    $is_approve = isset($_GET['approve_leave']);
    $raw_id     = $is_approve ? $_GET['approve_leave'] : $_GET['reject_leave'];
    $leave_id   = (int)$raw_id;
    $new_status = $is_approve ? 'Approved' : 'Rejected';
    $type       = $_GET['type'] ?? 'staff';
    $redirect   = "leave.php?type=" . urlencode($type);

    if ($leave_id <= 0) {
        echo "<script>alert('Invalid leave request ID.'); window.location.href='$redirect';</script>";
        exit();
    }

    $new_status_esc = mysqli_real_escape_string($con, $new_status);
    $query = "UPDATE leave_requests SET status = '$new_status_esc' WHERE id = $leave_id";

    if (mysqli_query($con, $query)) {
        echo "<script>alert('Leave Request $new_status!'); window.location.href='$redirect';</script>";
        exit();
    } else {
        $err = addslashes(mysqli_error($con));
        echo "<script>alert('Error updating status: $err'); window.location.href='$redirect';</script>";
        exit();
    }
}

if (isset($_POST['login_submit'])) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $role     = $_POST['role'] ?? '';

    $query = "SELECT * FROM logintb WHERE username='$username' AND password='$password'";
    $result = mysqli_query($con, $query);
if ($result && mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    $db_user = $row['username'] ?? $username;
    $user_lower = strtolower(trim($db_user));

    // 1. 'admin' can ONLY log in when 'Admin' is selected
    if ($user_lower === 'admin' && $role !== 'Admin') {
        echo "<script>alert('Admin account can only log in as Admin!'); window.location.href='index.php';</script>";
        exit();
    }

    // 2. Prevent non-admin accounts from logging in as 'Admin'
    if ($role === 'Admin' && $user_lower !== 'admin') {
        echo "<script>alert('Only the admin account can log in as Admin!'); window.location.href='index.php';</script>";
        exit();
    }

    // 3. Match role prefix/name for staff, trainer, and user accounts if applicable
    if ($role === 'Staff' && strpos($user_lower, 'staff') === false) {
        echo "<script>alert('This account is not authorized for Staff login!'); window.location.href='index.php';</script>";
        exit();
    }
    if ($role === 'Trainer' && strpos($user_lower, 'trainer') === false) {
        echo "<script>alert('This account is not authorized for Trainer login!'); window.location.href='index.php';</script>";
        exit();
    }
    if ($role === 'User' && strpos($user_lower, 'user') === false) {
        echo "<script>alert('This account is not authorized for User login!'); window.location.href='index.php';</script>";
        exit();
    }

    $_SESSION['username'] = $db_user;
    $_SESSION['role']     = $role;

    if ($role == 'Admin') {
        header("Location: admin-panel.php");
    } elseif ($role == 'Staff') {
        header("Location: staff-dashboard.php");
    } elseif ($role == 'Trainer') {
        header("Location: trainer-dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit();
} else {
    echo "<script>alert('Invalid Username or Password!'); window.location.href='index.php';</script>";
    exit();
}
}
if(isset($_POST['pat_submit']))
{
    $FullName = $_POST['FullName'];
    $email = $_POST['email'];
    $Member_ID = $_POST['member_id'] ?? '';
if ($Member_ID === '') {
    $res = mysqli_query($con, "SELECT COALESCE(MAX(CAST(Member_ID AS UNSIGNED)), 0) + 1 AS next_id FROM doctorapp");
    $row = mysqli_fetch_assoc($res);
    $Member_ID = $row['next_id'];
}
    $contact = $_POST['contact'];
    $docapp = $_POST['docapp'];

    $query = "INSERT INTO doctorapp(FullName, email, contact, docapp, Member_ID) 
              VALUES('$FullName', '$email', '$contact', '$docapp', '$Member_ID')";
    $result = mysqli_query($con, $query);

    if($result)
    {
        echo "<script>alert('Member added successfully.')</script>";
        echo "<script>window.open('admin-panel.php', '_self')</script>";
    }
}
    if(isset($_POST['tra_submit']))
    {
        $Trainer_id=$_POST['Trainer_id'];
        $fname=$_POST['fname'];
        $lname=$_POST['lname'];
        $phone=$_POST['contact'];
        $email=$_POST['email'];
        $query="insert into Trainer(Trainer_id, fname, lname, phone, Email)values('$Trainer_id','$fname','$lname','$phone','$email')";
         $result=mysqli_query($con,$query);
        if($result)
        {
          echo "<script>alert('Trainer added.')</script>";
            echo "<script>window.open('admin-panel.php','_self')</script>";
        }
    }
        if(isset($_POST['pay_submit']))
        {
            $Payment_id=$_POST['Payment_id'];
            $Amount=$_POST['Amount'];
            $customer_id=$_POST['customer_id'];
            $payment_type=$_POST['payment_type'];
            $customer_name=$_POST['customer_name'];
            $query="insert into Payment(Payment_id,Amount,customer_id,payment_type,customer_name)values('$Payment_id','$Amount','$customer_id','$payment_type','$customer_name')";
             $result=mysqli_query($con,$query);
            if($result)
            {
              echo "<script>alert('Payment sucessfull.')</script>";
                echo "<script>window.open('admin-panel.php','_self')</script>";
            }
            } 
        if (isset($_POST['add_package_submit'])) {
    $package_name = mysqli_real_escape_string($con, $_POST['package_name']);
    $duration     = mysqli_real_escape_string($con, $_POST['duration']);
    $amount       = mysqli_real_escape_string($con, $_POST['amount']);
    $description  = mysqli_real_escape_string($con, $_POST['description']);

    $query = "INSERT INTO package (Package_name, duration, amount, description) 
              VALUES ('$package_name', '$duration', '$amount', '$description')";
    $result = mysqli_query($con, $query);

    if ($result) {
        echo "<script>alert('Package added successfully!'); window.location.href='package.php';</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
if (isset($_POST['update_member_submit'])) {
    $id       = mysqli_real_escape_string($con, $_POST['member_id']);
    $FullName = mysqli_real_escape_string($con, $_POST['FullName']);
    $email    = mysqli_real_escape_string($con, $_POST['email']);
    $contact  = mysqli_real_escape_string($con, $_POST['contact']);

    $query = "UPDATE doctorapp SET FullName='$FullName', Email='$email', contact='$contact' WHERE Member_ID='$id'";
    $result = mysqli_query($con, $query);

    if ($result) {
        echo "<script>alert('Member details updated successfully!'); window.location.href='admin-panel.php';</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}

if (isset($_POST['user_booking_submit'])) {
    $name         = mysqli_real_escape_string($con, $_POST['name'] ?? '');
    $email        = mysqli_real_escape_string($con, $_POST['email'] ?? '');
    $packages     = mysqli_real_escape_string($con, $_POST['booking_type'] ?? $_POST['packages'] ?? '');
    $booking_date = mysqli_real_escape_string($con, $_POST['booking_date'] ?? '');
    $booking_time = mysqli_real_escape_string($con, $_POST['booking_time'] ?? date('H:i:s'));
    $status       = 'Pending';
    $_SESSION['booking_email'] = $_POST['email'] ?? '';
    $_SESSION['booking_name']  = $_POST['name'] ?? '';

    $query = "INSERT INTO `bookings` (`Name`, `Email`, `packages`, `booking_date`, `booking_time`, `status`)
              VALUES ('$name', '$email', '$packages', '$booking_date', '$booking_time', '$status')";

    if (mysqli_query($con, $query)) {
        echo "<script>alert('Booking submitted successfully!'); window.location.href='user_dashboard.php?page=booking';</script>";
    } else {
        $err = addslashes(mysqli_error($con));
        echo "<script>alert('Error saving booking: $err'); window.location.href='user_dashboard.php?page=booking';</script>";
    }
    exit();
}

if (isset($_POST['add_staff_submit'])) {
    $fname   = mysqli_real_escape_string($con, $_POST['fname']);
    $lname   = mysqli_real_escape_string($con, $_POST['lname']);
    $email   = mysqli_real_escape_string($con, $_POST['email']);
    $contact = mysqli_real_escape_string($con, $_POST['contact']);
    $role    = mysqli_real_escape_string($con, $_POST['role']);

    // Query inserting staff info along with role
    $query = "INSERT INTO staff (fname, lname, email, contact, role) VALUES ('$fname', '$lname', '$email', '$contact', '$role')";
    $result = mysqli_query($con, $query);

    if ($result) {
        echo "<script>alert('Staff added successfully!'); window.location.href='staff_details.php';</script>";
    } else {
        echo "Error adding staff: " . mysqli_error($con);
    }
}
if (isset($_POST['user_register_btn'])) {
    $fullname = mysqli_real_escape_string($con, $_POST['fullname']);
    $email    = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    // Check if email already exists
    $check_user = "SELECT * FROM logintb WHERE email='$email'";
    $check_res = mysqli_query($con, $check_user);

    if (mysqli_num_rows($check_res) > 0) {
        echo "<script>alert('Email already registered! Please use another.'); window.location.href='user_register.php';</script>";
    } else {
        // Insert user into logintb table
        $query = "INSERT INTO logintb (fullname, email, password) VALUES ('$fullname', '$email', '$password')";
        $result = mysqli_query($con, $query);

        if ($result) {
            // Redirect to System Login page (index.php) upon success
            echo "<script>
                    alert('Registration successful! Redirecting to System Login...');
                    window.location.href = 'index.php';
                  </script>";
        } else {
            echo "<script>alert('Error registering user: " . mysqli_error($con) . "'); window.location.href='user_register.php';</script>";
        }
    }
}
function get_patient_details(){
    global $con;
    $query="select * from doctorapp";
    $result=mysqli_query($con,$query);
    while ($row=mysqli_fetch_array($result)){
        $FullName=$row['FullName'];
        $Email=$row['Email'];
        $contact=$row['contact'];
        $Member_ID=$row['Member_ID'];
        echo "<tr>
            <td>$FullName</td>
            <td>$Email</td>
            <td>$contact</td>
            <td>$Member_ID</td>
            <td><a href='edit_member.php?id=$Member_ID' class='btn btn-warning btn-sm font-weight-bold'>Edit</a></td>
        </tr>";
    }
}
function get_package_details(){
    global $con;
    $query = "SELECT * FROM package";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $name        = $row['Package_name'] ?? $row['package_name'] ?? 'N/A';
            $duration    = $row['duration'] ?? 'N/A';
            $amount      = $row['amount'] ?? $row['Amount'] ?? $row['price'] ?? 'N/A';
            $description = (!empty($row['description']) && $row['description'] !== 'N/A') ? $row['description'] : 'Full access';

            echo "<tr>
                    <td class='font-weight-bold'>$name</td>
                    <td>$duration</td>
                    <td>Rs. $amount</td>
                    <td>$description</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4' class='text-center py-3'>No packages found.</td></tr>";
    }
}
function get_trainer(){
    global $con;
    $query="select * from Trainer";
    $result=mysqli_query($con,$query);
    while($row=mysqli_fetch_array($result)){
        $Trainer_id=$row ['Trainer_id'];
        $fname=$row['fname'];
        $lname=$row['lname'];
        $phone=$row['phone'];
        $email=$row['Email'];
        echo"<tr>
        <td>$Trainer_id</td>
        <td>$fname</td>
        <td>$lname</td>
            <td>$phone</td>
            <td>$email</td>
            
        </tr>";

    }
}
function get_payment(){
    global $con;
    $query="select * from Payment";
    $result=mysqli_query($con,$query);
    while($row=mysqli_fetch_array($result)){
        $Payment_id=$row ['Payment_id'];
        $Amount=$row['Amount'];
        $payment_type=$row['payment_type'];
        $customer_id=$row['customer_id'];
        /*$customer_name=$row['customer_name'];*/
        
        echo"<tr>
        <td>$Payment_id</td>
        <td>$Amount</td>
        <td>$payment_type</td>
        <td>$customer_id</td>
        
            </tr>";

    }
}


?>



