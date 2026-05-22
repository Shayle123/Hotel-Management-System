<?php
include 'connect.php';
$id=$_GET['updateid'];
if(isset($_POST['submit'])){
    $fname=$_POST['fname'];
    $lname=$_POST['lname'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql="Update `reg` set id='$id',fname='$fname',lname-'$lname',email='$email',password='$password' where id='$id'";
    $result=mysqli_query($con,$sql);

    if ($result){
        header('location:displayuser.php');
    }
    else{
      die(msqli_error($con));
    }
}
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" >
   <title>Registration</title>
     </head>
  <body>
    <div class="container my-5">
    <form method="POST">
    <div class="mb-3">
    
    <label>First Name</label>
    <input type="text" class="form-control" placeholder="Enter your first name" name="fname" autocomplete="off" required>
  </div>
  <div class="mb-3">
    <label>Last Name</label>
    <input type="text" class="form-control" placeholder="Enter your Last Name"  name="lname" autocomplete="off" required>
  </div>
 
  <div class="mb-3">
    
    <label>Email address</label>
    <input type="email" class="form-control" placeholder="Enter your email" name="email" autocomplete="off" required>
  </div>
  <div class="mb-3">
    <label>Password</label>
    <input type="password" class="form-control" placeholder="Enter your Password" name="password" autocomplete="off" required>
  </div>
  <div class="mb-3">
    <label> Confirm Password</label>
    <input type="password" class="form-control" placeholder="Confirm your password" name="password" autocomplete="off" required>
  </div>
  
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1" required>
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-primary" name="submit">Update</button>
</form>
    </div>
    
  </body>
</html>