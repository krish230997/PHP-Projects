<?php
include("conn.php");



if(isset($_GET['id']))
{
	
	$id=$_GET['id'];
	echo $id;
	$query="select * from batches where id='$id'";
	
	$res=mysqli_query($conn,$query);
	
	while($row=mysqli_fetch_array($res))
	{
		$name=$row['name'];
		$email=$row["email"];
		$course=$row["course"];
		$contact=$row["contact"];
	}
	//echo $att;
	$attend=$_GET['attend'];
	$date=$_GET['date'];
	$q="insert into stud_att(name,contact,email,course,date,attend) values('$name','$contact','$email','$course','$date','$attend')";
	
	
	
	$e=mysqli_query($conn,$q);
	
	if($e)
	{
		//echo "<script>alert('Insert Successful !');</script>";
		echo "<script>window.close();</script>";
	}else{
		echo "<script>alert('Failed !');</script>";
		echo "<script>window.close();</script>";
	}
	
}else{
	
}

?>