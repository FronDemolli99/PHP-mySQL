
<?php
session_start();

if (isset($_SESSION['id'])) {
    header("Location: home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieZone | Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #101014;
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #08080b;
            padding: 15px;
        }

        .navbar-brand {
            color: #e50914 !important;
            font-size: 25px;
            font-weight: bold;
        }

        .login-container {
            background: #1c1c24;
            max-width: 450px;
            margin: 90px auto;
            padding: 35px;
            border-radius: 12px;
        }

        .form-control {
            background: #292932;
            color: white;
            border: 1px solid #444;
            padding: 12px;
            margin-bottom: 20px;
        }

        .form-control:focus {
            background: #292932;
            color: white;
            border-color: #e50914;
            box-shadow: none;
        }

        .btn-red {
            background: #e50914;
            color: white;
            padding: 12px;
            border: none;
        }

        .btn-red:hover {
            background: #b20710;
            color: white;
        }

        a {
            color: #e50914;
            text-decoration: none;
        }

        a:hover {
            color: #ff424b;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">MOVIEZONE</a>
        <a href="index.php" class="text-light">Home</a>
    </div>
</nav>

<div class="container">

    <div class="login-container">

        <h2 class="text-center mb-2">Welcome Back</h2>
        <p class="text-center text-secondary mb-4">Login to your MovieZone account.</p>

        <form action="loginLogic.php" method="POST">

            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control"
                   placeholder="Enter your email" required>

            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control"
                   placeholder="Enter your password" required>

            <button type="submit" name="submit" class="btn btn-red w-100">
                Login
            </button>

        </form>

        <p class="text-center mt-4 mb-0">
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </div>

</div>

</body>
</html>
