
<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieZone | Add Movie</title>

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

        .form-container {
            background: #1c1c24;
            padding: 35px;
            border-radius: 12px;
            max-width: 700px;
            margin: 50px auto;
        }

        .form-control {
            background: #292932;
            border: 1px solid #444;
            color: white;
            margin-bottom: 20px;
        }

        .form-control:focus {
            background: #292932;
            color: white;
            border-color: #e50914;
            box-shadow: none;
        }

        .form-control::file-selector-button {
            background: #e50914;
            color: white;
        }

        .form-label {
            color: #ddd;
        }

        .btn-red {
            background: #e50914;
            color: white;
            border: none;
            padding: 12px;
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
                <li class="nav-item"><a class="nav-link" href="bookings.php">Bookings</a></li>
                <li class="nav-item"><a class="nav-link active" href="movies.php">Add Movie</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">

    <div class="form-container">

        <h2 class="mb-2">Add a New Movie</h2>
        <p class="text-secondary mb-4">Add a movie to your MovieZone collection.</p>

        <form action="addMovie.php" method="POST" enctype="multipart/form-data">

            <label class="form-label">Movie Name</label>
            <input type="text" class="form-control" name="movie_name" placeholder="Enter movie name" required>

            <label class="form-label">Movie Description</label>
            <textarea class="form-control" name="movie_desc" rows="4" placeholder="Enter movie description" required></textarea>

            <label class="form-label">Movie Quality</label>
            <select class="form-control" name="movie_quality" required>
                <option value="">Select quality</option>
                <option value="HD">HD</option>
                <option value="Full HD">Full HD</option>
                <option value="4K">4K</option>
            </select>

            <label class="form-label">Movie Rating</label>
            <input type="number" class="form-control" name="movie_rating" min="0" max="10" step="0.1" placeholder="Rating out of 10" required>

            <label class="form-label">Movie Poster</label>
            <input type="file" class="form-control" name="movie_image" accept="image/*" required>

            <button type="submit" name="submit" class="btn btn-red w-100">
                Add Movie
            </button>

            <a href="list_movies.php" class="btn btn-outline-light w-100 mt-3">
                Cancel
            </a>

        </form>

    </div>

</div>

<footer class="text-center text-secondary py-4">
    © <?php echo date('Y'); ?> MovieZone. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
