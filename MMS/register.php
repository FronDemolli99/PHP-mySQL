
<?php
session_start();
include_once('config.php');

if (isset($_SESSION['id'])) {
    header("Location: home.php");
    exit;
}

$error = '';

if (isset($_POST['submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '' || $confirm_password === '') {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $check->execute([':email' => $email]);

        if ($check->fetch()) {
            $error = "This email is already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name, email, password)
                    VALUES (:name, :email, :password)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashed_password
            ]);

            header("Location: login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieZone | Register</title>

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

        .register-container {
            background: #1c1c24;
            max-width: 480px;
            margin: 60px auto;
            padding: 35px;
            border-radius: 12px;
        }

        .form-control {
            background: #292932;
            color: white;
            border: 1px solid #444;
            padding: 12px;
            margin-bottom: 18px;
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

    <div class="register-container">

        <h2 class="text-center mb-2">Create Account</h2>
        <p class="text-center text-secondary mb-4">Join MovieZone today.</p>

        <?php if ($error !== '') { ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control"
                   placeholder="Enter your name" required>

            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control"
                   placeholder="Enter your email" required>

            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control"
                   placeholder="Create a password" required>

            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control"
                   placeholder="Confirm your password" required>

            <button type="submit" name="submit" class="btn btn-red w-100">
                Create Account
            </button>

        </form>

        <p class="text-center mt-4 mb-0">
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </div>

</div>

</body>
</html>
