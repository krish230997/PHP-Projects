
<?php
session_start();

include("conn.php");

if(empty($_SESSION['username']))
{
	echo "<script>alert('You need to Login');window.location.href='LoginForm.php';</script>";
}

$username=$_SESSION['username'];




$q="select * from login where user='$username' or email='$username'";

$res=mysqli_query($conn,$q);

while($row=mysqli_fetch_array($res))
{
	$user=$row['user'];
	$email=$row['email'];
	$author=$row['type'];
}

echo "Hello ".$user;

?>

<table border="2" cellspacing="5" cellpadding="6">

<tr>
	<th>User ID</th>
	<th>Email</th>
	<th>Author</th>
</tr>

<tr>
	<td><?php echo $user; ?></td>
	<td><?php echo $email; ?></td>
	<td><?php echo $author; ?></td>
</tr>

</table>


<a href="logout.php"><input type="button" value="Logout"></a>

