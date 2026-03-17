<?php
    include 'connect.php';

    if(isset($_GET['deleteid'])){
        $id2 = $_GET['deleteid'];

        $sql = "DELETE FROM farmer where user_id = $id2";
        $result = mysqli_query($conn,$sql);
        if($result){
            //echo "Deleted";
            header('location: ../Main/update.php');
        }else{
            die(mysqli_error($conn));
        }
    }
?>