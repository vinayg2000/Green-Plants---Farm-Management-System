<?php 

    session_start();
    if(!isset($_SESSION["user_id"])){
        header("Location: ../index.php");
    }
    
?>

<!DOCTYPE html>
<html lang="en"><head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
    <link rel="stylesheet" href="./update.css">
    <link href="https://fonts.googleapis.com/css2?family=Yeon+Sung&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
</head>
<body>
  <?php 
  include '../php/connect.php';
   ?>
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
       
          
            <table class="table">
            
                <thead>
                
                  <tr>
                  <h2>Land Details</h2>
                    <th scope="col">Farmer name</th>
                    <th scope="col">Land</th>
                    <th scope="col">District</th>
                    <th scope="col">Taluk</th>
                    <th scope="col">Pincode</th>
                    <th scope="col">state</th>
                    <th scope="col">operation</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                    $sql = "SELECT * FROM land";
                    $result = mysqli_query($conn,$sql);
                    if($result){
                      while($row = mysqli_fetch_assoc($result)){
                        $id = $row['id'];
                        $fname = $row['farmername'];
                        $land = $row['land_own'];
                        $district = $row['district'];
                        $taluk = $row['taluk'];
                        $zip = $row['zip'];
                        $state =$row['state']; 
                        echo '
                        <tr>
                        <td>'.$fname.'</td>
                        <td>'.$land.'</td>
                        <td>'.$district.'</td>
                        <td>'.$taluk.'</td>
                        <td>'.$zip.'</td>
                        <td>'.$state.'</td>
                        <td>
                        <buttton class="btn btn-primary"><a href="../php/upt.php?updateid='.$id.'" class="text-light">Update</a></buttton>
                        <buttton class="btn btn-danger"><a href="../php/delete.php?deleteid='.$id.'" class="text-light">Delete</a></buttton>
                      </td>
                        </tr>
                        ';
                        
                      }
                      
                    }
                  ?>

                </tbody>
              </table>
                              
            <table class="table">
            
            <thead>
            
              <tr>
              <h2>Farmer Basic Details</h2>
                <th scope="col">First name</th>
                <th scope="col">Last name</th>
                <th scope="col">Gender</th>
                <th scope="col">Age</th>
                <th scope="col">Phone</th>
                <th scope="col">Street</th>
                <th scope="col">City</th>
                <th scope="col">Pincode</th>
                <th scope="col">State</th>
                <th scope="col">Country</th>
                <th scope="col">Operation</th>
              </tr>
            </thead>
            <tbody>
            <?php
                $sql = "SELECT * FROM farmer";
                $result = mysqli_query($conn,$sql);
                if($result){
                  while($row = mysqli_fetch_assoc($result)){
                    $id2 = $row['user_id'];
                    $fname = $row['fname'];
                    $lname = $row['lname'];
                    $gender = $row['gender'];
                    $age = $row['age'];
                    $phone = $row['phone'];
                    $street =$row['street']; 
                    $city = $row['city'];
                    $pincode = $row['pincode'];
                    $state = $row['state'];
                    $country =$row['country'];
                    echo '
                    <tr>
                    <td>'.$fname.'</td>
                    <td>'.$lname.'</td>
                    <td>'.$gender.'</td>
                    <td>'.$age.'</td>
                    <td>'.$phone.'</td>
                    <td>'.$street.'</td>
                    <td>'.$city.'</td>
                    <td>'.$pincode.'</td>
                    <td>'.$state.'</td>
                    <td>'.$country.'</td>
                    <td>
                    <buttton class="btn btn-primary"><a href="../php/basicupdate.php?updateid2='.$id2.'" class="text-light">Update</a></buttton>
                    <buttton class="btn btn-danger"><a href="../php/delete1.php?deleteid='.$id2.'" class="text-light">Delete</a></buttton>
                  </td>
                    </tr>
                    ';
                    
                  }
                  
                }
              ?>

            </tbody>
          </table>
          <table class="table">
            
            <thead>
            
              <tr>
              <h2>Farmer Basic Details</h2>
                <th scope="col">Year</th>
                <th scope="col">Season</th>
                <th scope="col">Acres</th>
                <th scope="col">Crops</th>
                <th scope="col">Seed Price</th>
                <th scope="col">Fertilizeer</th>
                <th scope="col">Fertilizer Price</th>
                <th scope="col">Pesticide</th>
                <th scope="col">Pest price</th>
                <th scope="col">Operation</th>
              </tr>
            </thead>
            <tbody>
            <?php
                $sql = "SELECT * FROM seeding";
                $result = mysqli_query($conn,$sql);
                if($result){
                  while($row = mysqli_fetch_assoc($result)){
                    $id5 = $row['id'];
                    $year = $row['year'];
                    $season = $row['season'];
                    $acres = $row['acres'];
                    $crops = $row['crops'];
                    $sprice = $row['sprice'];
                    $fertilizer =$row['fertilizer']; 
                    $fprice = $row['fprice'];
                    $pesticide = $row['pesticide'];
                    $pestprice = $row['pestprice'];
                    echo '
                    <tr>
                    <td>'.$year.'</td>
                    <td>'.$season.'</td>
                    <td>'.$acres.'</td>
                    <td>'.$crops.'</td>
                    <td>'.$sprice.'</td>
                    <td>'.$fertilizer.'</td>
                    <td>'.$fprice.'</td>
                    <td>'.$pesticide.'</td>
                    <td>'.$pestprice.'</td>
                    <td>
                    <buttton class="btn btn-primary"><a href="../php/seasonupdate.php?updid='.$id5.'" class="text-light">Update</a></buttton>
                    <buttton class="btn btn-danger"><a href="../php/delete2.php?deleteid='.$id5.'" class="text-light">Delete</a></buttton>
                  </td>
                    </tr>
                    ';
                    
                  }
                  
                }
              ?>

            </tbody>
          </table>
</body>
</html>