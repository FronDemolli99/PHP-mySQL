<?php
include_once('config.php');

if (isset($_POST['submit'])) {
    $id = (int) $_POST['id'];
    $emri = trim($_POST['emri']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    $sql = "UPDATE users
            SET name = :emri,
                username = :username,
                email = :email
            WHERE id = :id";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':emri', $emri);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':id', $id);

    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}
?>