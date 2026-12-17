
<?php
session_start();
include_once('config.php');

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $sql = "SELECT * FROM movies
            WHERE `movie-name` LIKE :search
            OR `movie-desc` LIKE :search
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':search' => '%' . $search . '%'
    ]);
} else {
    $sql = "SELECT * FROM movies ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
}

$movies = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MovieZone | Movies</title>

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

        .section-title {
            border-left: 5px solid #e50914;
            padding-left: 12px;
        }

        .movie-card {
            background: #1c1c24;
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
            transition: 0.3s;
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
            background: #e50914;
            color: white;
            border: none;
        }

        .btn-red:hover {
            background: #b20710;
            color: white;
        }

        .search-box {
            background: #1c1c24;
            border: 1px solid #444;
            color: white;
            padding: 12px;
        }

        .search-box:focus {
            background: #1c1c24;
            color: white;
            border-color: #e50914;
            box-shadow: none;
        }

        .empty-message {
            background: #1c1c24;
            padding: 30px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="home.php">MOVIEZONE</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="home.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="list_movies.php">Movies</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="bookings.php">My Bookings</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="movies.php">Add Movie</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>
            <h2 class="section-title">Explore Movies</h2>
            <p class="text-secondary">Discover your next favourite movie.</p>
        </div>

        <a href="movies.php" class="btn btn-red">
            + Add Movie
        </a>

    </div>

    <!-- Search Form -->

    <form action="list_movies.php" method="GET" class="mb-4">

        <div class="row g-2">

            <div class="col-md-10">

                <input
                    type="text"
                    name="search"
                    class="form-control search-box"
                    placeholder="Search movies by title or description..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >

            </div>

            <div class="col-md-2">

                <button type="submit" class="btn btn-red w-100 h-100">
                    <span>Search</span>
                </button>

            </div>

        </div>

    </form>

    <?php if ($search !== '') { ?>

        <div class="d-flex justify-content-between align-items-center mb-4">

            <p class="text-secondary mb-0">
                Search results for:
                <strong class="text-white">
                    "<?php echo htmlspecialchars($search); ?>"
                </strong>
            </p>

            <a href="list_movies.php" class="btn btn-outline-light btn-sm">
                Clear Search
            </a>

        </div>

    <?php } ?>

    <!-- Movie Results -->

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

                            <div class="d-grid gap-2">

                                <a
                                    href="details.php?id=<?php echo (int)$movie['id']; ?>"
                                    class="btn btn-red">
                                    View Details
                                </a>

                                <div class="d-flex gap-2">

                                    <a
                                        href="edit.php?id=<?php echo (int)$movie['id']; ?>"
                                        class="btn btn-warning btn-sm w-50">
                                        Edit
                                    </a>

                                    <a
                                        href="delete.php?id=<?php echo (int)$movie['id']; ?>"
                                        class="btn btn-danger btn-sm w-50"
                                        onclick="return confirm('Are you sure you want to delete this movie?')">
                                        Delete
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="col-12">

                <div class="empty-message text-center">

                    <h4>No Movies Found</h4>

                    <p class="text-secondary">
                        <?php if ($search !== '') { ?>
                            No movies matched your search. Try another title or keyword.
                        <?php } else { ?>
                            There are currently no movies available.
                        <?php } ?>
                    </p>

                    <?php if ($search !== '') { ?>

                        <a href="list_movies.php" class="btn btn-red">
                            Show All Movies
                        </a>

                    <?php } else { ?>

                        <a href="movies.php" class="btn btn-red">
                            Add Movie
                        </a>

                    <?php } ?>

                </div>

            </div>

        <?php } ?>

    </div>

</div>

<footer class="text-center text-secondary mt-5 py-4">
    © <?php echo date('Y'); ?> MovieZone. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
