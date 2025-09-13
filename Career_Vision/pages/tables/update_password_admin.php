<?php
session_start();

$user=$_SESSION['User'];

//$email=$_POST['email'];
$opass=$_POST['opass'];
$npass=$_POST['npass'];

//$conn=mysqliii_connect('localhost','root','','prime');
include("conn.php");
$query="update admin_login set pass='$npass',cpass='$npass' where user='$user' AND cpass='$opass'";

$res=mysqliii_query($conn,$query);

if($res)
{
	echo "<script>alert('Update Successfully');window.location.href='../../admin_home.php';</script>";
}
else
{
	echo "<script>alert('try again!');window.location.href='../../admin_home.php';</script>";
}

?>