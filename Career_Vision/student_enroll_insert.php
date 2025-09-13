<?php
error_reporting();

?>

<?php
session_start();


include("conn.php");

$a=$_POST['fn'];
$b=$_POST['occupation'];
$c=$_POST['education'];
$d=$_POST['mname'];
$e=$_POST['group1'];
$f=$_POST['email'];
$g=$_POST['mobile'];
$h=$_POST['contact'];
$i=$_POST['address'];
$j=$_POST['city'];
$k=$_POST['pin'];
$l=$_POST['state'];
$m=$_POST['batch'];
$n=$_POST['doa'];
$z=$_POST['Dob'];


$filename=$_FILES["photo"]["name"];
$tempname=$_FILES["photo"]["tmp_name"];
$o="Students/".$filename;
move_uploaded_file($tempname,$o);

$p=$_POST['Module'];
$q=$_POST['Course'];
$r=$_POST['fees'];

$_SESSION['em']=$f;

$sql="select id from student_enroll";

$res=mysqli_query($conn,$sql);

$auto_id=0;

while($row=mysqli_fetch_array($res))
{
	$auto_id=$row['id'];
}

$next_id=($auto_id+1);

$prefix="Stud";

$bill=$prefix."-".sprintf('%06d',$next_id);



$chk="";
foreach($q as $item)
{
	$chk.= $item.",";
}
$x=mysqli_query($conn,"insert into student_enroll(sid,name,occupation,education,mname,gender,email,mobile,contact,address,city,pin,state,batch,doa,dob,path,                                                     module,course,fees) values('$bill','$a','$b','$c','$d','$e','$f','$g','$h','$i','$j','$k','$l','$m','$n','$z','$o','$p','$chk','$r')");

if($x)
{
	echo "<script>alert('Save Successfully');window.location.href='convert_delete.php';</script>";
}
else{
	echo "no";
}

?>





















<?php
/*

$a=@$_POST['name'];	
$b=@$_POST['data'];	
	
$conn=mysqli_connect('localhost','root','','prime');

$query="select * from demo where name='$a'";

$res=mysqli_query($conn,$query);
	
foreach($b as $i)
{
	$res=mysqli_query($conn,"insert into demo(name,course,roll) values('$a','$i','$ra')");

}


if($res)
{
	echo "success";
}
else
{
	echo "no";

}

*/



/*    

?>

<form method="post">
ID<input type="text" name="ff" value="">
<input type="submit">
</form>


<?php
$a=@$_POST['ff'];
	
$conn=mysqli_connect('localhost','root','','prime');





    $value2='';
    //Query to fetch last inserted invoice number
    $query = "SELECT * from demo where email='$a'";
    $stmt = mysqli_query($conn,$query);
    if(mysqli_num_rows($stmt) > 0) {
        if ($row = mysqli_fetch_assoc($stmt)) {
            $value2 = $row['name'];
            $value2 = substr($value2, 10, 13);//separating numeric part
            $value2 = $value2 + 1;//Incrementing numeric part
            $value2 = "En/" . sprintf('%03s', $value2);//concatenating incremented value
            $value = $value2; 
			$q="insert into demo(name,course) values('$value','$a')";

$res=mysqli_query($conn,$query);
if($res)
{
	echo "success";
}
			}
    } 
    else {
        $value2 = "En/001";
        $value = $value2;
		$q="insert into demo(name,course) values('$value','$a')";

$res=mysqli_query($conn,$query);
if($res)
{
	echo "success";
}
    }
*/
?>