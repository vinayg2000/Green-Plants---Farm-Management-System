<?php 

    session_start();
    if(!isset($_SESSION["user_id"])){
        header("Location: ../index.php");
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Data</title>
    <link rel="stylesheet" href="./account.css">
    <link href="https://fonts.googleapis.com/css2?family=Yeon+Sung&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="menu-container">
            <a href="../index.php" class="green" id="green"><img src="../Assets/green-tea.png" alt="tea-png" class="logo" width="40px" height="40px">Green Plants</a>
            <ul> 
                <li><a href="./main.php" id="underline">Home</a></li>
                <li><a href="./plantation.php" id="underline">Seeding</a></li>
                <li><a href="./seasonal.php" id="underline">Seasonal</a></li>
                <li><a href="./account.php" id="underline">Profile</a></li>
                <li><a href="./update.php" id="underline">Update</a></li>
                <li><button class="Register" onclick="window.location.href = '../php/logout.php'">Log out</button></li>
            </ul>
        </div>
    </div>
        <?php 
            include '../php/profile.php';
        ?>
    <div class="title">
        your profile <img src="../Assets/florist.png" alt="" width="80px" height="80px" style="margin-top: 1%;">
    </div>
    <div class="boxes">
        <div class="detail-box">
            <div class="user-detail">
                <div class="name">    
                <p>            
                    <?php if ($result->num_rows > 0) {
                          // output data of each row
                        while($row = $result->fetch_assoc()) {
                            echo "name: " . $row["fname"];
                        }
                    }else {
                        echo 'Fill your details first under new farmer';
                    } ?>
                </p>         
                </div>    
                <div class="gender">
                    <p>                    
                        <?php if ($result1->num_rows > 0) {
                          // output data of each row
                        while($row1 = $result1->fetch_assoc()) {
                            echo "Gender: " . $row1["gender"];
                        }
                    } ?></span>
                </div>
                <div class="age">
                    <p>                    
                        <?php if ($result2->num_rows > 0) {
                          // output data of each row
                        while($row2 = $result2->fetch_assoc()) {
                            echo "Age: " . $row2["age"];
                            }
                        } ?></p>
                </div>
                <div class="phone">
                    <p>                        
                        <?php if ($result3->num_rows > 0) {
                          // output data of each row
                        while($row3 = $result3->fetch_assoc()) {
                            echo "Phone: " . $row3["phone"];
                            }
                        } ?></p></p>
                </div>
                <div class="street">
                    <p>                        
                        <?php if ($result4->num_rows > 0) {
                          // output data of each row
                        while($row4 = $result4->fetch_assoc()) {
                            echo "Street: " . $row4["street"];
                            }
                        } ?></p></p>
                </div>
                <div class="city">
                    <p>
                    <?php if ($result5->num_rows > 0) {
                          // output data of each row
                        while($row5 = $result5->fetch_assoc()) {
                            echo "City: " . $row5["city"];
                            }
                        } ?></p>
                    </p>
                </div>
                <div class="pincode">
                    <p>
                    <?php if ($result7->num_rows > 0) {
                          // output data of each row
                        while($row7 = $result7->fetch_assoc()) {
                            echo "Pincode: " . $row7["pincode"];
                            }
                        } ?></p>
                    </p>
                </div>
                <div class="state">
                    <p>
                    <?php if ($result6->num_rows > 0) {
                          // output data of each row
                        while($row6 = $result6->fetch_assoc()) {
                            echo "State: " . $row6["state"];
                            }
                        } ?></p>
                    </p>
                    </p>
                </div>
                <div class="country">
                    <p>
                    <?php if ($result8->num_rows > 0) {
                          // output data of each row
                        while($row8 = $result8->fetch_assoc()) {
                            echo "Country:  " . $row8["country"];
                            }
                        } ?></p>
                    </p>   
                    </p>
                </div>
            </div>
        </div>       
    </div>
</body>
</html>