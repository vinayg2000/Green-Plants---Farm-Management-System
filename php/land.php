<?php 
include 'connect.php';


if(isset($_POST['land']))
{
    $farmername = mysqli_real_escape_string($conn, $_POST['farmername']);
    $lands = mysqli_real_escape_string($conn, $_POST['land']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $taluk = mysqli_real_escape_string($conn, $_POST['taluk']);
    $zip = mysqli_real_escape_string($conn, $_POST['zip']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    
    $check_name = mysqli_num_rows(mysqli_query($conn, "SELECT farmername FROM land WHERE farmername='$farmername'"));
    if($check_name > 0){
        echo "<script> alert('your data exists')</script>";
    }else{
        $sql = "INSERT INTO land (farmername, land_own, district, taluk, zip, state)
         VALUES('$farmername', '$lands' , '$district', '$taluk', '$zip', '$state')";
       
       $result = mysqli_query($conn, $sql);
       



        if($result){
            $farmername = "";
            $lands = "";
            $district = "";
            $taluk = "";
            $zip = "";
            $state = "";
            //echo "<script> alert('Land Details Has Been Stored Successfully')</script>";
            header('location: ../Main/seasonal.php');
        }else{
            echo "<script> alert('Land Details filling Failure')</script>";
        }
    }

}


?>