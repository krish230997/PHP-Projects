<?php

session_start();

$a=$_POST['user'];
$b=$_POST['pass'];

$conn=mysqli_connect('localhost','root','','prime');

if(!$conn)
{
echo "not connect";
}

$sql="select * from admin_login where user='$a' and cpass='$b'";


$sql2=mysqli_query($conn,$sql);


$result=mysqli_num_rows($sql2);



$_SESSION['User']=$a;




if(!$result)
{
	echo "<script>alert('Invalid Username or Password');window.location.href='index.php';</script>";
}



while($row=mysqli_fetch_array($sql2))
{

	if($row['user']==$a && $row['cpass']==$b && $row['type']=="Admin")
	{
		
		echo "<script>window.location.href='admin_portal.php';</script>";

	}
	
	else
	{
		 if($row['user']==$a && $row['cpass']==$b && $row['type']=="User" && $row['status']=="Active")
		 {
			echo "<script>window.location.href='user_portal.php';</script>";
		 }
		 else
		 {
			 echo "<script>alert('Your Account is temporary deactivated by the Admin');window.location.href='index.php';</script>";
		 }

	}

}

?>
