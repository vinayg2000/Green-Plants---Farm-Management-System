<?php 
include 'connect.php';


if(isset($_POST['btn-save']))
{
    $uname = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pwd = mysqli_real_escape_string($conn, md5($_POST['password']));
    $con_pwd = mysqli_real_escape_string($conn, md5($_POST['confirm_pass']));
    
    $check_email = mysqli_num_rows(mysqli_query($conn, "SELECT email FROM logs WHERE email='$email'"));

    if($pwd !== $con_pwd){
        echo "<script> alert('Password do not match')</script>";
    }elseif($check_email > 0){
        echo "<script> alert('Email already exist')</script>";
    }else{
        $sql = "INSERT iNTO logs (username, email, pass) VALUES('$uname','$email','$pwd')";
        $result = mysqli_query($conn, $sql);

        if($result){
            $uname = "";
            $email = "";
            $pwd = "";
            $con_pwd = "";
            echo "<script> alert('User Registration Successful')</script>";
            header("Location: ../Login_Signup/login.php");
        }else{
            echo "<script> alert('User Registration Failure')</script>";
        }
    }
}



?>