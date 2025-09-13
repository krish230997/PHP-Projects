<?php
session_start();

$a=$_POST['user'];
$b=$_POST['pass'];
$c=$_POST['cpass'];
$d=$_POST['email'];
$e=$_POST['fname'];
$f=$_POST['mobile'];
$g=$_POST['contact'];
$h=$_POST['address'];
$i=$_POST['dob'];

//$conn=mysqli_connect('localhost','root','','prime');
include("conn.php");
$sql_e = "SELECT * FROM admin_login WHERE email='$d'";
$sql_u = "SELECT * FROM admin_login WHERE user='$a'";
$res_e = mysqli_query($conn, $sql_e);
$res_u = mysqli_query($conn, $sql_u);
 
 $_SESSION['Email']=$d;

if($b!=$c)
{
	echo "<script>alert('Password does not match,please try again!');window.location.href='register_user_list.php';</script>";	
}
else if(mysqli_num_rows($res_e) > 0)
{
	echo "<script>alert('Email is already taken!');window.location.href='register_user_list.php';</script>";
}
else if(mysqli_num_rows($res_u) > 0)
{
	echo "<script>alert('Username is already taken!');window.location.href='register_user_list.php';</script>";
}
else
{
	
	$query="insert into admin_login(user,pass,cpass,email,type,emp_name,mobile,contact,address,dob) values('$a','$b','$c','$d','User','$e','$f','$g','$h','$i')";

	$res=mysqli_query($conn,$query);

	if($res)
	{
		echo "<script>alert('Add Successfully');window.location.href='register_user_list.php';</script>";
	}
	else
	{
		echo "<script>alert('try again!');window.location.href='register_user_list.php';</script>";
	}
}

?>