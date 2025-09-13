<?php
include("connection.php");

if(isset($_GET['id']))
{
	$id=$_GET['id'];
	
	$q="delete from users where id='$id'";
	
	$res=mysqli_query($conn,$q);
	
	if($res)
	{
		echo "<script>window.location.href='players.php';</script>";
	}
}

?>