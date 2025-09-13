<?php

include("conn.php");

$filename=$_FILES["myfile"]["name"];

$tempname=$_FILES["myfile"]["tmp_name"];

$folder="Gallery/".$filename;

move_uploaded_file($tempname,$folder);

$a=$_POST['Des'];


$q="insert into upload(name,photo) values('$a','$folder')";

$res=mysqli_query($conn,$q);

if($res)
{
    ?>
            <script>
                alert("Upload Successfully!!");
                window.location.href='Admin.php';
            </script>
            <?php
    
}
else
{
    
}

?>