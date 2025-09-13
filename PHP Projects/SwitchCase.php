<form method="post">
1:Add<br>
2:Sub<br>
3:Mul<br>
4:Div<br>
1st No<input type="text" name="n1"><br><br>
2nd No<input type="text" name="n2"><br><br>
Choice<input type="text" name="choice">
<input type="submit" value="Show">
</form>

<?php

$a=@$_POST['n1'];
$b=@$_POST['n2'];

$choice=@$_POST['choice'];

switch($choice)
{
	case 1: $c=$a+$b;
			echo "Addition is ".$c;
			break;
			
	case 2:	$c=$a-$b;
			echo "Sub is ".$c;
			break;
	
	case 3:	$c=$a*$b;
			echo "Mul is ".$c;
			break;
	
	case 4:	$c=$a/$b;
			echo "Div is ".$c;
			break;
			
	default:
			echo "Invalid";
			
}



?>