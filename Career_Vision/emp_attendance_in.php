	<?php

	if(isset($_POST['in']))
	{
		session_start();
		$a=@$_POST['user'];

		//$conn=mysqli_connect('localhost','root','','prime');
         include("conn.php");
		if(!$conn)
		{
		echo "not connect";
		}

		date_default_timezone_set('Asia/Kolkata');
		$name=$_SESSION['User'];
		$b = date("d/m/Y");
		$t = date("h:i:s a");
		$status="P";

		$sql="select * from admin_login where email='$a'";

		$n="select * from emp_att where doa='$b' AND email='$a'";
		
		$n2="select * from admin_login where user='$name' AND email='$a'";


		
		$new=mysqli_query($conn,$n);

		$res=mysqli_num_rows($new);
		
		$new2=mysqli_query($conn,$n2);

		$res2=mysqli_num_rows($new2);

		$sql2=mysqli_query($conn,$sql);

		$result=mysqli_num_rows($sql2);

		if($res>0)
		{
			echo "<script>alert('Your Attendance is Already done so please time out!');window.location.href='emp_attendance.php';</script>";
		}
		
		else if(!$res2)
		{
			echo "<script>alert('You will not able to do attendance of any other Employee!');window.location.href='emp_attendance.php';</script>";
		}

		else if($result)
		{			
				$q="insert into emp_att(name,in_time,doa,email) values('$name','$t','$b','$a')";
				
				$res=mysqli_query($conn,$q);
				
				if($res)
				{
					echo "<script>alert('Your Attendance is 50% Done!');window.location.href='emp_attendance.php';</script>";
				}
		}
		else if(!$result)
		{
			echo "<script>alert('Sorry!This Email does not exist');window.location.href='emp_attendance.php';</script>";
		}
		
		
	}
	else if(isset($_POST['out']))
	{
		$a=@$_POST['user'];

		$conn=mysqli_connect('localhost','root','','prime');

		$sql="select * from admin_login where email='$a'";
		
		$sql2=mysqli_query($conn,$sql);
		
		$result=mysqli_num_rows($sql2);
		date_default_timezone_set('Asia/Kolkata');
			$t = date("h:i:s a");
			$b = date("d/m/Y");
		
		/*
		
		if(!$conn)
		{
			echo "not connect";
		}
*/
		
		if(!$result)
		{
			echo "<script>alert('Sorry!This Email does not exist');window.location.href='emp_attendance.php';</script>";
		}
		
			
				
			$s="select * from emp_att where email='$a' AND status='P' AND doa='$b'";
		
			$s2=mysqli_query($conn,$s);
		
			if(mysqli_num_rows($s2) > 0)
			{
				echo "<script>alert('Sorry! you already time out!');window.location.href='emp_attendance.php';</script>";
			}				
			else 
			{
				
			
			
			$q="update emp_att set status='P',out_time='$t' where email='$a' AND doa='$b'";
				
			$upd=mysqli_query($conn,$q);
				if($upd)
				{
					echo "<script>alert('Thanks! Now your attendance 100% done!');window.location.href='emp_attendance.php';</script>";
				}
			}
		

	}


?>
