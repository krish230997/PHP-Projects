<?php

$a=$_POST['emp_name'];

$b=$_POST['emp_contact'];
$c=$_POST['emp_salray'];
$d=$_POST['emp_date'];
$e=$_POST['emp_email'];
$f=$_POST['pf'];
//$f=$_POST['emp_address'];


//$conn=mysqli_connect('localhost','root','','prime');
include("conn.php");
$ndays=date('t');

$q="select count(status) from emp_att where email='$e'";

$s=mysqli_query($conn,$q);

while($r=mysqli_fetch_array($s))
{
	$present=$r['count(status)'];
}

	$pf=($f/100)*$c;
	
	$net=(($c/$ndays)*$present)-$pf;

	$query="insert into emp_salary(emp_name,emp_contact,emp_salary,emp_date,emp_email,pf,net,present) values('$a','$b','$c','$d','$e','$pf','$net','$present')";

	$res=mysqli_query($conn,$query);

	if($res)
	{
		echo "<script>alert('Employee Salary Successfully');window.location.href='emp_salray_list.php';</script>";
	}
	else
	{
		echo "<script>alert('try again!');</script>";
	}

?>