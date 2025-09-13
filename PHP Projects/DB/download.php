<?php

include("conn.php");

if(isset($_GET['eid']))
{
    $id=$_GET['eid'];
    $q="select * from enrollment where id='$id'";
    
    $res=mysqli_query($conn,$q);

    while($row=mysqli_fetch_array($res))
    {
        $path=$row['photo'];

        header('content-Disposition: attachment; filename='.$path.'');

        header('content-type:appliction/octent-strem');

        header('content-length='.filesize($path));

        readfile($path);
    }
}

?>