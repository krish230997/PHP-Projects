

<head>

    <style>

table{

border:1px solid #ece8ec;

border-radius:20px;

background:#b1a6a6;

}



th{

color:yellow;

font-size:19px;

font-family:algerian;

}



td{

color:white;

font-size:19px;

font-weight:bold;



}



body{

background:#ffffff;



}

</style>

<script>



function fun()
{
document.getElementById('invoice').hidden = true;

window.print();

}


</script>


</head>


</head>

<?php

$conn=mysqli_connect('localhost','root','','prime');

if(isset($_GET['invoice']))
	
	$invoice=$_GET['invoice'];

	$query="select * from emp_salary where id='$invoice'";
	
	$res=mysqli_query($conn,$query);
	
	while($row=mysqli_fetch_array($res))
	{
		
		$d=$row['emp_date'];
		$time = strtotime($d);

		$date= date('d/m/Y',$time);
		
		$name=$row['emp_name'];
		$contact=$row['emp_contact'];
		$salary=$row['emp_salary'];
		$email=$row['emp_email'];
		$pf=$row['pf'];
		$net=$row['net'];
	}


?>

            

<table class="table table-bordered table-striped table-hover dataTable js-exportable" border='3' align='center' cellspacing='5' height='40%' width='40%' style='border:1px solid #ece8ec;border-radius:20px;background:#b1a6a6;' id='idn'>

<tr><td align="center" colspan="2" style="font-size:25px;text-shadow:0px 2px black;">Salary Slip</td></tr>

<tr><td style='color:white;font-size:20px;font-weight:bold;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Emp Name : <?php echo $name; ?></td>



<td style='color:white;font-size:20px;font-weight:bold;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Date : <?php echo $date; ?></td></tr>



<tr><td style='color:white;font-size:20px;font-weight:bold;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Email ID : <?php echo $email; ?></td>



<td style='color:white;font-size:20px;font-weight:bold;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Basic Salary : <?php echo $salary; ?> Rs</td></tr>



<tr><td style='color:white;font-size:20px;font-weight:bold;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Professional Fund : <?php echo $pf; ?> Rs</td>



<td style='color:white;font-size:20px;font-weight:bold;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Net Salary : <?php echo $net;?> Rs</td></tr>


</table>
<input type="submit" value="Print" onclick="fun();" id="invoice" name="invoice" style="color:white;background:blue;font-family:algerian;padding:8px;border:1px solid blue;outline:none;position:absolute;left:32%;top:45%;cursor:pointer;">
</body>
</html>


