<?php
session_start();
require '../../conn/db.php';


if(isset($_POST['doctor_login'])){
$email=$_POST['email'];
$password=$_POST['password'];

// validaton
if(empty($email)){
    $error ="email can not be  empty";
}elseif(empty($password)){
    $error="password can not be empty";
}
// check if email already exist
$stmt=$conn->prepare("SELECT *FROM doctor WHERE email =?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result=$stmt->get_result();
if($result->num_rows >0){
  $row=$result->fetch_assoc();
  if(password_verify($password, $row['password'])){
    $_SESSION['id']=$row['id'];
    echo $id;
    header('location:../dashboard.php');
  }else{
    $error="password and email do not match";
  }
}else{
    $error="password and email do not match";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Login</title>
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

.error {
    color: red;
    margin-top: 10px;
}
</style>
</head>
<body>
    <div class="container">
        <h2>Doctor Login</h2>
        <form action="login.php" method="post">
           <input type="email" name="email" placeholder="Email">
           <input type="password" name="password" placeholder="password">
           <input type="submit" value="Login" name="doctor_login" class="butto">
        </form>
        <div class="error">
        <?php if(isset($error)){echo $error;}?>
        </div>
    </div>
</body>
</html>