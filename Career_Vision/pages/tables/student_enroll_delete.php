
<?php

//$conn=mysqli_connect('localhost','root','','prime');

include("conn.php");

if(!$conn)
{
echo "not connected";
}



if(isset($_GET['delete']))

{

$delete_id=$_GET['delete'];

mysqli_query($conn,"delete from student_enroll where id='$delete_id'");

echo "<script>window.location.href='student_enroll_list.php';</script>";

}



?>

