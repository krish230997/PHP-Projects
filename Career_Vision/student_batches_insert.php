<?php

$id=$_POST['sid'];

$name=$_POST['name'];

$contact=$_POST['contact'];

$email=$_POST['email'];

$course=$_POST['course'];

$days=$_POST['days'];

$start_time=$_POST['start_time']." ".$_POST['start_am'];

$end_time=$_POST['end_time']." ".$_POST['end_am'];


include("conn.php");

if(!$conn)
{
	die("connection failed".mysqli_error());
}


foreach($days as $selected){
                    $sql = "INSERT INTO batches(sid,name,contact,email,course,days,start_time,end_time) VALUES('$id','$name','$contact','$email','$course','$selected','$start_time','$end_time')";
                    $result = $conn->query($sql);
                }
//$sqlR="insert into student_fees(sid,name,contact,email,days,start_time,end_time) values('$id','$name','$contact','$dof','$paid','$email','$mode','$bam','$year')";

//$sqlR2=mysqli_query($conn,$sqlR);

if($result)
{
	echo "<script>alert('Records Inserted Successfully !');window.location.href='student_batches.php';</script>";
}

?>


