<?php
include_once('config.php');

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $sql = "UPDATE bookings SET is_approved = 'true' WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
}

header("Location: bookings.php");
exit;
?>
 


