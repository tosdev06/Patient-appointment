<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}
$userid=$_SESSION['id'];

echo $userid;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
    body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.container {
    width: 80%;
    margin: 50px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
}

.memu {
    background-color: #007bff;
    padding: 15px;
    border-radius: 5px;
}

.memu ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    justify-content:space-between;

}

.memu ul li {
    margin: 0 10px;
}

.memu ul li a {
    text-decoration: none;
    color: white;
    font-size: 16px;
    padding: 10px 15px;
    border-radius: 5px;
    transition: background 0.3s;
}

.memu ul li a:hover {
    background: #003f7f;
}

</style>
</head>
<body>
    <div class="container">
        <div class="memu">
            <ul>
                <li><a href="add_doctor.php"> Add Doctor</a></li>
                <li><a href="registry.php"> Registry</a></li>
                <li><a href="manage_doctor.php">Manage Doctor</a></li>
                <li><a href="#">Manage registry</a></li>
                <li><a href="auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</body>
</html>