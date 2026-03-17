
<?php 
include 'connect.php';

$id = $_GET['updateid'];
$sql = "SELECT * FROM land WHERE id=$id";
$result=mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$name = $row['farmername'];
$land = $row['land_own'];
$district = $row['district'];
$taluk =$row['taluk'];
$zip =$row['zip'];
$state = $row['state'];

if(isset($_POST['land']))
{
    $farmername = mysqli_real_escape_string($conn, $_POST['farmername']);
    $lands = mysqli_real_escape_string($conn, $_POST['land']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $taluk = mysqli_real_escape_string($conn, $_POST['taluk']);
    $zip = mysqli_real_escape_string($conn, $_POST['zip']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    

    $sql = "UPDATE land set farmername='$farmername',land_own=$lands,district='$district',taluk='$taluk',zip=$zip,state='$state'";
       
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
    <title>update page </title>
    <link rel="stylesheet" href="../Main/register.css">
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
                <li><button class="Register" onclick="window.location.href = '../php/logout.php'">Log out</button></li>
            </ul>
        </div>
    </div>
    <?php error_reporting(0); ?>
    <form action="" method="post">
        <div class="form">
            <div class="title">
                Farming <img src="../Assets/planting.png" alt="" width="45px" height="45px"> details
            </div>
            <div class="first-page">
                <div class="user-detail"> 
                    <div class="input-field">   
                        <div class="farmername">
                            <label for="farmername">Farmer Name :</label>
                            <input type="text" name="farmername" id="farmername" placeholder="Farmer Name"  value="<?php echo $name ?>" required>
                        </div>
                        <div class="land">
                            <label for="land">Land :</label>  
                            <input type="number" name="land" id="land" placeholder="Acres"  value="<?php echo $land ?>" required><br>    
                        </div>    
                    </div>
                    <div class="input-field">
                        <div class="district">
                            <label for="district">District :</label> 
                            <input type="text" name="district" id="district" placeholder="District"  value="<?php echo $district ?>" required>
                        </div>
                        <div class="taluk">
                            <label for="taluk">Taluk :</label>
                            <input type="text" name="taluk" id="taluk" placeholder="Taluk"  value="<?php echo $taluk ?>" required><br>
                        </div>
                    </div>    
                    <div class="input-field">   
                        <div class="zip">    
                            <label for="zip">Pincode :</label>
                            <input type="number" name="zip" id="zip" placeholder="Pincode"  value="<?php echo $zip ?>" required>
                        </div>
                        <div class="state">    
                            <label for="state">State :</label>
                            <input type="text" name="state" id="state" placeholder="State"  value="<?php echo $state ?>" required><br>
                        </div>
                    </div>    
                            <input type="submit" value="Submit" class="button">
                </div> 
            </div>
        </div>
    </form>
    <script src="./register.js"></script>
</body>
</html>