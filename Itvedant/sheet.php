<?php

$m1=@$_POST['m1'];
$m2=@$_POST['m2'];
$m3=@$_POST['m3'];
$m4=@$_POST['m4'];
$m5=@$_POST['m5'];

$total=$m1+$m2+$m3+$m4+$m5;
$p=$total/5;

if($m1<=100 && $m2<=100 && $m3<=100 && $m4<=100 && $m5<=100)
{
	if($m1<35)
	{
		echo "Failed in Sub1";
	}

	if($m2<35)
	{
		echo "Failed in Sub2";
	}

	if($m3<35)
	{
		echo "Failed in Sub3";
	}

	if($m4<35)
	{
		echo "Failed in Sub4";
	}

	if($m5<35)
	{
		echo "Failed in Sub5";
	}


	if($m1>=35 && $m2>=35 && $m3>=35 && $m4>=35 && $m5>=35)
	{
		echo "Remark: Successfsull";
		echo "<br>Total Marks:".$total."/500";
		echo "<br>Percentage:".$p."%";
		if($p>=80)
		{
			echo "O Grade";
		}
		else if($p>=70 && $p<80)
		{
			echo "A+ Grade";
		}
		else if($p>=60 && $p<70)
		{
			echo "A Grade";
		}
		else if($p>=50 && $p<60)
		{
			echo "B Grade";
		}
		else if($p>=40 && $p<50)
		{
			echo "C Grade";
		}
		else
		{
			echo "D Grade";
		}
	}
	else
	{
		echo "Remark: UnSuccessfull";
	}
}
else
{
	echo "Invalid Marks!";
}









?>