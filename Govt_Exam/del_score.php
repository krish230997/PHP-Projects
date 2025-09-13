<?php

include("dbConnection.php");

if(isset($_GET['did']))
{
	$id=$_GET['did'];
	$q="delete from history where id='$id'";
	
	$res=mysqli_query($con,$q);
	
	if($res)
	{
		echo "delete";
	}
}
?>