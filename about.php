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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style1.css">
</head>
<body><header class="header">

    <a href="ind" class="logo"> <i class="fas fa-hotel"></i> hotel </a>

    <nav class="navbar">
    
       <a href="index.php">home</a>
       <a href="about.php">about</a>
       <a href="room.php">room</a>
       <a href="res1.php">Book Now</a>
       <a href="res1.php">Reservation</a>
       <a href="login1.php">login</a>
    </nav>

    <div id="menu-btn" class="fas fa-bars"></div>

 </header>


    <section class="about" id="about">

        <div class="row">
  
           <div class="image">
              <img src="images/about1.jpg" alt="">
           </div>
  
           <div class="content">
              <h3>about us</h3>
              <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ratione nesciunt blanditiis maxime natus repudiandae veritatis alias laboriosam neque cum! Est adipisci assumenda, ad debitis iusto laudantium repellat aliquam dolore voluptates.</p>
              <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ratione nesciunt blanditiis maxime natus repudiandae veritatis alias laboriosam neque cum! Est adipisci assumenda, ad debitis iusto laudantium repellat aliquam dolore voluptates.</p>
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