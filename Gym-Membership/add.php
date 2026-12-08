
<?php
include "config.php";

if(isset($_POST['submit'])) {

    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $age = $_POST['age'];
    $type = $_POST['type'];
    $status = $_POST['status'];
    $date = $_POST['date'];

    $sql = "INSERT INTO members 
    (`name`, `surname`, `age`, `membeship-type`, `membership-status`, `Registration date`)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $surname, $age, $type, $status, $date]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Member</title>
</head>
<body>

<h1>Add New Member</h1>

<form method="POST">

    <label>Name:</label>
    <input type="text" name="name" required>
    <br><br>

    <label>Surname:</label>
    <input type="text" name="surname" required>
    <br><br>

    <label>Age:</label>
    <input type="number" name="age" required>
    <br><br>

    <label>Membership Type:</label>
    <select name="type" required>
        <option value="Monthly">Monthly</option>
        <option value="Quarterly">Quarterly</option>
        <option value="Yearly">Yearly</option>
    </select>
    <br><br>

    <label>Membership Status:</label>
    <select name="status" required>
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select>
    <br><br>

    <label>Registration Date:</label>
    <input type="date" name="date" required>
    <br><br>

    <button type="submit" name="submit">Add Member</button>

</form>

<br>

<a href="index.php">Back to Members</a>

</body>
</html>
