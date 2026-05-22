<?php
session_start();
?>
<?php
include("connection.php");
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
    <title>Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style1.css">
    <style>
      a{
          text-decoration: none;
  
      }
    </style>
</head>
<body>
    <header class="header">

        <a href="index.html" class="logo"> <i class="fas fa-hotel"></i> hotel </a>
  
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
  
     <section class="room" id="room">

      <h1 class="col">our room</h1>

      <div>

         <div>

      <div class="row">
         <div class="col-md-6">
         <div class="swiper-slide slide">
               <div class="image">
                  <img src="images/room1.jpg" alt="">
               </div>
               <div class="content">
                  <h3>exclusive room</h3>
                  <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sapiente nisi.</p>
                  <p>220$</p>
                  <div class="stars">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
                  <a href="reservation.php" class="btn">book now</a> 
               </div>
            </div>


         </div>




      <div class="col-md-6">

      <div class="swiper-slide slide">
               <div class="image">
                  
                  <img src="images/room2.jpg" alt="">
            
               </div>
               <div class="content">
                  <h3>King Room</h3>
                  <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sapiente nisi.</p>
                  <p>500$</p>
                  <div class="stars">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
                  
                  <a href="reservation.php" class="btn">book now</a> 
               
               </div>
            </div>

      </div>



      <div class="col-md-6">
      <div class="swiper-slide slide">
               <div class="image">
                  <img src="images/room3.jpg" alt="">
                  
               </div>
               <div class="content">
                  <h3>Double Room</h3>
                  <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sapiente nisi.</p>
                  <p>400$</p>
                  <div class="stars">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
                  <a href="reservation.php" class="btn">book now</a>
               </div>
            </div>

      </div>



      <div class="col-md-6">
      <div class="swiper-slide slide">
               <div class="image">

                  <img src="images/room4.jpg" alt="">
                  
               </div>
               <div class="content">
                  <h3>Double Room</h3>
                  <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sapiente nisi.</p>
                  <p>400$</p>
                  <div class="stars">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
                  <a href="reservation.php" class="btn">book now</a> 
               </div>
            </div>
      </div>


      <div class="col-md-6">
         
      <div class="swiper-slide slide">
               <div class="image">
                  
                  <img src="images/room5.jpg" alt="">
               
               </div>
               <div class="content">
                  <h3>exclusive room</h3>
                  <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sapiente nisi.</p>
                  <p>450$</p>
                  <div class="stars">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star-half-alt"></i>
                  </div>
                  <a href="reservation.pho" class="btn">book now</a> 
                  
               </div>
            </div>

      </div>



      <div class="col-md-6">
         
      <div class="swiper-slide slide">
               <div class="image">
                  
                  <img src="images/room6.jpg" alt="">a
               
               </div>
               <div class="content">
                  <h3>Double Room</h3>
                  <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sapiente nisi.</p>
                  <p>420$</p>
                  <div class="stars">
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
                     <i class="fas fa-star"></i>
               </div>
               <a href="reservation.php" class="btn">book now</a>
            </div>
      </div>

      </div>
      
    

        
        


         </div>

         <div class="swiper-pagination"></div>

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