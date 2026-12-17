
<?php
session_start();
include_once('config.php');

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['id'];

$sql = "SELECT bookings.*, movies.`movie-name` AS movie_name,
        movies.`movie-image` AS movie_image
        FROM bookings
        INNER JOIN movies ON bookings.`movie-id` = movies.id
        WHERE bookings.`usser-id` = :user_id
        ORDER BY bookings.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([':user_id' => $user_id]);
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieZone | My Bookings</title>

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

        .booking-card {
            background: #1c1c24;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .booking-poster {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 8px;
        }

        .status {
            color: #ffc107;
            font-weight: bold;
        }

        .approved {
            color: #28a745;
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
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="list_movies.php">Movies</a></li>
                <li class="nav-item"><a class="nav-link active" href="bookings.php">My Bookings</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <h2 class="mb-4">My Bookings</h2>

    <?php if (!empty($bookings)) { ?>

        <?php foreach ($bookings as $booking) { ?>

            <div class="booking-card">
                <div class="row align-items-center g-3">

                    <div class="col-md-3">
                        <img
                            class="booking-poster"
                            src="movie_images/<?php echo htmlspecialchars($booking['movie_image']); ?>"
                            alt="Movie poster"
                        >
                    </div>

                    <div class="col-md-6">
                        <h4><?php echo htmlspecialchars($booking['movie_name']); ?></h4>

                        <p class="text-secondary mb-1">
                            Tickets: <?php echo htmlspecialchars($booking['number-of-tickets']); ?>
                        </p>

                        <p class="text-secondary mb-1">
                            Date: <?php echo htmlspecialchars($booking['date']); ?>
                        </p>

                        <p class="text-secondary mb-1">
                            Time: <?php echo htmlspecialchars($booking['time']); ?>
                        </p>

                        <p class="mb-0">
                            Status:
                            <?php if (in_array($booking['is-aproved'], [1, '1', 'true'], true)) { ?>
                                <span class="approved">Approved</span>
                            <?php } else { ?>
                                <span class="status">Pending</span>
                            <?php } ?>
                        </p>
                    </div>

                    <div class="col-md-3 text-md-end">
                        <span class="text-secondary">
                            Booking #<?php echo (int)$booking['id']; ?>
                        </span>
                    </div>

                </div>
            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="booking-card text-center">
            <h4>No Bookings Yet</h4>
            <p class="text-secondary">You haven't booked any movies yet.</p>
            <a href="list_movies.php" class="btn btn-red">Explore Movies</a>
        </div>

    <?php } ?>

</div>

<footer class="text-center text-secondary py-4 mt-5">
    © <?php echo date('Y'); ?> MovieZone. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
