<?php
include("conn.php");

if(isset($_GET['eid']))
{
    $id=$_GET['eid'];

    $q="delete from upload where id='$id'";

    $res=mysqli_query($conn,$q);

    if($res)
    {
        header("location: showMediaAdmin.php");
    }
}

?>