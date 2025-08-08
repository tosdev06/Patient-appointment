<?php 
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}

require '../conn/db.php';

$error = "";
$result = null;

if(isset($_POST['search'])){
    $input = trim($_POST['input']);

    if(empty($input)){
        $error = "Search field cannot be empty.";
    } else {
        $input = "%" . $input . "%"; // Add wildcards for LIKE search
        $stmt = $conn->prepare("SELECT * FROM paitent WHERE paitent_no LIKE ?");
        $stmt->bind_param("s", $input);
        $stmt->execute();
        $result = $stmt->get_result();
    }
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            width: 60%;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .search {
            text-align: center;
            margin-bottom: 20px;
        }
        .search input[type="text"] {
            width: 45%;
            padding: 10px;
            outline:none;
            border: 1px solid #ddd;
            border-radius: 10px 0px 0px 10px;
        }
        .search input[type="submit"] {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 0px 10px 10px 0px;
            cursor: pointer;
        }
        .search input[type="submit"]:hover {
            background-color: #218838;
        }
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
        .btn {
            padding: 8px 12px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .error {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
    <h2> Patient Record</h2>
        <div class="search">
           <form action="Apointment.php" method="post">
               <input type="text" name="input" placeholder="Search by patient number">
               <input type="submit" name="search" value="Search">
           </form>
        </div>

        <div class="result">
            
        <?php if ($result && $result->num_rows > 0) { ?>
            <table>
                <tr>
                    <th>Surname</th>
                    <th>Last Name</th>
                    <th>Middle Name</th>
                    <th>Patient Number</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Gender</th>
                    <th>Action</th>
                </tr>
                <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['surname']); ?></td>
                    <td><?php echo htmlspecialchars($row['lastname']); ?></td>
                    <td><?php echo htmlspecialchars($row['midname']); ?></td>
                    <td><?php echo htmlspecialchars($row['paitent_no']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['gender']); ?></td>
                    <td>
                        <a href="give_appointment.php?id=<?php echo $row['id']; ?>" class="btn">NEXT</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        <?php } elseif (isset($_POST['search'])) { ?>
            <p class="error">No results found.</p>
        <?php } ?>

        <?php if (!empty($error)) { ?>
            <p class="error"><?php echo $error; ?></p>
        <?php } ?>

      <?php  if (isset($_GET['message'])) {
    echo "<p class='success-msg'>" . urldecode($_GET['message']) . "</p>";

   
}
?>

        </div>
    </div>
</body>
</html>
