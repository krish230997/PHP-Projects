<?php

$a=$_POST['expense_type'];
$b=$_POST['expense_payment'];
$c=$_POST['expense_date'];
$d=$_POST['expense_amount'];

date_default_timezone_set('Asia/Kolkata');

$t = date("d/m/Y");

//$conn=mysqli_connect('localhost','root','','prime');
include("conn.php");

	$query="insert into expense(expense_type,expense_mode,expense_date,expense_amount) values('$a','$b','$c','$d')";

	$res=mysqli_query($conn,$query);

	if($res)
	{
		echo "<script>alert('expense Added Successfully');window.location.href='expense_list.php';</script>";
	}
	else
	{
		echo "<script>alert('try again!');window.location.href='expense_list.php';</script>";
	}

?>