<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}

require '../conn/db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'tcpdf/tcpdf.php';


$slipDir = __DIR__ . "/slips/";
if (!is_dir($slipDir)) {
    mkdir($slipDir, 0777, true);
}

// Function to generate unique paitent ID
function generatePaitentID($conn) {
    $year = date('y');
    $query = $conn->query("SELECT paitent_no FROM paitent WHERE paitent_no LIKE '$year%' ORDER BY paitent_no DESC LIMIT 1");
    $last = $query->fetch_assoc();
    $lastId = $last['paitent_no'] ?? null;

    if ($lastId) {
        $number = (int)substr($lastId, 2) + 1;
    } else {
        $number = 1;
    }
    return $year . str_pad($number, 4, '0', STR_PAD_LEFT);
}

if (isset($_POST['add_paitent'])) {
    $surname = trim($_POST['surname']);
    $lastname = trim($_POST['lastname']);
    $midname = trim($_POST['midname']);
    $gender = trim($_POST['gender']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $paitent_no = generatePaitentID($conn);

    // Validation
    if (empty($surname)) {
        $error = "Surname cannot be empty";
    } elseif (empty($lastname)) {
        $error = "Last name cannot be empty";
    } elseif (empty($midname)) {
        $error = "Middle name cannot be empty";
    } elseif (empty($gender)) {
        $error = "Gender cannot be empty";
    } elseif (empty($email)) {
        $error = "Email cannot be empty";
    } elseif (empty($phone)) {
        $error = "Phone number cannot be empty";
    } else {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO paitent (surname, lastname, midname, gender, paitent_no, email, phone) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $surname, $lastname, $midname, $gender, $paitent_no, $email, $phone);
        
        if ($stmt->execute()) {
            // Generate PDF slip
            $pdf = new TCPDF();
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor('Tosdev');
            $pdf->SetTitle('Paitent Slip');
            
            $pdf->SetMargins(10, 10, 10);
            $pdf->AddPage();

            $html = "
                 <style>
                    h2 { text-align: center; font-size: 20px; padding: 20px; text-align:center;}
                    .info-box { border: 1px solid #000; padding: 10px; margin-bottom: 10px;  align-item:center;}
                    .page {background:#b4b3b3;}
                    p { font-size: 14px; }
                </style>
               <div class='page'>
                <h1> TOSDEV</h1><hr>
                <h2>Paitent Registration Slip</h2>
                <div class='info-box'>
                    <p><strong>Paitent Number:</strong> $paitent_no</p>
                    <p><strong>Name:</strong> $surname $midname $lastname</p>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Phone:</strong> $phone</p>
                    <p><strong>Gender:</strong> $gender</p>
                </div>
               </div>
            ";

            $pdf->writeHTML($html, true, false, true, false, '');

            $pdf_file = $slipDir . "paitent_$paitent_no.pdf";
            $pdf->Output($pdf_file, 'F');
             
            // Send Email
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
                $mail->Subject = 'Paitent Registration Slip';
                $mail->Body = "Dear $surname, <br><br>Attached is your paitent registration slip.<br><br>Best Regards,<br>Clinic Name";
                $mail->addAttachment($pdf_file);
                $mail->send();
                
                
                header("Location: download.php?file=" . urlencode($pdf_file));
                exit();
                
                exit();
                
            } catch (Exception $e) {
                echo "<script>alert('Error sending email: " . $mail->ErrorInfo . "');</script>";
            }
        } else {
            $error = "Failed to add paitent.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Paitent</title>
    <style>
      .container {
    width: 350px;
    margin: 200px auto;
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

.error {
    color: red;
    margin-top: 10px;
}
        input[type="submit"] {
            background: #28a745;
            color: white;
            cursor: pointer;
        }
        select{
            width: 90%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add Paitent</h2>
        <form action="add_paitent.php" method="post">
            <input type="text" name="surname" placeholder="Surname" >
            <input type="text" name="lastname" placeholder="Lastname">
            <input type="text" name="midname" placeholder="Middle Name">
            <select name="gender">
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
            <input type="email" name="email" placeholder="Email">
            <input type="tel" name="phone" placeholder="Phone">
            <input type="submit" value="Add Paitent" name="add_paitent">
        </form>
        <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
        <?php  if (isset($_GET['message'])) {
    echo "<p class='success-msg'>" . urldecode($_GET['message']) . "</p>";

    if (isset($_GET['download']) && $_GET['download'] === 'success') {
        echo "<p class='success-msg'>Slip downloaded successfully!</p>";
    }

    
} ?>
    </div>
</body>
</html>
