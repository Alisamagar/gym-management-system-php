<?php 
include('func.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Package Details</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <!-- Back Button -->
    <a href="admin-panel.php" class="btn btn-secondary mb-3">&larr; Back to Dashboard</a>

    <!-- Main Card Container -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0 font-weight-bold">Package Details</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Package Name</th>
                        <th>Duration</th>
                        <th>Amounnt</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php get_package_details(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>