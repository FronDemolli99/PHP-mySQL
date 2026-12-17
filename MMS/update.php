<?php
include_once('config.php');

if (isset($_POST['submit1'])) {
    $id = (int) $_POST['id'];
    $movie_name = trim($_POST['movie_name']);
    $movie_desc = trim($_POST['movie_desc']);
    $movie_quality = trim($_POST['movie_quality']);
    $movie_rating = (int) $_POST['movie_rating'];

    $sql = "UPDATE movies
            SET movie_name = :movie_name,
                movie_desc = :movie_desc,
                movie_quality = :movie_quality,
                movie_rating = :movie_rating
            WHERE id = :id";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':movie_name', $movie_name);
    $stmt->bindParam(':movie_desc', $movie_desc);
    $stmt->bindParam(':movie_quality', $movie_quality);
    $stmt->bindParam(':movie_rating', $movie_rating);
    $stmt->bindParam(':id', $id);

    $stmt->execute();

    header("Location: list_movies.php");
    exit;
}
?>