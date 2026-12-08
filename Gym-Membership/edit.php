
<?php
include "config.php";

$id = $_GET['id'];

$sql = "SELECT * FROM members WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$member = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$member) {
    die("Member not found!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>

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
            margin-bottom: 25px;
        }

        form {
            background: #1b2520;
            padding: 30px;
            border-radius: 12px;
            max-width: 500px;
        }

        label {
            display: block;
            color: #a3ff12;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            background: #101714;
            color: white;
            border: 1px solid #354139;
            border-radius: 6px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #a3ff12;
        }

        button {
            background: #a3ff12;
            color: #101714;
            padding: 13px 22px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #85d400;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #a3ff12;
            text-decoration: none;
        }
    </style>
</head>

<body>

<h1>Edit Member</h1>

<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?= $member['id'] ?>">

    <label>Name</label>
    <input type="text" name="name"
           value="<?= htmlspecialchars($member['name']) ?>" required>

    <label>Surname</label>
    <input type="text" name="surname"
           value="<?= htmlspecialchars($member['surname']) ?>" required>

    <label>Age</label>
    <input type="number" name="age"
           value="<?= $member['age'] ?>" required>

    <label>Membership Type</label>
    <select name="type" required>
        <option value="Monthly" <?= $member['membeship-type'] == 'Monthly' ? 'selected' : '' ?>>Monthly</option>

        <option value="Quarterly" <?= $member['membeship-type'] == 'Quarterly' ? 'selected' : '' ?>>Quarterly</option>

        <option value="Yearly" <?= $member['membeship-type'] == 'Yearly' ? 'selected' : '' ?>>Yearly</option>
    </select>

    <label>Membership Status</label>
    <select name="status" required>
        <option value="Active" <?= $member['membership-status'] == 'Active' ? 'selected' : '' ?>>Active</option>

        <option value="Inactive" <?= $member['membership-status'] == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
    </select>

    <label>Registration Date</label>
    <input type="date" name="date"
           value="<?= $member['Registration date'] ?>" required>

    <button type="submit" name="update">Update Member</button>

</form>

<a href="index.php">← Back to Members</a>

</body>
</html>
