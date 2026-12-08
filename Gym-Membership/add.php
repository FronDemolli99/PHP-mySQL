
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

<h1>Add New Member</h1>

<form method="POST">

    <label>Name</label>
    <input type="text" name="name" required>

    <label>Surname</label>
    <input type="text" name="surname" required>

    <label>Age</label>
    <input type="number" name="age" required>

    <label>Membership Type</label>
    <select name="type" required>
        <option value="Monthly">Monthly</option>
        <option value="Quarterly">Quarterly</option>
        <option value="Yearly">Yearly</option>
    </select>

    <label>Membership Status</label>
    <select name="status" required>
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select>

    <label>Registration Date</label>
    <input type="date" name="date" required>

    <button type="submit" name="submit">Add Member</button>

</form>

<a href="index.php">Back to Members</a>

</body>
</html>
