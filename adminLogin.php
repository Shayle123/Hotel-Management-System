<?php
session_start();
?>
<?php include("connect.php");
if(isset($_POST['it']))
{
    $email =$_POST['email'];
    $password =$_POST['password'];

    $query = "SElECT * FROM admin WHERE email = '$email' && password = '$password' ";
    $data = mysqli_query($conn,$query);
    $total = mysqli_num_rows($data);

    
    if($total)
    {   
        $_SESSION['user_name'] = $username;
        header('location:dashboard.php');
        
    }
    else
    {
    echo "<script>alert('email or password are invalid');</script>";
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style1.css">
    <title> Admin Login</title>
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
.signup{
  color: black;
  font-size: 16px;

}
</style>
</head>
<body>
   <div class="container">
    <form action="#" method="POST">

    <section class="reservation" id="reservation"> 
        <h1 class="col">Login to AdminPanel</h1> 
        <form method="POST">
            <div class="container"> 
                <div class="box"> 
                    <p>Email <span>*</span></p> 
                    <input type="email" class="input" placeholder="Your Email" name="email"   required> 
                </div> 
                <div class="box"> 
                    <p>Password <span>*</span></p> 
                    <input type="password" class="input" placeholder="Your Password" name="password"  required> 
                </div> 

              
            </div> 
            <input type="submit" class="btn" name="it" value="Sign in"> 
            <div class="signup"> New Member?  <a href="AdminReg.php" class="link">signUp here</a></div>
        </form> 
    </section> 
</body>
</html>


