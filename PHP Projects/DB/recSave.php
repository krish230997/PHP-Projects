<?php

include("conn.php");

$a=$_POST['Name'];
$b=$_POST['Course'];
$c=$_POST['Paid'];
$d=$_POST['Mode'];
$e=$_POST['Fees'];
$f=$_POST['Email'];
$g=$_POST['Dop'];


if($c<$e)
{

    $q1="select * from receipt where email='$f' order by balance limit 1";

    $res1=mysqli_query($conn,$q1);
        
    $row1=mysqli_fetch_array($res1);
        
    $x=@$row1['balance'];
    
    
    if($x==null)
    {  
        $bal=$e-$c;
        $q="insert into receipt(name,course,paid,mode,fees,email,dop,balance) values('$a','$b','$c','$d','$e','$f','$g','$bal')";
        $res=mysqli_query($conn,$q);
        if($res)
        {   
            echo "Payment Done";
        }
        
    }
    else
    {   
        $x=$x-$c;
        
        $q="insert into receipt(name,course,paid,mode,fees,email,dop,balance) values('$a','$b','$c','$d','$e','$f','$g','$x')";
        $res=mysqli_query($conn,$q);
        if($res)
        {   
            echo "Payment Done";
        }
    }
    
}
else
{
    header("location: recForm.php");
}


?>