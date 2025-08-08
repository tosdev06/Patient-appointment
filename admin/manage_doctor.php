<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}
require '../conn/db.php';


$coll =$conn->query("SELECT *FROM doctor");


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        .container {
            width: 60%;
            margin: 230px auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

    </style>
</head>
<body>
    <div class="container">
        <h2>Doctors Details</h2>
        <?php if($coll && $coll->num_rows >0){ ?>
            
        <table border="1">
            <tr>
                <th> Doctor Name</th>
                <th>Email</th>
                <th>Specialist</th>
                <th>Phone Number</th>
                <th>Gender</th>
                <th>Action</th>
            </tr>
            <tr>
            <?php while($row = $coll->fetch_assoc()):{ ?>
                <td><?php echo $row['surname'];?></td>
                <td><?php echo $row['email'];?></td>
                <td><?php echo $row['specialist'];?></td>
                <td><?php echo $row['phone'];?></td>
                <td><?php echo $row['gender'];?></td>
                <td> next</th>
            </tr>
            <?php } endwhile?>
        </table>
        <?php }?>
    </div>
</body>
</html>