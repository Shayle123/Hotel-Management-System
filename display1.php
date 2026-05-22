<html>
<head>
    <title>User list</title>
    <style>
        body
        {
            background: white;
            
        }
        table
        {
            background-color: white;
            color: #2B1103;
        }
       .update, .delete,.dash
       {
        background-color: #2B1103;
        color: white;
        border: 0;
        outline: none;
        border-radius: 5px;
        height: 22px;
        width: 80px;
        font-weight: bold;
        cursor: pointer;
       }
       .delete
       {
        background-color: black;
       }
        
        
    </style>
</head>
</html>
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
    header('location:adminLogin.php');
}

$query = "SELECT * FROM  reg";
$data = mysqli_query($conn,$query);

$total = mysqli_num_rows($data);



if($total != 0)
{    
    ?>
    
    <h2 align="center"><mark>User List</mark></h2>
    <center>
   <table border ="1" cellspacing="7" width = "100%">
    <tr>
    <th>ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Email</th>
    <th>Password</th>
    <th>Confirm Password</th>
    <th>Operation</th>
    
</tr>


 <?php
    while($result = mysqli_fetch_assoc($data))
    {
        echo "<tr>
        <td>".$result['id']."</td>
        <td>".$result['fname']."</td>
        <td>".$result['lname']."</td>
        <td>".$result['email']."</td>
        <td>".$result['password']."</td>
        <td>".$result['conpassword']."</td>
        
        
        
        <td><a href='update2.php?id=$result[id]&fname=$result[fname]&lname=$result[lname]&email=$result[email]&password=$result[password]&conpassword=$result[conpassword]'><input type='submit'value='Update' class='update'></a>
        
        <a href='delete2.php?id=$result[id]&fname=$result[fname]&lname=$result[lname]&email=$result[email]&password=$result[password]&conpassword=$result[conpassword]'><input type='submit'value='Delete' class='delete' onclick ='return checkdelete()'></a></td>
    
     
        </tr>";

    }
}
else
{
    echo "no records";
}
?>
</table>

</center>

<a href="dashboard.php"><input type="submit" name="" value="BACK" class="dash">
<a href="registration.php"><input type="submit" value="ADD USER" class="dash">
<script>
    function checkdelete()
    {
           return confirm('Are you sure you want to delete this data ?');
    }
</script>