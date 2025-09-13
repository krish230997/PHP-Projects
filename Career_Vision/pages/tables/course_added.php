<?php

$a=$_POST['Cname'];
$b=$_POST['Fname'];
$c=$_POST['Cprice'];
$d=$_POST['Nprice'];
$e=$_POST['Cduration'];
$f=$_POST['CMname'];

date_default_timezone_set('Asia/Kolkata');

$t = date("d/m/Y");

//$conn=mysqli_connect('localhost','root','','prime');
include("conn.php");
	$query="insert into courses(module,cname,fname,cprice,nprice,doa,course_dur) values('$f','$a','$b','$c','$d','$t','$e')";

	$res=mysqli_query($conn,$query);

	if($res)
	{
		echo "<script>alert('Course Added Successfully');window.location.href='courses_list.php';</script>";
	}
	else
	{
		echo "<script>alert('try again!');window.location.href='courses_list.php';</script>";
	}

?>