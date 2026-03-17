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
    <title>Seasonal Data</title>
    <link rel="stylesheet" href="./seasonal.css">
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
        include '../php/basicdetail.php';
    ?>
            <?php  
            include '../php/seasonal.php';
        ?>
    <div class="title">
        hey farmer! here is your seasonal plantation details <img src="../Assets/analysis.png" alt="" width="80px" height="80px" style="margin-top: 1%;">
    </div>
    <div class="boxes">
        <div class="detail-box">
            <div class="user-detail">
                <p class="Basic">Land Details</p>    
                <div class="name">            
                    <p>
                    <?php if ($result->num_rows > 0) {
                          // output data of each row
                        while($row = $result->fetch_assoc()) {
                            echo "name: " . $row["farmername"];
                        }
                    }else {
                        echo 'Fill your details first under existing farmer';
                    } ?>
                    </p>
                </div>    
                <div class="season">
                    <p>
                    <?php if ($result1->num_rows > 0) {
                          // output data of each row
                        while($row1 = $result1->fetch_assoc()) {
                            echo "Acres: " . $row1["land_own"];
                        }
                    }?>
                    </p>
                </div>
                <div class="year">
                    <p>
                    <?php if ($result2->num_rows > 0) {
                          // output data of each row
                        while($row2 = $result2->fetch_assoc()) {
                            echo "District: " . $row2["district"];
                        }
                    }?>
                    </p>
                </div>
                <div class="acres">
                    <p>
                    <?php if ($result3->num_rows > 0) {
                          // output data of each row
                        while($row3 = $result3->fetch_assoc()) {
                            echo "Taluk: " . $row3["taluk"];
                        }
                    }?>
                    </p>
                </div>
                <div class="crop">
                    <p>
                    <?php if ($result4->num_rows > 0) {
                          // output data of each row
                        while($row4 = $result4->fetch_assoc()) {
                            echo "Pincode: " . $row4["zip"];
                        }
                    }?>
                    </p>
                </div>
                <div class="seed-price">
                    <p>
                    <?php if ($result5->num_rows > 0) {
                          // output data of each row
                        while($row5 = $result5->fetch_assoc()) {
                            echo "State: " . $row5["state"];
                        }
                    }?>
                    </p>
                </div>
            </div>
        </div>
        <div class="detail-box">
            <div class="user-detail">
                <div class="seasonal-title">
                    <p>Seasonal Details</p>
                </div>
                <div class="name">            
                    <p>
                    <?php if ($result6->num_rows > 0) {
                          // output data of each row
                        while($row6 = $result6->fetch_assoc()) {
                            echo "Year: " . $row6["year"];
                        }
                    }else{
                            echo 'Fill your details first under existing farmer';
                        }
                    ?>
                    </p>
                </div>    
                <div class="season">
                    <p>
                    <?php if ($result7->num_rows > 0) {
                          // output data of each row
                        while($row7 = $result7->fetch_assoc()) {
                            echo "Season: " . $row7["season"];
                        }
                    }?> 
                    </p>
                </div>
                <div class="year">
                    <p>
                    <?php if ($result8->num_rows > 0) {
                          // output data of each row
                        while($row8 = $result8->fetch_assoc()) {
                            echo "Acres: " . $row8["acres"];
                        }
                    }?>
                    </p>
                </div>
                <div class="acres">
                    <p>
                    <?php if ($result9->num_rows > 0) {
                          // output data of each row
                        while($row9 = $result9->fetch_assoc()) {
                            echo "Crops: " . $row9["crops"];
                        }
                    }?>
                    </p>
                </div>
                <div class="crop">
                    <p>
                        <?php if ($result10->num_rows > 0) {
                          // output data of each row
                        while($row10 = $result10->fetch_assoc()) {
                            echo "Seed Price: " . $row10["sprice"];
                        }
                    }?>
                    </p>
                </div>
                <div class="seed-price">
                    <p>
                    <?php if ($result11->num_rows > 0) {
                          // output data of each row
                        while($row11 = $result11->fetch_assoc()) {
                            echo "Fertilizer: " . $row11["fertilizer"];
                        }
                    }?>
                    </p>
                </div>
                <div class="fertilizer">
                    <p>
                    <?php if ($result12->num_rows > 0) {
                          // output data of each row
                        while($row12 = $result12->fetch_assoc()) {
                            echo "Fertilizer Price: " . $row12["fprice"];
                        }
                    }?>
                    </p>
                </div>
                <div class="fertilizer-price">
                    <p>
                    <?php if ($result13->num_rows > 0) {
                          // output data of each row
                        while($row13 = $result13->fetch_assoc()) {
                            echo "Pesticide: " . $row13["pesticide"];
                        }
                    }?>
                    </p>
                </div>

                <div class="pesticide-price">
                    <p>

                    </p>
                </div> 
            </div>
        </div>
        
    </div>
</body>
</html>