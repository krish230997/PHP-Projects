<form method="post">
Enter Salary<input type="text" name="salary"><br><br>
Do you want PF
<select name="choice">
	<option>yes</option>
	<option>no</option>
</select><br><br>

<input type="submit" value="Show">
</form>

<?php

$salary=@$_POST['salary'];
$choice=@$_POST['choice'];

if($choice=="yes")
{
	if($salary>=50000)
	{
		$pf=$salary*0.8;
		$net=$salary-$pf;
	}
	else if($salary>=40000 && $salary<50000)
	{
		$pf=$salary*0.75;
		$net=$salary-$pf;		
	}
	else if($salary>=30000 && $salary<40000)
	{
		$pf=$salary*0.7;
		$net=$salary-$pf;
	}
	else if($salary>=20000 && $salary<30000)
	{
		$pf=$salary*0.65;
		$net=$salary-$pf;
	}
	else if($salary>=10000 && $salary<20000)
	{
		$pf=$salary*0.6;
		$net=$salary-$pf;
	}
	else
	{
		$pf=$salary*0.85;
		$net=$salary-$pf;
	}
	echo "PF Amount:".$pf;
	echo "<br><br>Net Salary:".$net;
}
else
{
	echo "Net Salary :".$salary;
}
?>