<?php
include("connection.php");

if(isset($_GET['qno']))
{
	$id=$_GET['qno'];
	

	
	$q="delete from questions where qid='$id'";
	
	$res=mysqli_query($conn,$q);
	
	if($res)
	{
		echo "<script>window.location.href='allquestions.php';</script>";
	}
}

?>