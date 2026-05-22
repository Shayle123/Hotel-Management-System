<?php
 include("connect.php");
 $id = $_GET['id'];
$query = "DELETE FROM room_price where id= '$id'";
$data = mysqli_query($conn,$query);

if($data)
{
    echo "<script>alert('Record Deleted')</script>";

    ?>
    <meta http-equiv = "refresh" content = "0; url =http://localhost/sd/room_price.php" />
    <?php
    
}
else
{
    echo "<script>alert('Record failed to delete')/script>";
}

?>