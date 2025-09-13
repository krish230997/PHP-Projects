<?php

include("conn.php");

if(isset($_GET['eid']))
{
	$id=$_GET['eid'];
	
	$q="select * from emp where id='$id'";
	
	$res=mysqli_query($conn,$q);
	
	while($row=mysqli_fetch_array($res))
	{
		$name=$row['name'];
		$email=$row['email'];
		$contact=$row['contact'];
		$salary=$row['salary'];
		$dob=$row['dob'];
	}
	
}

?>


<form method="post" enctype="multipart/form-data">

Name <input type="text" name="Sname" value="<?php echo $name; ?>"><br><br>

Email <input type="email" name="Semail" value="<?php echo $email; ?>"><br><br>

Contact <input type="number" name="Scontact" value="<?php echo $contact; ?>"><br><br>

Salary <input type="text" name="Ssalary" value="<?php echo $salary; ?>"><br><br>

DOB <input type="date" name="Sdob" value="<?php echo $dob; ?>"><br><br>


<input type="submit" value="Update" name="upd">

</form>


<?php

$id=$_GET['eid'];

$a=@$_POST['Sname'];
$c=@$_POST['Semail'];
$b=@$_POST['Scontact'];
$d=@$_POST['Ssalary'];
$e=@$_POST['Sdob'];

if(isset($_POST['upd']))
{
	$q="update emp set name='$a',email='$c',contact='$b',salary='$d',dob='$e' where id='$id'";
	
	$res=mysqli_query($conn,$q);
	
	if($res)
	{
		header("location: show.php");
	}
}


?>