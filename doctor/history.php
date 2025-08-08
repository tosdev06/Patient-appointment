<?php
session_start();
require '../conn/db.php';
if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}

$doctor_id = $_SESSION['id'];

$coll =$conn->query("SELECT appointment.email AS email, appointment.date AS date, appointment.time AS time,
 appointment.paitent_no AS paitent_no, paitent.phone AS phone, appointment.status AS status,
           paitent.surname AS surname, paitent.gender AS gender, appointment.id AS id 
    FROM appointment 
    JOIN paitent ON appointment.paitent_id = paitent.id 
    WHERE doctor_id ='$doctor_id'");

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
        .btn{
            display:flex;
            justify-content:space-between;
            gap:5;
        }
        .btn a{
            text-decoration:none;
            cursor: pointer;
            padding:10px;
            
        }
        .not{
            background:green;
        }
        .atten{
            background:red;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Patient Appointment</h2>
        <?php if($coll && $coll->num_rows >0){ ?>
            
        <table border="1">
            <tr>
                <th>Patient Name</th> 
                <th>Patient Number</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Gender</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <tr>
            <?php while($row = $coll->fetch_assoc()):{ ?>
                <td><?php echo $row['surname'];?></td>
                <td><?php echo $row['paitent_no'];?></td>
                <td><?php echo $row['email'];?></td>
                <td><?php echo $row['phone'];?></td>
                <td><?php echo $row['gender'];?></td>
                <td><?php echo $row['date'];?></td>
                <td><?php echo $row['time'];?></td>
                <td><?php echo $row['status'];?></td>
                <td>

                <div class="btn">
                    <a href="attended.php?id=<?php echo $row['id']; ?>" class="atten">&#9989;</a>
                    <a href="notav.php?id=<?php echo $row['id']; ?>" class="not"> &#9940;</a>
                   
                </div>
                </th>
            </tr>
            <?php } endwhile?>
        </table>
        <?php }else{echo 'no record';}?>
    </div>
</body>
</html>