<?php

include("conn.php");

$a=$_POST['Username'];
$b=$_POST['Email'];
$c=$_POST['Password'];

$d="User";



$q1="select * from login where email='$b'";

$res1=mysqli_query($conn,$q1);

$check=mysqli_num_rows($res1);

if($check)
{
    ?>
    <script>alert("Student Already Added");window.location.href="Admin.php";</script>
    <?php
}
else
{

    $q2="select * from enrollment where email='$b'";

    $res2=mysqli_query($conn,$q2);

    $check2=mysqli_num_rows($res2);

    if($check2)
    {
        $q="insert into login(username,password,email,type) values('$a','$c','$b','$d')";

        $res=mysqli_query($conn,$q);

        if($res)
        {
        header("location: Admin.php");  
        }
    }
    else
    {
        ?>
    <script>alert("Student is not enrolled yet!!");window.location.href="Admin.php";</script>
    <?php
    }

    
}



?>