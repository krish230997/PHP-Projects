<form method="post">
<input type="text" name="sname">
<input type="submit" value="Search" name="search">
</form>

<?php

include("conn.php");

if(isset($_POST['search']))
{
	$search=@$_POST['sname'];
	
	$sq="select * from emp where name like '%$search%'";
	
	$sres=mysqli_query($conn,$sq);
	?>
	<table border='2' cellspacing='5' cellpadding='6'>
		<tr>
			<th>ID</th>
			<th>Profile</th>
			<th>Name</th>
			<th>Contact</th>
			<th>Email</th>
			<th>Salary</th>
			<th>DOB</th>
			<th>Action</th>
			
		</tr>
	<?php

	while($row=mysqli_fetch_array($sres))
	{
		$id=$row['id'];
		?>
			<tr>
				<td><?php echo $row['id']; ?></td>
				<td><img src='<?php echo $row['path']; ?>' height="50" width="50"></img></td>
				<td><?php echo $row['name']; ?></td>
				<td><?php echo $row['contact']; ?></td>
				<td><?php echo $row['email']; ?></td>
				<td><?php echo $row['salary']; ?></td>
				<td><?php echo $row['dob']; ?></td>
				<td><a href="delete.php?did=<?php echo $id; ?>"><input type="button" value="Delete"></a>
					<a href="edit.php?eid=<?php echo $id; ?>"><input type="button" value="Edit"></a>
				</td>
			</tr>
		<?php
	}
		
}
else
{

	$q="select * from emp";

	$sql=mysqli_query($conn,$q);
	?>
	<table border='2' cellspacing='5' cellpadding='6'>
		<tr>
			<th>ID</th>
			<th>Profile</th>
			<th>Name</th>
			<th>Contact</th>
			<th>Email</th>
			<th>Salary</th>
			<th>DOB</th>
			<th>Action</th>
			
		</tr>
	<?php

	while($row=mysqli_fetch_array($sql))
	{
		$id=$row['id'];
		?>
			<tr>
				<td><?php echo $row['id']; ?></td>
				<td><img src='<?php echo $row['path']; ?>' height="50" width="50"></img></td>
				<td><?php echo $row['name']; ?></td>
				<td><?php echo $row['contact']; ?></td>
				<td><?php echo $row['email']; ?></td>
				<td><?php echo $row['salary']; ?></td>
				<td><?php echo $row['dob']; ?></td>
				<td><a href="delete.php?did=<?php echo $id; ?>"><input type="button" value="Delete"></a>
					<a href="edit.php?eid=<?php echo $id; ?>"><input type="button" value="Edit"></a>
				</td>
			</tr>
		<?php
	}
}
?>