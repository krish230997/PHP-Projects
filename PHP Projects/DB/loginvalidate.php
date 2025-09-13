<?php
session_start();

include("conn.php");

$a=$_POST['User'];
$b=$_POST['Pass'];


$q="select * from login where (username='$a' OR email='$a') AND password='$b'";

$res=mysqli_query($conn,$q);

$_SESSION['user']=$a;

while($row=mysqli_fetch_array($res))
{
    if(($row['username']==$a || $row['email']==$a) && $row['password']==$b && $row['type']=="Admin")
    {
        header("location: Admin.php");
    }
    else if(($row['username']==$a || $row['email']==$a) && $row['password']==$b && $row['type']=="User")
    {
        header("location: User.php");
    }
}

        ?>
        <script>alert('Invalid Username or Password');window.location.href='loginform.php';</script>
        <?php

?>