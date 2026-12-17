
<?php
session_start();
include_once('config.php');

$sql = "SELECT * FROM movies ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$movies = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieZone | Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #101014;
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #08080b;
            padding: 15px;
        }

        .navbar-brand {
            color: #e50914 !important;
            font-size: 25px;
            font-weight: bold;
        }

        .hero {
            background: linear-gradient(to right, rgba(0,0,0,0.95), rgba(0,0,0,0.3)),
                        url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba');
            background-size: cover;
            background-position: center;
            min-height: 350px;
            display: flex;
            align-items: center;
            padding: 50px;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: bold;
        }

        .hero p {
            color: #ccc;
            max-width: 550px;
        }

        .section-title {
            border-left: 5px solid #e50914;
            padding-left: 12px;
            margin-bottom: 25px;
        }

        .movie-card {
            background-color: #1c1c24;
            border-radius: 10px;
            overflow: hidden;
            transition: 0.3s;
            height: 100%;
        }

        .movie-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 8px 20px rgba(229, 9, 20, 0.25);
        }

        .movie-card img {
            width: 100%;
            height: 320px;
            object-fit: cover;
        }

        .movie-info {
            padding: 15px;
        }

        .rating {
            color: #ffc107;
        }

        .btn-red {
            background-color: #e50914;
            color: white;
            border: none;
        }

        .btn-red:hover {
            background-color: #b20710;
            color: white;
        }

        footer {
            background-color: #08080b;
            color: #888;
            padding: 25px;
            text-align: center;
            margin-top: 60px;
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
                    <a class="nav-link active" href="home.php">Home</a>
                </li>

                <li class="nav-item">
                   <a href="dashboard.php" class="nav-link">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="list_movies.php">Movies</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="bookings.php">My Bookings</a>
                </li>

                <?php if (isset($_SESSION['id'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                <?php } else { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <h1>Discover Your Next<br>Favourite Movie</h1>
        <p>
            Explore our movie collection, discover exciting stories
            and book your tickets for your favourite films.
        </p>
        <a href="#movies" class="btn btn-red btn-lg mt-3">Explore Movies</a>
    </div>
</section>

<div class="container mt-5" id="movies">

    <h2 class="section-title">Latest Movies</h2>

    <div class="row g-4">

        <?php if (!empty($movies)) { ?>

            <?php foreach ($movies as $movie) { ?>

                <div class="col-lg-3 col-md-4 col-sm-6">

                    <div class="movie-card">

                        <img
                            src="movie_images/<?php echo htmlspecialchars($movie['movie-image']); ?>"
                            alt="<?php echo htmlspecialchars($movie['movie-name']); ?>"
                        >

                        <div class="movie-info">

                            <h5>
                                <?php echo htmlspecialchars($movie['movie-name']); ?>
                            </h5>

                            <p class="text-secondary mb-2">
                                <?php echo htmlspecialchars($movie['movie-quality']); ?>
                            </p>

                            <p class="rating">
                                ★ <?php echo htmlspecialchars($movie['movie-rating']); ?>/10
                            </p>

                            <a href="details.php?id=<?php echo (int)$movie['id']; ?>"
                               class="btn btn-red w-100">
                                View Details
                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12">
                <p class="text-secondary">No movies available yet.</p>
            </div>

        <?php } ?>

    </div>
</div>

<footer>
    <p class="mb-0">© <?php echo date('Y'); ?> MovieZone. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
