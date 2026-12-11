<?php
$gym_name = 'Joy Fitness';
$safe_gym_name = htmlspecialchars($gym_name);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $safe_gym_name; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fb;
            color: #1e293b;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .navbar-custom {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .hero-card {
            background: linear-gradient(135deg, #ffffff 0%, #eff6ff 100%);
            border: 1px solid #dbeafe;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        }
        .info-tile {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }
        footer {
            color: #64748b;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 text-primary" href="home.php">🏋️ <?php echo $safe_gym_name; ?></a>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-primary px-4 fw-semibold">System Login</a>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="hero-card p-4 p-md-5 mb-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill mb-3">
                        Welcome to <?php echo $safe_gym_name; ?>
                    </span>
                    <h1 class="display-5 fw-bold text-dark mb-3">Stay Strong, Stay Active at <?php echo $safe_gym_name; ?>.</h1>
                    <p class="lead text-secondary mb-4">
                        Manage your gym sessions, memberships, and daily workouts easily in one clean place.
                    </p>
                    <a href="index.php" class="btn btn-primary btn-lg px-4 fw-semibold">Login to Dashboard</a>
                </div>
                <div class="col-lg-4">
                    <div class="info-tile p-4 text-center">
                        <div class="fs-1 mb-2">💪</div>
                        <h5 class="fw-bold text-dark mb-1"><?php echo $safe_gym_name; ?></h5>
                        <p class="text-secondary small mb-0">Daily training, session bookings &amp; member support</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="info-tile p-4 h-100">
                    <h5 class="fw-bold text-dark mb-2">Training &amp; Bookings</h5>
                    <p class="text-secondary mb-0">
                        Book your workout time, check your booking status, and stay on track with your fitness routine.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-tile p-4 h-100">
                    <h5 class="fw-bold text-dark mb-2">Member &amp; Staff Access</h5>
                    <p class="text-secondary mb-0">
                        Sign in through the System Login page to open your dashboard and manage your schedule.
                    </p>
                </div>
            </div>
        </div>
    </main>

    <footer class="py-4 text-center small">
        <div class="container">
            &copy; <?php echo date('Y'); ?> <?php echo $safe_gym_name; ?>. All rights reserved.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>