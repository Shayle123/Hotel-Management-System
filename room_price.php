
<html>
<head>
    <title>Room Price</title>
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



$query = "SELECT * FROM room_price";
$data = mysqli_query($conn,$query);

$total = mysqli_num_rows($data);



if($total != 0)
{    
    ?>
    
    <h2 align="center"><mark> Room Price</mark></h2>
    <center>
   <table border ="1" cellspacing="7" width = "100%">
    <tr>
    <th>ID</th>
    <th>ROOM TYPE</th>
    <th>Room</th>
    <th>Adults</th>
    <th>Children</th>
    <th>Price</th>
    <th>Operation</th>
</tr>


 <?php
    while($result = mysqli_fetch_assoc($data))
    {
        echo "<tr>
        <td>".$result['id']."</td>
        <td>".$result['type']."</td>
        <td>".$result['room']."</td>
        <td>".$result['adults']."</td>
        <td>".$result['children']."</td>
        <td>".$result['price']."</td>
        
        
        <td><a href='update4.php?id=$result[id] &rt=$result[type]&ro=$result[room]&ad=$result[adults]&ch=$result[children]&pr=$result[price]'><input type='submit'value='Update' class='update'></a>
        
        <a href='delete4.php?id=$result[id]&rt=$result[type]&co=$result[room]&ad=$result[adults]&ch=$result[children]&pr=$result[price]'><input type='submit'value='Delete' class='delete' onclick ='return checkdelete()'></a></td>
    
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
<script>
    function checkdelete()
    {
           return confirm('Are you sure you want to delete this data ?');
    }
</script>