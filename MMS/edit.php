<?php
session_start();
include_once('config.php');

if (!isset($_SESSION['id']) || $_SESSION['is_admin'] !== 'true') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: list_movies.php");
    exit;
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM movies WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

$user_data = $stmt->fetch();

if (!$user_data) {
    header("Location: list_movies.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Movie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Edit Movie</h2>

    <form action="update.php" method="POST">
        <div class="mb-3">
            <label class="form-label">ID</label>
            <input type="text" name="id" class="form-control"
                   value="<?php echo htmlspecialchars($user_data['id']); ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Movie Name</label>
            <input type="text" name="movie_name" class="form-control"
                   value="<?php echo htmlspecialchars($user_data['movie_name']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Movie Description</label>
            <textarea name="movie_desc" class="form-control" required><?php echo htmlspecialchars($user_data['movie_desc']); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Movie Quality</label>
            <input type="text" name="movie_quality" class="form-control"
                   value="<?php echo htmlspecialchars($user_data['movie_quality']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Movie Rating</label>
            <input type="number" name="movie_rating" class="form-control"
                   value="<?php echo htmlspecialchars($user_data['movie_rating']); ?>" required>
        </div>

        <button type="submit" name="submit1" class="btn btn-primary">Update</button>
        <a href="list_movies.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>