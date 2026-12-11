<!DOCTYPE html>
<?php include("func.php"); ?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer Details</title>
    
    <!-- Bootstrap 4 & FontAwesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background-color: #f0f4f8; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

    <div class="container my-4">
        <!-- Back Button -->
        <a href="admin-panel.php" class="btn btn-light border mb-3"><i class="fa-solid fa-arrow-left mr-1"></i> Go Back</a>

        <!-- Trainer Table Card -->
        <div class="card mb-4 shadow-sm" style="border: none;">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="m-0" style="font-size: 20px;">Trainer Information</h4>
                
                <!-- Fixed Search Form -->
                <form class="form-inline" action="trainer_search.php" method="post">
                    <input class="form-control form-control-sm mr-2" type="search" name="search" placeholder="Search Trainer" aria-label="Search" required>
                    <button class="btn btn-light btn-sm text-primary font-weight-bold" type="submit" name="trainer_search_submit">Search</button>
                </form>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Trainer ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php get_trainer(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <!-- Scripts -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>
</html>