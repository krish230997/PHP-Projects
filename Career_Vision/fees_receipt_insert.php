<head>

    <style>

table{

border:1px solid #ece8ec;

border-radius:20px;

background:#b1a6a6;

}



th{

color:yellow;

font-size:16px;

font-family:algerian;

}



td{

color:white;

font-size:19px;

font-weight:bold;



}



body{

background:white;



}

</style>

</head>

<?php

//student_fees-Table

$id=$_POST['sid'];//fname

$name=$_POST['name'];//fname

$contact=$_POST['contact'];//contact

$email=$_POST['email'];//contact

$paid=$_POST['paid'];//contact

$mode=$_POST['mode'];//dof

$dof=$_POST['dof'];//paid_amount

$time = strtotime($dof);

$year = date('Y',$time);

$h=$_POST['email'];//email



$em='khelojikrish@gmail.com';





$to=$h;








include("conn.php");

if(!$conn)

{

die("connection failed".mysqli_error());

}



$bam=0;



$sqlR="insert into student_fees(sid,name,contact,dof,paid_amount,email,mode,balance,year) values('$id','$name','$contact','$dof','$paid','$email','$mode','$bam','$year')";

$sqlR2=mysqli_query($conn,$sqlR);





$sql1="select sum(paid_amount) AS total1 from student_fees where email='$email'";

$sql2="select fees AS total2 from student_enroll where email='$email'";

$sql3="select sum(paid_amount) AS total3 from student_fees where email='$email'";



$sq1=mysqli_query($conn,$sql1);

$sq2=mysqli_query($conn,$sql2);

$sq3=mysqli_query($conn,$sql3);

$row1=mysqli_fetch_assoc($sq1);

$row2=mysqli_fetch_assoc($sq2);

$row3=mysqli_fetch_assoc($sq3);

$num1=$row1['total1'];

$num2=$row2['total2'];

$num3=$row3['total3'];



$bam=$num2-$num3;



$sqlRR="update student_fees set balance='$bam' where email='$email'";

$sqlRR2=mysqli_query($conn,$sqlRR);



$sql1="select sum(paid_amount) AS total1 from student_fees where email='$email'";

$sql2="select fees AS total2 from student_enroll where email='$email'";

$sql3="select sum(paid_amount) AS total3 from student_fees where email='$email'";




$sq1=mysqli_query($conn,$sql1);

$sq2=mysqli_query($conn,$sql2);

$sq3=mysqli_query($conn,$sql3);

$row1=mysqli_fetch_assoc($sq1);

$row2=mysqli_fetch_assoc($sq2);

$row3=mysqli_fetch_assoc($sq3);

$num1=$row1['total1'];

$num2=$row2['total2'];

$num3=$row3['total3'];



$bam=$num2-$num3;

if($sqlRR2)
{
	echo "success";
}
else
{
	echo "no";
}


/*


$subject=$name.' Your Payment has been successfully proceed,Thanks!';

//$message="Your Contact Number ".$c."\n"."Your Payment Amount:".$e." Rs"."\n"."Your Balance Amount:".$bam." Rs";

$headers= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

$headers.="From: ".$em;

$body="<h1 align='center'><font face='algerian' color='orange'>Receipt</font></h1>

<table border='3' align='center' cellspacing='5' height='40%' width='40%' style='border:1px solid #ece8ec;border-radius:20px;background:#b1a6a6;'>

<tr><td style='color:white;font-size:14px;font-weight:bold;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Date : ".$dof."</td></tr>



<tr><td style='color:white;font-size:14px;font-weight:bold;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Name : ".$name." ".$name."</td></tr>



<tr><td style='color:white;font-size:14px;font-weight:bold;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Contact No : ".$contact."</td></tr>



<tr><td style='color:white;font-size:14px;font-weight:bold;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Paid Amount : ".$paid." Rs</td></tr>



<tr><td style='color:white;font-size:14px;font-weight:bold;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Amount : ".$num2." Rs</td></tr>



<tr><td style='color:white;font-size:14px;font-weight:bold;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Balance Amount : ".$bam." Rs</td></tr>

</table>";

if(/*mail($to,$subject,$body,$headers) && $sqlRR2)*/

//{

//echo "<script>alert('Save Successfully');window.location.href='fees_receipt.php';</script>";

//}



?>


