<form method="post">
	Name<input type="text" name="user" required><br><br>
<select name="title">
<option>--select--</option>
<?php 
include("dbConnection.php");

$query="select distinct(title) from quiz";

$res=mysqli_query($con,$query);

while($row=mysqli_fetch_array($res)):; ?>
<option value="<?php echo $row['title']; ?>"><?php echo $row['title']; ?></option>
<?php endwhile; ?>
											
</select>
	<input type="submit" value="Show" name="inst">
</form>

<?php


$course=@$_POST['title'];
$name=@$_POST['user'];

$q="select * from quiz where title='$course'";

$q2=mysqli_query($con,$q);

while($row=mysqli_fetch_array($q2))
{
	$eid=$row['eid'];
	$date=$row['date'];
	$correct=$row['correct'];
	$wrong=$row['wrong'];
	$total=$row['total'];
	$time=$row['time'];
	$status=$row['status'];
	$title=$row['title'];
	
	echo $title;
	
}
?>

<?php

if(isset($_POST['inst']))
{
$iq="insert into quiz(user,correct,wrong,total,time,status,title,eid,date) values('$name','$correct','$wrong','$total','$time','$status','$title','$eid','$date')";

$iq2=mysqli_query($con,$iq);

if($iq2)
{
	echo "save";
}
}
?>