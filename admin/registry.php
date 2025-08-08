<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: auth/login.php");
    exit();
}
require '../conn/db.php';
if(isset($_POST['registry'])){
    $surname=$_POST['surname'];
    $lastname=$_POST['lastname'];
    $midname=$_POST['midname'];
    $gender=$_POST['gender'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $password=$_POST['password'];

    // check if email already exist
 $stmt=$conn->prepare("SELECT *FROM registry WHERE email =?");
 $stmt->bind_param("s", $email);
 $stmt->execute();
 $result=$stmt->get_result();
 if($result->num_rows >0){
    $error="Email already exist";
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
}elseif(empty($phone)){
    $error="phone number can not be empty";
}elseif(empty($password)){
    $error="password can not be empty";
}
$pass=password_hash($password, PASSWORD_BCRYPT);

//entry into database
echo $gender;
$stmt=$conn->prepare("INSERT INTO registry(surname, lastname,midname,gender, email, phone, password) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param("sssssss", $surname, $lastname,$midname,$gender, $email, $phone, $pass);
if($stmt->execute()){
    header('location:dashboard.php.php');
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

input,select {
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
        <h2>Add registry</h2>
        <form action="registry.php" method="post">
            <input type="text" name="surname" placeholder="Surename">
            <input type="text" name="lastname" placeholder="Lastname">
            <input type="text" name="midname" placeholder="middle name">
 <select name="gender" required>
    <option >Gender</option>
    <option value="male"> male</option>
    <option value="female">famale</option>
</select>
           <input type="email" name="email" placeholder="Email">
           <input type="tel" name="phone" placeholder="phone">
           <input type="password" name="password" placeholder="password">
           <input type="password" name="cpassword" placeholder="comfirm password">
           <input type="submit" value="Add" name="registry">
        </form>
        <?php if(isset($error)){echo $error;}?>
    </div>
</body>
</html>