<?php
include("conn.php");
$a=5;


$stmt=$db->prepare("delete from emp where id='$a'");
$stmt->execute();
echo "Done";

?>