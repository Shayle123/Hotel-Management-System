<?php
session_start();
?>
<?php
include("connect.php");
$userprofile = $_SESSION['user_name'];
if($userprofile == true)
{

}
else
{
    header('location:login1.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Hotel</title>
   
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   
   <link rel="stylesheet" href="style1.css">
</head>
<body>



   <header class="header">

      <a href="index.html" class="logo"> <i class="fas fa-hotel"></i> hotel </a>

      <nav class="navbar">
      
         <a href="#home">home</a>
         <a href="about.php">about</a>
         <a href="room.php">room</a>
         <a href="res1.php">Book Now</a>
         <a href="res1.php">Reservation</a>
         <a href="login1.php">login</a>
         <a href="logout.php">logout</a>
      </nav>

      <div id="menu-btn" class="fas fa-bars"></div>

   </header>

  

   <section class="home" id="home">

      <div>

         <div>

            <div class="visit" style="background: url(images/pic6.jpg) no-repeat;">
               <div class="content">
                  <h3>Enjoy your Stay
                  </h3>
                  <a href="room.php" class="btn"> visit our offer</a>
               </div>
            </div>


         </div>

      </div>

   </section>
 
   <section class="footer">

      <div class="box-container">

         <div class="box">
            <h3>contact info</h3>
            <a href="#"> <i class="fas fa-phone"></i> +1234567890</a>
            <a href="#"> <i class="fas fa-envelope"></i> fariha@gmail.com</a>
            <a href="#"> <i class="fas fa-map"></i> Dhaka,Bangladesh</a>
         </div>

         <div class="box">
            <h3>quick links</h3>
            <a href="#home"> <i class="fas fa-arrow-right"></i> home</a>
            <a href="#about"> <i class="fas fa-arrow-right"></i> about</a>
            <a href="#room"> <i class="fas fa-arrow-right"></i> rooms</a>
            <a href="#gallery"> <i class="fas fa-arrow-right"></i> gallery</a>
            <a href="#reservation"> <i class="fas fa-arrow-right"></i> reservation</a>
         </div>

         <div class="box">
            <h3>extra links</h3>
            <a href="#"> <i class="fas fa-arrow-right"></i> refund policy</a>
            <a href="#"> <i class="fas fa-arrow-right"></i> refund policy</a>
            <a href="#"> <i class="fas fa-arrow-right"></i> refund policy</a>
            <a href="#"> <i class="fas fa-arrow-right"></i> refund policy</a>
            <a href="#"> <i class="fas fa-arrow-right"></i> refund policy</a>
         </div>

      </div>

      <div class="credit">&copy; copyright @ 2024 </div>

   </section>
   
   

</body>
</html>






