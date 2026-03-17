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
    <title>Register </title>
    <link rel="stylesheet" href="./register.css">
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
    <?php error_reporting(0); ?>
    <form action="../php/farmer.php" method="post">
        <div class="form">
            <div class="title">
                Hello Farmer, lets Seed <img src="../Assets/monitor.png" alt="" width="45px" height="45px"> your details
            </div>
            <div class="first-page">
                <div class="user-detail"> 
                    <div class="input-field">   
                        <div class="fname">
                            <label for="fname">First Name :</label>
                            <input type="text" name="fname" id="fname" placeholder="First Name" value="<?php echo $_POST["fname"]; ?>" required>
                        </div>
                        <div class="lname">
                            <label for="lname">Last Name :</label>  
                            <input type="text" name="lname" id="lname" placeholder="Last Name" value="<?php echo $_POST["lname"]; ?>" required><br>    
                        </div>    
                    </div>
                    <div class="input-field">
                        <div class="gender">
                            <label for="gender">Gender :</label> 
                            <input type="text" name="gender" id="gender" placeholder="Gender" value="<?php echo $_POST["gender"]; ?>" maxlength="15" required>
                        </div>
                        <div class="age">
                            <label for="age">Age :</label>
                            <input type="number" name="age" id="age" placeholder="Age" value="<?php echo $_POST["age"]; ?>" required><br>
                        </div>
                    </div>
                    <div class="input-field">
                        <div class="phone">
                            <label for="phone">Phone :</label> 
                            <input type="number" name="phone" id="phone" placeholder="Phone" value="<?php echo $_POST["phone"]; ?>" maxlength="10" required>
                        </div>
                        <div class="street">
                            <label for="street">Street :</label>
                            <input type="text" name="street" id="street" placeholder="Street" value="<?php echo $_POST["street"]; ?>" required><br>
                        </div>
                    </div>    
                    <div class="input-field">   
                        <div class="city">
                            <label for="city">City :</label>
                            <input type="text" name="city" id="city" placeholder="City" value="<?php echo $_POST["city"]; ?>" required>
                        </div>
                        <div class="state">    
                            <label for="state">State :</label>
                            <input type="text" name="state" id="state" placeholder="State" value="<?php echo $_POST["state"]; ?>" required><br>
                        </div>
                    </div>    
                    <div class="input-field">
                        <div class="zip">    
                            <label for="zip">Pincode :</label>
                            <input type="number" name="zip" id="zip" placeholder="Pincode" value="<?php echo $_POST["zip"]; ?>" required>
                        </div>
                        <div class="country">    
                            <label for="street">Country :</label>
                            <input type="text" name="country" id="country" placeholder="Country" value="<?php echo $_POST["country"]; ?>" required><br>
                        </div>
                    </div>
                            <input type="submit" value="Submit" class="button" name="farm">
                </div> 
            </div>
        </div>
    </form>
    <form action="../php/land.php" method="post">
        <div class="form">
            <div class="title">
                Farming <img src="../Assets/planting.png" alt="" width="45px" height="45px"> details
            </div>
            <div class="first-page">
                <div class="user-detail"> 
                    <div class="input-field">   
                        <div class="farmername">
                            <label for="farmername">Farmer Name :</label>
                            <input type="text" name="farmername" id="farmername" placeholder="Farmer Name"  value="<?php echo $_POST["farmername"]; ?>" required>
                        </div>
                        <div class="land">
                            <label for="land">Land :</label>  
                            <input type="number" name="land" id="land" placeholder="Acres"  value="<?php echo $_POST["land"]; ?>" required><br>    
                        </div>    
                    </div>
                    <div class="input-field">
                        <div class="district">
                            <label for="district">District :</label> 
                            <input type="text" name="district" id="district" placeholder="District"  value="<?php echo $_POST["district"]; ?>" required>
                        </div>
                        <div class="taluk">
                            <label for="taluk">Taluk :</label>
                            <input type="text" name="taluk" id="taluk" placeholder="Taluk"  value="<?php echo $_POST["taluk"]; ?>" required><br>
                        </div>
                    </div>    
                    <div class="input-field">   
                        <div class="zip">    
                            <label for="zip">Pincode :</label>
                            <input type="number" name="zip" id="zip" placeholder="Pincode"  value="<?php echo $_POST["zip"]; ?>" required>
                        </div>
                        <div class="state">    
                            <label for="state">State :</label>
                            <input type="text" name="state" id="state" placeholder="State"  value="<?php echo $_POST["state"]; ?>" required><br>
                        </div>
                    </div>    
                            <input type="submit" value="Submit" class="button" name="land">
                </div> 
            </div>
        </div>
    </form>
    <script src="./register.js"></script>
</body>
</html>