<?php
session_start();
require '../conn/db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}

$doctor_id = $_SESSION['id'];
$Aid=$_GET['id'];

$coll = $conn->query("UPDATE appointment SET status = 'ATTENDED TO' WHERE id = '$Aid' AND doctor_id = '$doctor_id'");

if ($coll) {
    header('Location: history.php');
    exit(); 
} else {
    echo "Error: " . $conn->error;
}

?>