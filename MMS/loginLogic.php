<?php
session_start();
include_once('config.php');

if (isset($_POST['submit'])) {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        die("Please fill in all fields.");
    }

    $sql = "SELECT id, name, email, password
            FROM users
            WHERE email = :email";

    $selectUser = $conn->prepare($sql);
    $selectUser->bindParam(':email', $email);
    $selectUser->execute();

    $data = $selectUser->fetch();

    if (!$data) {
        die("The user does not exist.");
    }

    if (password_verify($password, $data['password'])) {

        session_regenerate_id(true);

        $_SESSION['id'] = $data['id'];
        $_SESSION['username'] = $data['email'];
        $_SESSION['email'] = $data['email'];
        $_SESSION['emri'] = $data['name'];

        header("Location: dashboard.php");
        exit;

    } else {
        die("The password is not valid.");
    }
}
?>