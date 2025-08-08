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

$paitent_id = $_GET['id'];
$doctor_id = $_SESSION['id'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $paitent_id = $_POST['id'];

    $getDoctor =$conn->query("SELECT *FROM doctor WHERE id = $doctor_id");
    $getn= $getDoctor ->fetch_assoc();
    $doctor_name = $getn['surname'] . $getn['lastname'];

    if (empty($date)) {
        $message = "Date is required";
    } elseif (empty($time)) {
        $message = "Time is required";
    } else {
       
        $getPaitentNo = $conn->query("SELECT * FROM paitent WHERE id = '$paitent_id'");
        if ($getPaitentNo->num_rows > 0) {
            $row = $getPaitentNo->fetch_assoc();
            $paitent_no = $row['paitent_no'];
            $email = $row['email'];
            $phone = $row['phone'];
            $surname = $row['surname'];
            $lastname = $row['lastname'];

            
            $stmt = $conn->prepare("INSERT INTO appointment (`paitent_id`, `paitent_no`, `doctor_id`, `email`, `phone`, `date`, `time`) VALUES (?,?,?,?,?,?,?)");
            $stmt->bind_param("sssssss", $paitent_id, $paitent_no, $doctor_id, $email, $phone, $date, $time);

            if ($stmt->execute()) {

                
                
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
                    $mail->addAddress($email, "$surname $lastname");
                    $mail->Subject = "Appointment Confirmation";
                    $mail->isHTML(true);
                    $mail->Body = "
                        <h3>Dear $surname $lastname,</h3>
                        <p>Your appointment has been successfully booked.</p>
                        <p><strong>Appointment Date:</strong> $date</p>
                        <p><strong>Time:</strong> $time</p>
                        <p><strong>Doctor Assigned:</strong> $doctor_name</p>
                        <p>Location: Tosdev hospital</p>
                        <br>
                        <p>Thank you for choosing us!</p>
                    ";

                    $mail->send();
                    $message = "Appointment booked successfully. Email sent!";
                } catch (Exception $e) {
                    $message = "Appointment booked, but email not sent. Error: " . $mail->ErrorInfo;
                }

                header("Location: Apointment.php?message=" . urlencode($message));
                
                exit();
            } else {
                $message = "Failed to book appointment.";
            }
        } else {
            $message = "Patient not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            width: 350px;
            margin: 230px auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 3px;
        }

        .button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }

        .button:hover {
            background: #0056b3;
        }



        .error-msg {
            color: red;
            font-size: 14px;
            text-align: center;
        }
        .success-msg {
            color: green;
            font-size: 14px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Book Appointment</h2>
        <form action="give_appointment.php?id=<?php echo $paitent_id; ?>" method="post">
            <input type="hidden" name="id" value="<?php echo $paitent_id; ?>">
            
            <div class="mb-3">
                <label for="date" class="form-label">Select Date</label>
                <input type="date" name="date"required>
            </div>

            <div class="mb-3">
                <label for="time" class="form-label">Select Time</label>
                <input type="time" name="time"required>
            </div>

            <button type="submit" class="btn btn-book">Book Appointment</button>

            <?php 
                if (!empty($message)) {
                    $class = strpos($message, "success") !== false ? "success-msg" : "error-msg";
                    echo "<p class='$class'>$message</p>";
                }
            ?>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
