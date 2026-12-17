<?php
session_start();
include_once('config.php');

if (!isset($_SESSION['id']) || $_SESSION['is_admin'] !== 'true') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int) $_GET['id'];

$sql = "SELECT id, name AS emri, username, email FROM users WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

$user_data = $stmt->fetch();

if (!$user_data) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Edit User</h2>

    <form action="updateUsers.php" method="POST">
        <div class="mb-3">
            <label class="form-label">ID</label>
            <input type="text" name="id" class="form-control"
                   value="<?php echo htmlspecialchars($user_data['id']); ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="emri" class="form-control"
                   value="<?php echo htmlspecialchars($user_data['emri']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control"
                   value="<?php echo htmlspecialchars($user_data['username']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Update</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>