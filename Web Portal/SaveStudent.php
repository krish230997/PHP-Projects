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
    <script>alert("User Already Added");window.location.href="Admin.php";</script>
    <?php
}
else
{

        $q="insert into login(username,password,email,type) values('$a','$c','$b','$d')";

        $res=mysqli_query($conn,$q);

        if($res)
        {
            ?>
            <script>
                alert("User Enroll Successfully!!");
                window.location.href='Admin.php';
            </script>
            <?php
        }

}



?>