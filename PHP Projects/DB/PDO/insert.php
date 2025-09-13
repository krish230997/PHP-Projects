<?php
include("conn.php");
$a="Ram";
$b="ram@gmail.com";
$c=15000.4;
$stmt=$db->prepare("insert into emp(name,email,salary) values('$a','$b','$c')");
$stmt->execute();
echo "Done";

?>