<?php
require '../../conn/db.php';


if(isset($_POST['admin_signup'])){
    $fname = $_POST['fname']; 
$firstname = $_POST['firstname'];
$lastname=$_POST['lastname'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$password=$_POST['password'];
$cpassword=$_POST['cpassword'];
echo $firstname;

 // check if email already exist
 $stmt=$conn->prepare("SELECT *FROM admins WHERE email =?");
 $stmt->bind_param("s", $email);
 $stmt->execute();
 $result=$stmt->get_result();
 if($result->num_rows >0){
    $error="Email already exist";
 }
// validaton
if(empty($firstname)){
    $error="first name can not be empty";
}elseif(empty($lastname)){
    $error="last name can not be empty";
}elseif(empty($email)){
    $error ="email can not be  empty";
}elseif(empty($phone)){
    $error="phone number can not be empty";
}elseif(empty($password)){
    $error="password can not be empty";
}elseif(empty($cpassword)){
    $error="comfirm password can not be empty";
}elseif($password != $cpassword){
    $error="Password do not match";

}
$pass=password_hash($password, PASSWORD_BCRYPT);

//entry into database
echo $firstname;
$stmt=$conn->prepare("INSERT INTO admins(firstname, lastname, email, phone, password) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss", $firstname, $lastname, $email, $phone, $pass);
if($stmt->execute()){
    header('location:login.php');
}else{
    $error= "failed";
}
 
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amin Signup</title>
</head>
<body>
    <div class="container">
        <div class="header">Admin Signup</div>
        <form action="signup.php" method="post">
            <input type="text" name="firstname" placeholder="Surename">
            <input type="text" name="lastname" placeholder="Lastname">
           <input type="email" name="email" placeholder="Email">
           <input type="tel" name="phone" placeholder="placeholder">
           <input type="password" name="password" placeholder="password">
           <input type="password" name="cpassword" placeholder="comfirm password">
           <input type="submit" value="Signup" name="admin_signup">
        </form>
        <?php if(isset($error)){echo $error;}?>
    </div>
</body>
</html>