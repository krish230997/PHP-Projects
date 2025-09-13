<?php
include("conn.php");
$a="Harish";
$b=1;
$stmt=$db->prepare("update emp set name='$a' where id='$b'");
$stmt->execute();
echo "Done";

?>