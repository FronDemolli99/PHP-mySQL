<?php
`membeship-type` = ?,
    `membership-status` = ?,
    `Registration date` = ?
    WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $name,
        $surname,
        $age,
        $type,
        $status,
        $date,
        $id
    ]);

    header("Location: index.php");
    exit();
}
?>