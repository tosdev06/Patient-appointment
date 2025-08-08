<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}
$userid=$_SESSION['id'];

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
}

.memu ul li {
    margin: 0 10px;
}

.memu ul li a {
    text-decoration: none;
    color: white;
    font-size: 16px;
    padding: 10px 15px;
    background: #0056b3;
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
        <h2>Doctor Dashboard</h2>
        <div class="memu">
            <ul>
                <li><a href="Apointment.php">Give Apointment</a></li>
                <li><a href="history.php">Appointment History</a></li>
                <li><a href="auth/logout.php">Logout</a></li>
                
            </ul>
        </div>
    </div>
</body>
</html>