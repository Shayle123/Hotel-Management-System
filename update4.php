<?php include("connect.php");
$id = $_GET['id'];
$query = "SELECT * FROM room_price where id= '$id'";
$data = mysqli_query($conn,$query);

$total = mysqli_num_rows($data);

$result = mysqli_fetch_assoc($data);
?>
<?php


if(isset($_POST['it']))
{ 
    $type = $_POST['type'];
    $room = $_POST['room'];
    $adults = $_POST['adults'];
    $children = $_POST['children'];
    $price = $_POST['price'];

    $query ="UPDATE room_price set type='$type',room='$room',adults='$adults',children='$children',price='$price' where id= $id";

$data = mysqli_query($conn,$query);

if($data)
{
    echo "<script>alert('Record Updated')</script>";
    ?>
    <meta http-equiv = "refresh" content = "0; url =http://localhost/sd/room_price.php" />
    <?php

}
else
{
 echo "<script>alert('Record failed to update')</script>";
}

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Room Records</title>
    <style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #ffffff;
    color: #000000;
}

.container {
    max-width: 600px;
    margin: 50px auto;
    padding: 20px;
    border: 1px solid #000000;
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
}

.title {
    text-align: center;
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
    text-transform: uppercase;
}

form {
    width: 100%;
}

.box {
    margin-bottom: 15px;
}

.box p {
    margin: 0;
    font-size: 14px;
    font-weight: bold;
}

.box span {
    color: red;
}

.input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #000000;
    border-radius: 5px;
    font-size: 14px;
    background-color: #ffffff;
    color: #000000;
}

.input:focus {
    outline: none;
    border: 1px solid #000000;
    box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.3);
}

select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
}

.btn {
    width: 100%;
    padding: 12px;
    background-color: #000000;
    color: #ffffff;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    text-transform: uppercase;
}

.btn:hover {
    background-color: #333333;
}
</style>
</head>
<body>
<div class="container">
    <form action="#" method="POST">

    <section class="reservation" id="reservation"> 
        <h1 class="col">Update</h1> 
        <form method="POST">
            <div class="container"> 
            <div class="box"> 
                    <p>Room Type <span>*</span></p> 
                    <select name="type" value="<?php echo $result['type']; ?>" class="input" required> 
                        <option value="Exclusive Room">Exclusive Room</option> 
                        <option value="Double Room">Double Room</option> 
                        <option value="Single Room">Single Room</option> 
                        <option value="King Room">King Room</option> 
                    </select> 
                </div> 
                <div class="box"> 
                    <p>Rooms <span>*</span></p> 
                    <select name="room" value="<?php echo $result['room']; ?>" class="input" required> 
                        <option value="1">1 room</option> 
                        <option value="2">2 rooms</option> 
                        <option value="3">3 rooms</option> 
                        <option value="4">4 rooms</option> 
                        <option value="5">5 rooms</option> 
                    </select> 
                </div>
                <div class="box"> 
                    <p>Adults <span>*</span></p> 
                    <select name="adults" value="<?php echo $result['adults']; ?>" class="input" required> 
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
                    <select name="children" value="<?php echo $result['children']; ?>" class="input" required> 
                        <option value="0">No children</option>
                        <option value="1">1 child</option> 
                        <option value="2">2 children</option> 
                        <option value="3">3 children</option> 
                        <option value="4">4 children</option> 
                        <option value="5">5 children</option> 
                    </select> 
                </div> 
                <div class="box">
                <p>price <span>*</span></p> 
            <input type="text" value="<?php echo $result['price']; ?>"  class="input" name="price" required>
        </div>
                
                
            
            <input type="submit" class="btn" name="it" value="update"> 
                
               
               
            </div> 
            
        </form> 
    </div>
    </section> 
</body>
</html>








