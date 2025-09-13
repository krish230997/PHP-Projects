<?php
include("conn.php");

$a=$_POST['Sname'];
$b=$_POST['Semail'];
$c=$_POST['Scontact'];
$d=$_POST['Ssalary'];
$e=$_POST['Sdob'];

$filename=$_FILES["uploadfile"]["name"];

$tempname=$_FILES["uploadfile"]["tmp_name"];

$folder="Images/".$filename;

move_uploaded_file($tempname,$folder);


$query="insert into emp(name,contact,email,salary,dob,path) values('$a','$c','$b','$d','$e','$folder')";

$res=mysqli_query($conn,$query);

if($res)
{
	echo "<script>alert('Save Success');window.location.href='InsertForm.php';</script>";
}
else
{
	echo "something went wrong";
}
?>