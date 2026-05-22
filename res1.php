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

if (isset($_POST['it'])) { 
    // Collect and sanitize input to prevent SQL injection
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $check_in = mysqli_real_escape_string($conn, $_POST['check_in']);
    $check_out = mysqli_real_escape_string($conn, $_POST['check_out']);
    $adults = $_POST['adults'];
    $children = $_POST['children'];
    $room = $_POST['room'];
    $type = $_POST['type'];

    // Insert query with sanitized values
    $query = "INSERT INTO booking_rec (name, email, check_in, check_out, adults, children, room, type) 
              VALUES ('$name', '$email', '$check_in', '$check_out', '$adults', '$children', '$room', '$type')";

    // Execute query and check for success
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Booking  successfull.');</script>";
        ?>  <meta http-equiv = "refresh" content = "0; url =http://localhost/sd/display.php" />
        <?php
    } else {
        echo "<script>alert('failed: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Reservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <header class="header">
        <a href="index.html" class="logo"> <i class="fas fa-hotel"></i> Hotel </a>
        <nav class="navbar">
           <a href="index.php">Home</a>
           <a href="about.php">About</a>
           <a href="room.php">Room</a>
           <a href="res1.php">Book Now</a>
           <a href="res1.php">Reservation</a>
           <a href="login1.php">Login</a>
        </nav>
        <div id="menu-btn" class="fas fa-bars"></div>
    </header>

    <section class="reservation" id="reservation"> 
        <h1 class="col">Reservation</h1> 
        <form method="POST">
            <div class="container"> 
                <div class="box"> 
                    <p>Name <span>*</span></p> 
                    <input type="text" class="input" placeholder="Your Name" name="name" required> 
                </div>
                <div class="box"> 
                    <p>Email <span>*</span></p> 
                    <input type="email" class="input" placeholder="Your Email" name="email" required> 
                </div> 
                <div class="box"> 
                    <p>Check In <span>*</span></p> 
                    <input type="date" class="input" name="check_in" required> 
                </div> 
                <div class="box"> 
                    <p>Check Out <span>*</span></p> 
                    <input type="date" class="input" name="check_out" required> 
                </div> 
                <div class="box"> 
                    <p>Adults <span>*</span></p> 
                    <select name="adults" class="input" required> 
                        <option value="1">1 adult</option> 
                        <option value="2">2 adults</option> 
                        <option value="3">3 adults</option> 
                        <option value="4">4 adults</option> 
                        <option value="5">5 adults</option> 
                        <option value="6">6 adults</option> 
                    </select> 
                </div> 
                <div class="box"> 
                    <p>Children <span>*</span></p> 
                    <select name="children" class="input" required> 
                        <option value="0">No children</option>
                        <option value="1">1 child</option> 
                        <option value="2">2 children</option> 
                        <option value="3">3 children</option> 
                        <option value="4">4 children</option> 
                        <option value="5">5 children</option> 
                    </select> 
                </div> 
                <div class="box"> 
                    <p>Rooms <span>*</span></p> 
                    <select name="room" class="input" required> 
                        <option value="1">1 rooms</option> 
                        <option value="2">2 rooms</option> 
                        <option value="3">3 rooms</option> 
                        <option value="4">4 rooms</option> 
                        <option value="5">5 rooms</option> 
                    </select> 
                </div> 
                <div class="box"> 
                    <p>Room Type <span>*</span></p> 
                    <select name="type" class="input" required> 
                        <option value="Exclusive Room">Exclusive Room</option> 
                        <option value="Double Room">Double Room</option> 
                        <option value="Single Room">Single Room</option> 
                        <option value="King Room">King Room</option> 
                    </select> 
                </div> 
            </div> 
            <input type="submit" class="btn" name="it" value="Book Now"> 
        </form> 
    </section> 
</body>
</html>
