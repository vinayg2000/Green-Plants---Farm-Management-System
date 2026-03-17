<?php 
include 'connect.php';


if(isset($_POST['plant']))
{
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $season = mysqli_real_escape_string($conn, $_POST['select']);
    $acres = mysqli_real_escape_string($conn, $_POST['acres']);
    $plant = mysqli_real_escape_string($conn, $_POST['plant']);
    $crop = mysqli_real_escape_string($conn, $_POST['crop']);
    $fertilizer = mysqli_real_escape_string($conn, $_POST['fertilizer']);
    $fprice = mysqli_real_escape_string($conn, $_POST['fertlizer-price']);
    $pest = mysqli_real_escape_string($conn, $_POST['pest']);
    $pestprice = mysqli_real_escape_string($conn, $_POST['pest-price']);
    

        $sql = "INSERT INTO seeding (year, season, acres, crops, sprice, fertilizer, fprice, pesticide, pestprice)
                 VALUES('$year','$season','$acres','$plant','$crop','$fertilizer','$fprice','$pest', '$pestprice')";
        $result = mysqli_query($conn, $sql);


        if($result){
            $year = "";
            $season = "";
            $acres = "";
            $plant = "";
            $crop = "";
            $fertilizer = ""; 
            $fprice = "";
            $pest = "";
            $pestprice = "";
            //echo "<script> alert('This Season Plantation Details Has Been Stored Registration Successful')</script>";
            header('location: ../Main/seasonal.php');
        }else{
            echo "<script> alert('Details filling Failure')</script>";
        }
    }





?>