<?php
    include 'connect.php';

    if(isset($_GET['deleteid'])){
        $id = $_GET['deleteid'];

        $sql = "DELETE FROM seeding where id = $id";
        $result = mysqli_query($conn,$sql);
        if($result){
            //echo "Deleted";
            header('location: ../Main/update.php');
        }else{
            die(mysqli_error($conn));
        }
    }
?>