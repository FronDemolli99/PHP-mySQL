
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
</head>
<body>

<h1>Edit Member</h1>

<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?= $member['id'] ?>">

    <label>Name:</label>
    <input type="text" name="name"
           value="<?= htmlspecialchars($member['name']) ?>" required>
    <br><br>

    <label>Surname:</label>
    <input type="text" name="surname"
           value="<?= htmlspecialchars($member['surname']) ?>" required>
    <br><br>

    <label>Age:</label>
    <input type="number" name="age"
           value="<?= $member['age'] ?>" required>
    <br><br>

    <label>Membership Type:</label>
    <select name="type">
        <option value="Monthly" <?= $member['membeship-type'] == 'Monthly' ? 'selected' : '' ?>>Monthly</option>
        <option value="Quarterly" <?= $member['membeship-type'] == 'Quarterly' ? 'selected' : '' ?>>Quarterly</option>
        <option value="Yearly" <?= $member['membeship-type'] == 'Yearly' ? 'selected' : '' ?>>Yearly</option>
    </select>
    <br><br>

    <label>Status:</label>
    <select name="status">
        <option value="Active" <?= $member['membership-status'] == 'Active' ? 'selected' : '' ?>>Active</option>
        <option value="Inactive" <?= $member['membership-status'] == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
    </select>
    <br><br>

    <label>Registration Date:</label>
    <input type="date" name="date"
           value="<?= $member['Registration date'] ?>" required>
    <br><br>

    <button type="submit" name="update">Update Member</button>

</form>

<br>

<a href="index.php">Back to Members</a>

</body>
</html>
