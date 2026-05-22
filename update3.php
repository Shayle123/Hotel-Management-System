<?php include("connect.php");
$id = $_GET['id'];
$query = "SELECT * FROM admin where id= '$id'";
$data = mysqli_query($conn,$query);

$total = mysqli_num_rows($data);

$result = mysqli_fetch_assoc($data);
?>
<?php


if(isset($_POST['it']))
{   $fname=$_POST['fname'];
    $lname=$_POST['lname'];
    $email=$_POST['email'];
   $password = $_POST['password'];
   $conpassword = $_POST['conpassword'];


    $query ="UPDATE admin set fname='$fname',lname='$lname',email='$email',password='$password',conpassword='$conpassword'  where id= '$id'";

$data = mysqli_query($conn,$query);

if($data)
{
    echo "<script>alert('Record Updated')</script>";
    ?>
    <meta http-equiv = "refresh" content = "0; url =http://localhost/sd/display2.php" />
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
    <link rel="stylesheet" type="text/css" href="style1.css">
    <title> Update Records</title>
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
                    <p>First Name <span>*</span></p> 
                    <input type="text" value="<?php echo $result['fname']; ?>" class="input" placeholder="Your First Name" name="fname" required> 
                </div>
                <div class="box"> 
                    <p>Last Name <span>*</span></p> 
                    <input type="text" value="<?php echo $result['lname']; ?>" class="input" placeholder="Your Last Name" name="lname" required> 
                </div>
                
                <div class="box"> 
                    <p>Email <span>*</span></p> 
                    <input type="email" value="<?php echo $result['email']; ?>" class="input" placeholder="Your Email" name="email" required> 
                </div> 
                <div class="box"> 
                    <p>Password <span>*</span></p> 
                    <input type="password" value="<?php echo $result['password']; ?>" class="input" name="password" required> 
                </div> 
                <div class="box"> 
                    <p>Confirm Password <span>*</span></p> 
                    <input type="password" value="<?php echo $result['conpassword'];?>" class="input" name="conpassword" required> 
                </div> 
               
            </div> 
            <input type="submit" class="btn" name="it" value="Update"> 
        </form> 
    </section> 
</body>
</html>


