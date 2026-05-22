<?php
include("connect.php");
?>
<?php

if(isset($_POST['it']))
{ 
   $name=$_POST['name'];
   $check_in = $_POST['check_in'];
   $check_out = $_POST['check_out'];
   $adults = $_POST['adults'];
   $children = $_POST['children'];
   $room = $_POST['rooms'];
   $query ="INSERT INTO booking_rec(name,check_in,check_out,adults,children,room)  VALUES('$name','$check_in','$check_out','$adults','$children','$room')";

   $data = mysqli_query($conn,$query);
if($data)
{
    echo "<script>alert('registration completed');</script>";
    ?>
    
    <?php


}
else
{
echo "failled";
}

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <header class="header">

        <a href="index.html" class="logo"> <i class="fas fa-hotel"></i> hotel </a>
  
        <nav class="navbar">
        
           <a href="index.php">home</a>
           <a href="about.php">about</a>
           <a href="room.php">room</a>
           <a href="reservation.php">BOOK NOW</a>
           <a href="reservation.php">Reservation</a>
           <a href="login1.php">login</a>
           
        </nav>
  
        <div id="menu-btn" class="fas fa-bars"></div>
  
     </header>
  
</section>
<section class="reservation" id="reservation"> 

   <h1 class="col">Reservation</h1> 

   <form method="POST">

      <div class="container"> 

         <div class="box"> 
            <p>name <span>*</span></p> 
            <input type="text" class="input" placeholder="Your Name" name="name" required> 
         </div>
         <div class="box"> 
            <p>email <span>*</span></p> 
            <input type="text" class="input" placeholder="Your Email" name="email" required> 
         </div> 

         <div class="box"> 
            <p>check in <span>*</span></p> 
            <input type="date" class="input" name="check_in" required> 
         </div> 

         <div class="box"> 
            <p>check out <span>*</span></p> 
            <input type="date" class="input" name="check_out" required> 
         </div> 

         <div class="box"> 
            <p>adults <span>*</span></p> 
            <select name="adults" class="input" required> 
               <option value="1">1 adults</option> 
               <option value="2">2 adults</option> 
               <option value="3">3 adults</option> 
               <option value="4">4 adults</option> 
               <option value="5">5 adults</option> 
               <option value="6">6 adults</option> 
            </select> 
         </div> 

         <div class="box"> 
            <p>children <span>*</span></p> 
            <select name="children" class="input" required> 
               <option value="1">1 child</option> 
               <option value="2">2 child</option> 
               <option value="3">3 child</option> 
               <option value="4">4 child</option> 
               <option value="5">5 child</option> 
               <option value="6">6 child</option> 
            </select> 
         </div> 

         <div class="box"> 
            <p>rooms <span>*</span></p> 
            <select name="rooms" class="input" required> 
               <option value="1">1 rooms</option> 
               <option value="2">2 rooms</option> 
               <option value="3">3 rooms</option> 
               <option value="4">4 rooms</option> 
               <option value="5">5 rooms</option> 
               <option value="6">6 rooms</option> 
            </select> 
         </div> 

         <div class="box"> 
            <p>room type <span>*</span></p> 
            <select name="type" class="input" required> 
               <option value="1">exclusive rooms</option> 
               <option value="2">Double rooms</option> 
               <option value="3">Single rooms</option> 
               <option value="4">King rooms</option> 
            </select> 
         </div> 
 
      </div> 

      <input type="submit"  class="btn" name="it" value="Book now" position> 

   </form> 

</section> 

</body>
</html>

