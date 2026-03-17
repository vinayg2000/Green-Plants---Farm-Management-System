<?php 
    include 'connect.php';

    $sql = "SELECT fname FROM farmer";
$result = $conn->query($sql);
$sql1 = "SELECT gender FROM farmer";
$result1 = $conn->query($sql1);
$sql2 = "SELECT age FROM farmer";
$result2 = $conn->query($sql2);
$sql3 = "SELECT phone FROM farmer";
$result3 = $conn->query($sql3); 
$sql4 = "SELECT street FROM farmer";
$result4 = $conn->query($sql4);
$sql5 = "SELECT city FROM farmer";
$result5 = $conn->query($sql5);
$sql7 = "SELECT pincode FROM farmer";
$result7 = $conn->query($sql7);
$sql6 = "SELECT state FROM farmer";
$result6 = $conn->query($sql6);
$sql8 = "SELECT country FROM farmer";
$result8 = $conn->query($sql8);


?>