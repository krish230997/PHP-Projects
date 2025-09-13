
<?php
						
$conn=mysqli_connect('localhost','root','','prime');

$a=$_POST['fn'];
$b=$_POST['status'];
$c=$_POST['email'];
$d=$_POST['mobile'];
$e=$_POST['contact'];              
$f=$_POST['address'];
$g=$_POST['group1'];
$h=$_POST['branch'];
$i=$_POST['module'];
$j=$_POST['course'];
$k=$_POST['dov'];
$l=$_POST['mode'];
$m=$_POST['enquired'];
$n=$_POST['comment'];

$chk="";
foreach($j as $chk1)
{
	$chk.= $chk1.",";
}	    

$query=mysqli_query($conn,"insert into student_enquiry(name,status,email,mobile,contact,address,gender,branch,module,course,dov,mode,enquired,comment) values('$a','$b','$c','$d','$e','$f','$g','$h','$i','$chk','$k','$l','$m','$n')");
if($query)
{
	echo "<script>alert('Save Successfully');window.location.href='student_enquiry.php';</script>";
}
else
{
	echo "unsucessful";
}
?>
