
<?php
session_start();
include_once('config.php');

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['submit'])) {

    $movie_name = trim($_POST['movie_name'] ?? '');
    $movie_desc = trim($_POST['movie_desc'] ?? '');
    $movie_quality = trim($_POST['movie_quality'] ?? '');
    $movie_rating = (int) ($_POST['movie_rating'] ?? 0);

    if (
        empty($movie_name) ||
        empty($movie_desc) ||
        empty($movie_quality)
    ) {
        die("Please fill in all fields.");
    }

    if (
        !isset($_FILES['movie_image']) ||
        $_FILES['movie_image']['error'] !== UPLOAD_ERR_OK
    ) {
        die("Please select a movie image.");
    }

    $uploadDir = 'movie_images/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $imageName = basename($_FILES['movie_image']['name']);
    $imageName = preg_replace('/[^A-Za-z0-9._-]/', '_', $imageName);
    $movie_image = time() . '_' . $imageName;

    if (!move_uploaded_file(
        $_FILES['movie_image']['tmp_name'],
        $uploadDir . $movie_image
    )) {
        die("Image upload failed.");
    }

    $sql = "INSERT INTO movies
            (`movie-name`, `movie-desc`, `movie-quality`, `movie-rating`, `movie-image`)
            VALUES
            (:movie_name, :movie_desc, :movie_quality, :movie_rating, :movie_image)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':movie_name' => $movie_name,
        ':movie_desc' => $movie_desc,
        ':movie_quality' => $movie_quality,
        ':movie_rating' => $movie_rating,
        ':movie_image' => $movie_image
    ]);

    header("Location: list_movies.php");
    exit;
}
?>
