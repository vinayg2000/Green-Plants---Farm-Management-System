<?php 
    include 'connect.php';

    $sql = "SELECT farmername FROM land";
$result = $conn->query($sql);
$sql1 = "SELECT land_own FROM land";
$result1 = $conn->query($sql1);
$sql2 = "SELECT district FROM land";
$result2 = $conn->query($sql2);
$sql3 = "SELECT taluk FROM land";
$result3 = $conn->query($sql3); 
$sql4 = "SELECT zip FROM land";
$result4 = $conn->query($sql4);
$sql5 = "SELECT state FROM land";
$result5 = $conn->query($sql5);





?>