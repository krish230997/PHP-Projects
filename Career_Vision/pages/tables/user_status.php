<?php

include("conn.php");

if(isset($_GET['status']))
{
	$x=$_GET['status'];
	
	$q="select * from admin_login where id='$x'";
	
	$s=mysqli_query($conn,$q);
	
	$e=mysqli_fetch_array($s);
	
	$st=$e['status'];
	
	if($st=="Active")
	{
		$q1="update admin_login set status='Deactive' where id='$x'";
		$s1=mysqli_query($conn,$q1);
		header("Location: block_users.php");
	}
	else
	{
		$q1="update admin_login set status='Active' where id='$x'";
		$s1=mysqli_query($conn,$q1);
		header("Location: block_users.php");
	}
	
	
}
?>