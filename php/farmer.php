<?php 
include 'connect.php';


if(isset($_POST['farm']))
{
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $street = mysqli_real_escape_string($conn, $_POST['street']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $zip = mysqli_real_escape_string($conn, $_POST['zip']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    
    $check_name = mysqli_num_rows(mysqli_query($conn, "SELECT fname FROM farmer WHERE fname='$fname'"));
    if($check_name > 0){
        echo "<script> alert('your data exists')</script>";
    }else{
        $sql = "INSERT iNTO farmer (fname, lname, gender, age, phone, street, city, state, pincode, country)
                 VALUES('$fname','$lname','$gender','$age','$phone','$street','$city','$state', '$zip', '$country')";
        $result = mysqli_query($conn, $sql);


        if($result){
            $fname = "";
            $lname = "";
            $gender = "";
            $age = "";
            $phone = "";
            $street = "";
            $city = "";
            $state = "";
            $zip = "";
            $country = "";
            //echo "<script> alert('your Basic Details Has Been Stored Registration Successful')</script>";
            header('location: ../Main/account.php');
        }
        else{
            echo "<script> alert('User Registration Failure')</script>";
        }
    }
}




?>