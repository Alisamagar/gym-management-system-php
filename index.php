<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Management System - Login</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            /* Background image with overlay styling */
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), 
                        url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1920') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.92);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 420px;
            height: auto;
            padding-bottom:25px;

        }
        .login-card h3 {
            color: #333;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="text-center mb-4">System Login</h3>
    
    <form action="func.php" method="POST">
        <div class="mb-3">
            <label for="username" class="form-label fw-bold">Username:</label>
            <input type="text" id="username" name="username" class="form-control" placeholder="Enter Username" required autocomplete="off">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-bold">Password:</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter Password" required>
        </div>

        <div class="mb-3">
            <label for="role" class="form-label fw-bold">Login As:</label>
            <select id="role" name="role" class="form-select" required>
                <option value="Admin">Admin</option>
                <option value="Trainer">Trainer</option>
                <option value="Staff">Staff</option>
                <option value="User">User</option>
            </select>
        </div>

        <button type="submit" name="login_submit" class="btn btn-primary w-100 mt-3 fw-bold">Login</button>
    </form>
</div>

</body>
</html>