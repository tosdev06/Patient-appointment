<?php
session_start();
require '../conn/db.php';
if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}

$doctor_id= $_SESSION['id'];

//echo $Aid;

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $reason = $_POST['reason'];
    $Aids = $_POST['Aids'];
    echo $reason;
    echo $Aids;

    $stmt=$conn->prepare("SELECT *FROM Apointment WHERE status = ?");
    $stmt->bind_param("s", $Aids);
    $stmt->execute();
    


    $stmt = $conn->prepare("INSERT INTO dnvfa (doctor_id, Apointment_id, reason) VALUES (?,?,?)");
    $stmt->bind_param("sss", $doctor_id, $Aids, $reason);
    if($stmt->execute()){
        header("location:history.php");
    }else{
        echo " not sucessfull";
    }
   // $Aid = $_POST['Aid'];
   // echo $Aid;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Not available</title>
</head>
<body>
    <div class="container">
        <form action="notav.php" method="post">
            <input type="hidden" name="Aids" value ="<?php echo $_GET['id']; ?>">
            <input type="text" name="reason" placeholder="reason for not available">
            <input type="submit" value ="send">
        </form>
    </div>
</body>
</html>