<?php

include("conn.php");

$filename=$_FILES["myfile"]["name"];

$tempname=$_FILES["myfile"]["tmp_name"];

$folder="Images/".$filename;

move_uploaded_file($tempname,$folder);

$a=$_POST['Name'];
$b=$_POST['Dob'];
$c=$_POST['Contact'];
$d=$_POST['Email'];
$e=$_POST['Address'];
$f=$_POST['Course'];
$g=$_POST['Fees'];
$h=$_POST['City'];

$q="insert into enrollment(name,dob,email,contact,address,course,fees,city,photo) values('$a','$b','$d','$c','$e','$f','$g','$h','$folder')";

$res=mysqli_query($conn,$q);

if($res)
{
    $q1="delete from enquiry where email='$d'";
    $res1=mysqli_query($conn,$q1);

    if($res1)
    {
        ?>
    <script>alert("Save success");window.location.href="enrollform.php";</script>
    <?php
    }
}
else
{
    
}

?>