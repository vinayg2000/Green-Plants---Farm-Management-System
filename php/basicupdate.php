<?php 
include 'connect.php';

$id2 = $_GET['updateid2'];
$sql = "SELECT * FROM farmer WHERE user_id=$id2";
$result=mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$fname = $row['fname'];
$lname = $row['lname'];
$gender = $row['gender'];
$age =$row['age'];
$phone =$row['phone'];
$street = $row['street'];
$city = $row['city'];
$pincode =$row['pincode'];
$state =$row['state'];
$country = $row['country'];

if(isset($_POST['farmer']))
{
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $street = mysqli_real_escape_string($conn, $_POST['street']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $zip = mysqli_real_escape_string($conn, $_POST['zip']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    

    $sql = "UPDATE farmer set fname='$fname',lname='$lname',gender='$gender',age=$age,phone=$phone,street='$street',city='$city',state='$state',pincode=$pincode,country='$country'";
       
       $result = mysqli_query($conn, $sql);
       



        if($result){
            header ('location: ../Main/update.php');
        }else{
            echo "<script> alert('Land Details filling Failure')</script>";
        }
    }

    ?>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register </title>
    <link rel="stylesheet" href="../Main//register.css">
    <link href="https://fonts.googleapis.com/css2?family=Yeon+Sung&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="menu-container">
            <a href="./main.php" class="green" id="green"><img src="../Assets/green-tea.png" alt="tea-png" class="logo" width="40px" height="40px">Green Plants</a>
            <ul> 
                <li><a href="../Main/main.php" id="underline">Home</a></li>
                <li><a href="./plantation.php" id="underline">Seeding</a></li>
                <li><a href="./seasonal.php" id="underline">Seasonal</a></li>
                <li><a href="./account.php" id="underline">Profile</a></li>
                <li><button class="Register" onclick="window.location.href = '../php/logout.php'">Log out</button></li>
            </ul>
        </div>
    </div>
    <?php error_reporting(0); ?>
    <form action="" method="post">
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
                            <input type="submit" value="Submit" class="button">
                </div> 
            </div>
        </div>
    </form>
    </body>
</html>
