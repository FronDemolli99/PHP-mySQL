
<?php
session_start();
include_once('config.php');

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$usersStmt = $conn->prepare("SELECT id, name, email FROM users ORDER BY id DESC");
$usersStmt->execute();
$users = $usersStmt->fetchAll();

$moviesStmt = $conn->prepare("SELECT * FROM movies ORDER BY id DESC");
$moviesStmt->execute();
$movies = $moviesStmt->fetchAll();

$bookingsStmt = $conn->prepare("SELECT * FROM bookings ORDER BY id DESC");
$bookingsStmt->execute();
$bookings = $bookingsStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieZone | Dashboard</title>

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

        .stat-card {
            background: #1c1c24;
            padding: 25px;
            border-radius: 10px;
            border-left: 5px solid #e50914;
            height: 100%;
        }

        .stat-number {
            color: #e50914;
            font-size: 35px;
            font-weight: bold;
        }

        .section-card {
            background: #1c1c24;
            border-radius: 10px;
            padding: 20px;
        }

        .table {
            color: white;
        }

        .table thead {
            background: #08080b;
        }

        .table td, .table th {
            vertical-align: middle;
        }

        .btn-red {
            background: #e50914;
            color: white;
        }

        .btn-red:hover {
            background: #b20710;
            color: white;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="home.php">MOVIEZONE</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="list_movies.php">Movies</a></li>
                <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="bookings.php">Bookings</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <div class="mb-4">
        <h2>Dashboard</h2>
        <p class="text-secondary">
            Welcome, <?php echo htmlspecialchars($_SESSION['emri'] ?? 'User'); ?>.
            Here's an overview of MovieZone.
        </p>
    </div>

    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="stat-card">
                <p class="text-secondary mb-1">Total Movies</p>
                <div class="stat-number"><?php echo count($movies); ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <p class="text-secondary mb-1">Registered Users</p>
                <div class="stat-number"><?php echo count($users); ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <p class="text-secondary mb-1">Total Bookings</p>
                <div class="stat-number"><?php echo count($bookings); ?></div>
            </div>
        </div>

    </div>

    <div class="section-card mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Latest Movies</h4>
            <a href="list_movies.php" class="btn btn-red">View Movies</a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Movie</th>
                        <th>Quality</th>
                        <th>Rating</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($movies, 0, 5) as $movie) { ?>
                        <tr>
                            <td><?php echo (int)$movie['id']; ?></td>
                            <td><?php echo htmlspecialchars($movie['movie-name']); ?></td>
                            <td><?php echo htmlspecialchars($movie['movie-quality']); ?></td>
                            <td><?php echo htmlspecialchars($movie['movie-rating']); ?>/10</td>
                        </tr>
                    <?php } ?>

                    <?php if (empty($movies)) { ?>
                        <tr><td colspan="4" class="text-center">No movies found.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="section-card">
        <h4 class="mb-3">Registered Users</h4>

        <div class="table-responsive">
            <table class="table table-dark table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($users, 0, 10) as $user) { ?>
                        <tr>
                            <td><?php echo (int)$user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                        </tr>
                    <?php } ?>

                    <?php if (empty($users)) { ?>
                        <tr><td colspan="3" class="text-center">No users found.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<footer class="text-center text-secondary py-4 mt-5">
    © <?php echo date('Y'); ?> MovieZone. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
