<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}
require '../conn/db.php';
if(isset($_POST['add_doctor'])){
    $surname=$_POST['surname'];
    $lastname=$_POST['lastname'];
    $midname=$_POST['midname'];
    $specialist =$_POST['specialist'];
    $gender=$_POST['gender'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $password=$_POST['password'];

    // check if email already exist
 $stmt=$conn->prepare("SELECT *FROM doctor WHERE email =?");
 $stmt->bind_param("s", $email);
 $stmt->execute();
 $result=$stmt->get_result();
 if($result->num_rows >0){
    $error="Email already exist";
    exit;
 }
// validaton
if(empty($surname)){
    $error="surname can not be empty";
}elseif(empty($lastname)){
    $error="lastname can not be empty";
}elseif(empty($midname)){
    $error ="middle name can not be  empty";
}elseif(empty($gender)){
    $error ="gender can not be  empty";
}elseif(empty($email)){
    $error ="email can not be  empty";
}elseif(empty($specialist)){
    $error = " specialist can not be empty";
}
elseif(empty($phone)){
    $error="phone number can not be empty";
}elseif(empty($password)){
    $error="password can not be empty";
}
$pass=password_hash($password, PASSWORD_BCRYPT);

//entry into database
echo $gender;
$stmt=$conn->prepare("INSERT INTO doctor(surname, lastname,midname,gender, email,specialist, phone, password) VALUES (?,?,?,?,?,?,?,?)");
$stmt->bind_param("ssssssss", $surname, $lastname,$midname,$gender, $email, $specialist, $phone, $pass);
if($stmt->execute()){
    header('location:manage_doctor.php');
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
    <title>Add Doctor</title>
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
        <div class="header">Add Doctor</div>
        <form action="add_doctor.php" method="post">
            <input type="text" name="surname" placeholder="Surename">
            <input type="text" name="lastname" placeholder="Lastname">
            <input type="text" name="midname" placeholder="middle name">
 Gender<select name="gender">
    <option value="male"> male</option>
    <option value="female">famale</option>
</select>
           <input type="email" name="email" placeholder="Email">
           <input type="text" name="specialist" placeholder="specialist">
           <input type="tel" name="phone" placeholder="phone">
           <input type="password" name="password" placeholder="password">
           <input type="password" name="cpassword" placeholder="comfirm password">
           <input type="submit" value="Add" name="add_doctor">
        </form>
        <?php if(isset($error)){echo $error;}?>
    </div>
</body>
</html>