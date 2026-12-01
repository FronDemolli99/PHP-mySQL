<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=>, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    
    include_once("config.php");
    $getUsers = $conn->prepare("SELECT + FORM users");
    
    $getUsers->execute();

    $users = $getUsers->fechALL();
    ?>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Name</th>
                <th>Surname</th>
                <th>Email</th>
                <th>Update</th>
            </tr>
        </thead>
    </table>

    <?php
    foreach($users as $user){

    
    ?>
    <tr>
        <td></td>
    </tr>
</body>
</html>