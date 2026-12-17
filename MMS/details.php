
<?php
session_start();
include_once('config.php');

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: list_movies.php");
    exit;
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM movies WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);

$movie = $stmt->fetch();

if (!$movie) {
    header("Location: list_movies.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieZone | <?php echo htmlspecialchars($movie['movie-name']); ?></title>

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

        .movie-container {
            background: #1c1c24;
            border-radius: 12px;
            padding: 30px;
            margin-top: 50px;
        }

        .movie-poster {
            width: 100%;
            max-height: 550px;
            object-fit: cover;
            border-radius: 10px;
        }

        .movie-title {
            font-size: 38px;
            font-weight: bold;
        }

        .rating {
            color: #ffc107;
            font-size: 20px;
        }

        .quality {
            display: inline-block;
            background: #e50914;
            padding: 7px 14px;
            border-radius: 5px;
            font-weight: bold;
        }

        .description {
            color: #c5c5c5;
            font-size: 17px;
            line-height: 1.8;
        }

        .btn-red {
            background: #e50914;
            color: white;
            border: none;
            padding: 12px 25px;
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
                <li class="nav-item">
                    <a class="nav-link" href="home.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="list_movies.php">Movies</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bookings.php">My Bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">

    <div class="movie-container">
        <div class="row g-4 align-items-center">

            <div class="col-lg-5">
                <img
                    src="movie_images/<?php echo htmlspecialchars($movie['movie-image']); ?>"
                    alt="<?php echo htmlspecialchars($movie['movie-name']); ?>"
                    class="movie-poster"
                >
            </div>

            <div class="col-lg-7">

                <h1 class="movie-title">
                    <?php echo htmlspecialchars($movie['movie-name']); ?>
                </h1>

                <p class="rating">
                    ★ <?php echo htmlspecialchars($movie['movie-rating']); ?>/10
                </p>

                <p>
                    <span class="quality">
                        <?php echo htmlspecialchars($movie['movie-quality']); ?>
                    </span>
                </p>

                <h4 class="mt-4">About this movie</h4>

                <p class="description">
                    <?php echo nl2br(htmlspecialchars($movie['movie-desc'])); ?>
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">

                    <a href="book.php?id=<?php echo (int)$movie['id']; ?>"
                       class="btn btn-red">
                        Book Tickets
                    </a>

                    <a href="list_movies.php"
                       class="btn btn-outline-light">
                        Back to Movies
                    </a>

                </div>

            </div>
        </div>
    </div>

</div>

<footer class="text-center text-secondary py-4 mt-5">
    © <?php echo date('Y'); ?> MovieZone. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
