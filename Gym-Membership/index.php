
<?php
include "config.php";

$sql = "SELECT * FROM members ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();

$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gym Membership</title>
</head>
<body>

<h1>Gym Membership Management</h1>

<a href="add.php">Add New Member</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Surname</th>
        <th>Age</th>
        <th>Membership Type</th>
        <th>Status</th>
        <th>Registration Date</th>
        <th>Actions</th>
    </tr>

    <?php foreach($members as $member): ?>
    <tr>
        <td><?= $member['id'] ?></td>
        <td><?= htmlspecialchars($member['name']) ?></td>
        <td><?= htmlspecialchars($member['surname']) ?></td>
        <td><?= $member['age'] ?></td>
        <td><?= htmlspecialchars($member['membeship-type']) ?></td>
        <td><?= htmlspecialchars($member['membership-status']) ?></td>
        <td><?= $member['Registration date'] ?></td>

        <td>
            <a href="edit.php?id=<?= $member['id'] ?>">Edit</a>

            <a href="delete.php?id=<?= $member['id'] ?>"
               onclick="return confirm('Are you sure you want to delete this member?')">
               Delete
            </a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
