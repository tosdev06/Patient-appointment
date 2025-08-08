<?php
session_start();
require '../conn/db.php';
if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

$two_days_before = date("Y-m-d", strtotime('+2 days'));

$query = "
    SELECT appointment.email AS email, appointment.date AS date, appointment.time AS time, 
           paitent.surname AS surname, paitent.gender AS gender 
    FROM appointment 
    JOIN paitent ON appointment.paitent_id = paitent.id 
    WHERE DATE(appointment.date) = '$two_days_before'
";


$fetch_date = $conn->query($query);


if (!$fetch_date) {
    die("Query failed: " . $conn->error); 
}

while ($row = $fetch_date->fetch_assoc()) {
    $email = $row['email'];
    $name = $row['surname'] . $row['lastname'];
    $gender = $row['gender'];
    $date = date("Y-m-d", strtotime($row['date']));
    $time = date("H:i", strtotime($row['time']));

    $message = "Hello $name, \n\nThis is a reminder for your appointment on $date at $time.\n\nBest Regards,\n Tosdev";
    echo $message;
    $mail = new PHPMailer(true);
    try {
       
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'tosdev06@gmail.com';
                $mail->Password = 'ktgy ccsi ucpq etbh';
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
                
                $mail->setFrom('tosdev06@gmail.com', 'Tosdev');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Appointment Reminder';
        $mail->Body = $message;

        $mail->send();
        echo "<script>alert('Reminder sent to $email');</script>";
    } catch (Exception $e) {
        echo "<script>alert('Error sending reminder to $email: {$mail->ErrorInfo}');</script>";
    }
}
?>
