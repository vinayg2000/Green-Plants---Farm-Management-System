<?php 
    include 'connect.php';
    $sql6 = "SELECT year FROM seeding";
    $result6 = $conn->query($sql6);
    $sql7 = "SELECT season FROM seeding";
    $result7 = $conn->query($sql7);
    $sql8 = "SELECT acres FROM seeding";
    $result8 = $conn->query($sql8);
    $sql9 = "SELECT crops FROM seeding";
    $result9 = $conn->query($sql9); 
    $sql10 = "SELECT sprice FROM seeding";
    $result10 = $conn->query($sql10);
    $sql11 = "SELECT fertilizer FROM seeding";
    $result11 = $conn->query($sql11);
    
    $sql12 = "SELECT fprice FROM seeding";
    $result12 = $conn->query($sql12);
    $sql13 = "SELECT pesticide FROM seeding";
    $result13 = $conn->query($sql13);
    $sql14 = "SELECT pestprice FROM seeding";
    $result14 = $conn->query($sql4);
 



?>