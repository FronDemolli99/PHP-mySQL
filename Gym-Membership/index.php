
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

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #101714;
            color: white;
            padding: 40px;
        }

        h1 {
            color: #a3ff12;
            margin-bottom: 30px;
        }

        .add-btn {
            display: inline-block;
            background: #a3ff12;
            color: #101714;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .add-btn:hover {
            background: #85d400;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1b2520;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #a3ff12;
            color: #101714;
            padding: 16px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #354139;
        }

        tr:hover {
            background: #26342b;
        }

        .edit {
            color: #a3ff12;
            margin-right: 10px;
            text-decoration: none;
        }

        .delete {
            color: #ff5555;
            text-decoration: none;
        }
    </style>
</head>

<body>

<h1>Gym Membership Management</h1>

<a class="add-btn" href="add.php">+ Add New Member</a>

<table>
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
            <a class="edit" href="edit.php?id=<?= $member['id'] ?>">Edit</a>

            <a class="delete"
               href="delete.php?id=<?= $member['id'] ?>"
               onclick="return confirm('Delete this member?')">
               Delete
            </a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
