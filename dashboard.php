<?php
session_start();

?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Dashboard</title>
   
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   
   <link rel="stylesheet" href="admin_style.css">

</head>
<body>
   
 <?php include("connect.php"); 
 
 include("admin_header.php");
 $userprofile = $_SESSION['user_name'];

 if($userprofile == true)
 {
 
 }
 else
 {
     header('location:adminLogin.php');
 }
 

 


 ?>

<section class="dashboard">

   <h1 class="heading">dashboard</h1>

   <div class="box-container">

   <div class="box">
      
     

   <div class="box">
      <p>total bookings</p>
      <a href="display.php" class="btn">view bookings</a>
   </div>

   <div class="box">
      <p>total admins</p>
      <a href="display2.php" class="btn">view admins</a>
   </div>
   <div class="box">
      <p>total user</p>
      <a href="display1.php" class="btn">view users</a>
   </div>
   <div class="box">
      <p>Available Room</p>
      <a href="display.php" class="btn">View Available Room</a>
   </div>
 
   </div>

</section>


<!-- dashboard section ends -->






















</body>
</html>