<?php 
include 'connect.php';

session_start();

if(isset($_SESSION["user_id"])){
    header("Location: ../Main/main.php");
}

if(isset($_POST['log-btn']))
{
    $uname = mysqli_real_escape_string($conn, $_POST['username']);
    $pwd = mysqli_real_escape_string($conn, md5($_POST['password']));
    
    $check_email = mysqli_query($conn, "SELECT user_id FROM logs WHERE username='$uname' AND pass ='$pwd'");
}

if(mysqli_num_rows($check_email) > 0){
    $row = mysqli_fetch_assoc($check_email);
    $_SESSION["user_id"] = $row['user_id'];
    header("Locaction: ../Main/main.php");
}else{
    echo "<script> alert('Login Detail is incorrect')</script>";
}



?>