<?php
session_start();
require '../conn/db.php';
if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}

$stmt=$conn->prepare("SELECT *FROM dnvfa");
$stmt->execute();

$result = $stmt->get_result();
while($row = $result->fetch_assoc()){
    echo $row['reason'];
    
    
}



?>