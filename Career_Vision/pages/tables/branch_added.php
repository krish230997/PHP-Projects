<?php

$a=$_POST['Bname'];
$b=$_POST['Baddress'];
$c=$_POST['Bdetails'];

date_default_timezone_set('Asia/Kolkata');

$t = date("d/m/Y");

//$conn=mysqli_connect('localhost','root','','prime');
include("conn.php");

	$query="insert into branch(branch_name,branch_add,branch_det,branch_date) values('$a','$b','$c','$t')";

	$res=mysqli_query($conn,$query);

	if($res)
	{
		echo "<script>alert('Branch Added Successfully');window.location.href='branch_list.php';</script>";
	}
	else
	{
		echo "<script>alert('try again!');window.location.href='branch_list.php';</script>";
	}

?>