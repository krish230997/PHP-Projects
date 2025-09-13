<?php

include("conn.php");

$id=$_GET['eid'];

if(isset($id))
{
    $q="delete from enquiry where id='$id'";

    $res=mysqli_query($conn,$q);

    if($res)
    {
        ?>
        <script>alert('Delete Success');window.location.href='enquiryform.php';</script>
        <?php
    }
    else
    {

    }
}

?>