<?php

include("conn.php");

if(isset($_GET['did']))
{
	$id=$_GET['did'];
	
	$q="delete from emp where id='$id'";
	
	$res=mysqli_query($conn,$q);
	
	if($res)
	{
		header("location: show.php");
	}
}

?>