<?php
session_start();
session_destroy();
setcookie('myuser',time()-10);
/*
if(session_destroy())
{
    header("location: index.php");
}
*/
echo "<script>window.location.href='index.php';</script>";
?>