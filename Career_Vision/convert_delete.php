<?php
session_start();

$x=$_SESSION['em'];

//$conn=mysqli_connect('localhost','root','','prime');
include("conn.php");
$q1="select * from student_enquiry";

$r1=mysqli_query($conn,$q1);

while($row=mysqli_fetch_array($r1))
{
	$del=$row['email'];
}

if($del==$x)
{
	$q2="delete from student_enquiry where email='$del'";
	$r2=mysqli_query($conn,$q2);
	
	if($r2)
	{
		echo "<script>window.location.href='student_enroll.php';</script>";
	}
	
}
else
{
	echo "<script>window.location.href='student_enroll.php';</script>";
}
?>